<?php
/**
 * Logica principale: chi vede il sito e chi vede la pagina "Coming soon".
 *
 * @package Amis_Coming_Soon
 */

defined( 'ABSPATH' ) || exit;

const AMIS_CS_OPTION_ENABLED = 'amis_cs_enabled';
const AMIS_CS_OPTION_TOKEN   = 'amis_cs_token';
const AMIS_CS_COOKIE         = 'amis_cs_anteprima';
const AMIS_CS_QUERY_VAR      = 'anteprima';
const AMIS_CS_COOKIE_DAYS    = 30;

/**
 * All'attivazione: modalità attiva e un token segreto nuovo.
 * Il token vive solo nel database del sito, mai nel repository.
 */
function amis_cs_activate(): void {
	add_option( AMIS_CS_OPTION_ENABLED, 1 );
	if ( ! get_option( AMIS_CS_OPTION_TOKEN ) ) {
		update_option( AMIS_CS_OPTION_TOKEN, amis_cs_new_token(), false );
	}
}

/**
 * Genera un token casuale lungo, adatto a un URL.
 */
function amis_cs_new_token(): string {
	return wp_generate_password( 32, false, false );
}

/**
 * La modalità "Coming soon" è attiva?
 */
function amis_cs_is_enabled(): bool {
	return (bool) get_option( AMIS_CS_OPTION_ENABLED, 1 );
}

/**
 * Valore del cookie di anteprima: deriva dal token, così rigenerando il token
 * tutti i cookie già dati smettono di funzionare.
 */
function amis_cs_cookie_value(): string {
	$token = (string) get_option( AMIS_CS_OPTION_TOKEN, '' );
	return '' === $token ? '' : hash_hmac( 'sha256', 'amis-cs-anteprima', $token . wp_salt( 'auth' ) );
}

/**
 * Il visitatore ha un cookie di anteprima valido?
 */
function amis_cs_has_preview_cookie(): bool {
	if ( empty( $_COOKIE[ AMIS_CS_COOKIE ] ) ) {
		return false;
	}
	$expected = amis_cs_cookie_value();
	$given    = sanitize_text_field( wp_unslash( $_COOKIE[ AMIS_CS_COOKIE ] ) );
	return '' !== $expected && hash_equals( $expected, $given );
}

/**
 * Link segreto da condividere per l'anteprima.
 */
function amis_cs_preview_url(): string {
	return add_query_arg( AMIS_CS_QUERY_VAR, rawurlencode( (string) get_option( AMIS_CS_OPTION_TOKEN, '' ) ), home_url( '/' ) );
}

/**
 * Impedisce a qualsiasi cache (Aruba, plugin, browser) di salvare la pagina:
 * una pagina vista in anteprima non deve mai essere servita al pubblico.
 */
function amis_cs_no_cache(): void {
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	nocache_headers();
	header( 'Cache-Control: no-store, no-cache, must-revalidate, private, max-age=0' );
	header( 'X-Accel-Expires: 0' );
}

/**
 * Smista ogni richiesta del sito pubblico.
 *
 * Non tocca bacheca, login, REST API, cron e AJAX: quelle richieste
 * non passano da template_redirect.
 */
function amis_cs_template_redirect(): void {
	if ( ! amis_cs_is_enabled() ) {
		return;
	}

	// robots.txt e favicon restano quelli normali.
	if ( is_robots() || ( function_exists( 'is_favicon' ) && is_favicon() ) ) {
		return;
	}

	// 1. Link segreto: se il token è giusto, lascia il cookie e torna all'indirizzo pulito.
	if ( isset( $_GET[ AMIS_CS_QUERY_VAR ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- il token è la verifica.
		$token = sanitize_text_field( wp_unslash( $_GET[ AMIS_CS_QUERY_VAR ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$saved = (string) get_option( AMIS_CS_OPTION_TOKEN, '' );
		if ( '' !== $saved && hash_equals( $saved, $token ) ) {
			amis_cs_no_cache();
			setcookie(
				AMIS_CS_COOKIE,
				amis_cs_cookie_value(),
				array(
					'expires'  => time() + AMIS_CS_COOKIE_DAYS * DAY_IN_SECONDS,
					'path'     => COOKIEPATH ? COOKIEPATH : '/',
					'domain'   => COOKIE_DOMAIN,
					'secure'   => is_ssl(),
					'httponly' => true,
					'samesite' => 'Lax',
				)
			);
			wp_safe_redirect( remove_query_arg( AMIS_CS_QUERY_VAR ) );
			exit;
		}
	}

	// 2. Chi ha fatto l'accesso o ha il cookie di anteprima vede il sito vero, mai in cache.
	if ( is_user_logged_in() || amis_cs_has_preview_cookie() ) {
		amis_cs_no_cache();
		return;
	}

	// 3. Tutti gli altri: pagina "Coming soon".
	// Anche il sipario non va in cache: la cache di Aruba non riconosce il cookie di anteprima
	// e servirebbe il sipario salvato anche a chi ha aperto il link segreto.
	amis_cs_no_cache();
	status_header( 200 );
	header( 'Content-Type: text/html; charset=' . get_option( 'blog_charset' ) );
	if ( ! is_front_page() ) {
		header( 'X-Robots-Tag: noindex' );
	}
	require dirname( AMIS_CS_FILE ) . '/templates/coming-soon.php';
	exit;
}
add_action( 'template_redirect', 'amis_cs_template_redirect', 0 );

/**
 * Chiude ai visitatori anche la lettura dei contenuti dall'API REST di WordPress
 * (wp/v2: pagine, articoli, media, utenti…), altrimenti il sito in costruzione
 * sarebbe leggibile da /wp-json/. Gli altri namespace (moduli, plugin) restano aperti.
 *
 * @param mixed           $result  Risposta già pronta, se c'è.
 * @param WP_REST_Server  $server  Server REST.
 * @param WP_REST_Request $request Richiesta.
 * @return mixed
 */
function amis_cs_rest_guard( $result, $server, $request ) {
	if ( null !== $result || ! amis_cs_is_enabled() ) {
		return $result;
	}
	if ( 'GET' !== $request->get_method() && 'HEAD' !== $request->get_method() ) {
		return $result;
	}
	if ( ! str_starts_with( $request->get_route(), '/wp/v2' ) ) {
		return $result;
	}
	if ( is_user_logged_in() || amis_cs_has_preview_cookie() ) {
		return $result;
	}
	return new WP_Error( 'amis_cs_coming_soon', 'Sito in costruzione.', array( 'status' => 401 ) );
}
add_filter( 'rest_pre_dispatch', 'amis_cs_rest_guard', 10, 3 );

/**
 * Promemoria nella barra in alto per chi ha fatto l'accesso.
 */
function amis_cs_admin_bar( WP_Admin_Bar $bar ): void {
	if ( ! amis_cs_is_enabled() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$bar->add_node(
		array(
			'id'    => 'amis-cs',
			'title' => 'Coming soon attivo',
			'href'  => admin_url( 'options-general.php?page=amis-coming-soon' ),
			'meta'  => array( 'title' => 'Il pubblico vede la pagina Coming soon' ),
		)
	);
}
add_action( 'admin_bar_menu', 'amis_cs_admin_bar', 100 );

/**
 * Colore del promemoria nella barra in alto (bacheca e sito).
 */
function amis_cs_admin_bar_style(): void {
	if ( ! amis_cs_is_enabled() || ! is_admin_bar_showing() ) {
		return;
	}
	echo '<style>#wpadminbar #wp-admin-bar-amis-cs>.ab-item{background:#ffcc00;color:#2a0d0b;font-weight:600}#wpadminbar #wp-admin-bar-amis-cs>.ab-item:hover{background:#ffd633;color:#2a0d0b}</style>';
}
add_action( 'wp_head', 'amis_cs_admin_bar_style' );
add_action( 'admin_head', 'amis_cs_admin_bar_style' );

/**
 * Etichetta per chi guarda con il link segreto (senza account).
 */
function amis_cs_preview_badge(): void {
	if ( ! amis_cs_is_enabled() || is_user_logged_in() || ! amis_cs_has_preview_cookie() ) {
		return;
	}
	echo '<div role="status" style="position:fixed;left:50%;bottom:16px;transform:translateX(-50%);z-index:99999;background:#2a0d0b;color:#fbf3e4;font:500 14px/1.3 system-ui,sans-serif;padding:10px 16px;border-radius:999px;box-shadow:0 8px 24px rgba(0,0,0,.3)">Anteprima privata · il pubblico vede la pagina Coming soon</div>';
}
add_action( 'wp_footer', 'amis_cs_preview_badge' );
