<?php
/**
 * Pagina Impostazioni → Coming soon.
 *
 * @package Amis_Coming_Soon
 */

defined( 'ABSPATH' ) || exit;

/**
 * Voce di menu sotto Impostazioni.
 */
function amis_cs_admin_menu(): void {
	add_options_page( 'Coming soon', 'Coming soon', 'manage_options', 'amis-coming-soon', 'amis_cs_render_settings' );
}
add_action( 'admin_menu', 'amis_cs_admin_menu' );

/**
 * Link "Impostazioni" nella lista dei plugin.
 *
 * @param string[] $links Link esistenti.
 * @return string[]
 */
function amis_cs_plugin_links( array $links ): array {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=amis-coming-soon' ) ) . '">Impostazioni</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( AMIS_CS_FILE ), 'amis_cs_plugin_links' );

/**
 * Salva le azioni della pagina: attiva/disattiva e nuovo link segreto.
 */
function amis_cs_handle_post(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Non hai i permessi per questa azione.', '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'amis_cs_settings' );

	$action = isset( $_POST['amis_cs_action'] ) ? sanitize_key( wp_unslash( $_POST['amis_cs_action'] ) ) : '';
	$notice = '';

	if ( 'toggle' === $action ) {
		$enable = ! empty( $_POST['amis_cs_enable'] );
		update_option( AMIS_CS_OPTION_ENABLED, $enable ? 1 : 0 );
		$notice = $enable ? 'enabled' : 'disabled';
	} elseif ( 'regenerate' === $action ) {
		update_option( AMIS_CS_OPTION_TOKEN, amis_cs_new_token(), false );
		$notice = 'regenerated';
	}

	wp_safe_redirect( add_query_arg( 'amis_cs_notice', $notice, admin_url( 'options-general.php?page=amis-coming-soon' ) ) );
	exit;
}
add_action( 'admin_post_amis_cs_settings', 'amis_cs_handle_post' );

/**
 * Disegna la pagina delle impostazioni.
 */
function amis_cs_render_settings(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$enabled = amis_cs_is_enabled();
	$url     = amis_cs_preview_url();
	$notice  = isset( $_GET['amis_cs_notice'] ) ? sanitize_key( wp_unslash( $_GET['amis_cs_notice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- solo messaggio.
	$notices = array(
		'enabled'     => 'Modalità Coming soon attivata: il pubblico vede il sipario.',
		'disabled'    => 'Modalità Coming soon disattivata: il sito è visibile a tutti.',
		'regenerated' => 'Nuovo link creato. Il link vecchio non funziona più: chi lo usava deve ricevere quello nuovo.',
	);
	?>
	<div class="wrap amis-cs-wrap">
		<h1>Coming soon</h1>

		<?php if ( isset( $notices[ $notice ] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notices[ $notice ] ); ?></p></div>
		<?php endif; ?>

		<div class="amis-cs-stato <?php echo $enabled ? 'is-on' : 'is-off'; ?>">
			<span class="amis-cs-pallino" aria-hidden="true"></span>
			<div>
				<p class="amis-cs-stato-titolo"><?php echo $enabled ? 'Il sipario è chiuso' : 'Il sipario è aperto'; ?></p>
				<p class="amis-cs-stato-testo">
					<?php
					echo $enabled
						? 'I visitatori vedono solo la pagina Coming soon, a qualsiasi indirizzo. Tu, e chi apre il link di anteprima, vedete il sito vero.'
						: 'Il sito è pubblico: tutti vedono le pagine vere.';
					?>
				</p>
			</div>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'amis_cs_settings' ); ?>
				<input type="hidden" name="action" value="amis_cs_settings">
				<input type="hidden" name="amis_cs_action" value="toggle">
				<input type="hidden" name="amis_cs_enable" value="<?php echo $enabled ? '' : '1'; ?>">
				<?php if ( $enabled ) : ?>
					<button type="submit" class="button button-secondary" onclick="return confirm('Aprire il sito a tutti? I visitatori vedranno le pagine vere.');">Apri il sito a tutti</button>
				<?php else : ?>
					<button type="submit" class="button button-primary">Chiudi il sipario</button>
				<?php endif; ?>
			</form>
		</div>

		<h2>Link di anteprima</h2>
		<p>Manda questo link a chi deve vedere il sito in costruzione senza avere un account. Dopo averlo aperto, per <?php echo esc_html( (string) AMIS_CS_COOKIE_DAYS ); ?> giorni quella persona vede il sito vero da quel browser.</p>
		<div class="amis-cs-link">
			<input type="text" id="amis-cs-url" class="large-text code" readonly value="<?php echo esc_attr( $url ); ?>" onclick="this.select()">
			<button type="button" class="button" id="amis-cs-copia">Copia link</button>
		</div>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="amis-cs-rigenera">
			<?php wp_nonce_field( 'amis_cs_settings' ); ?>
			<input type="hidden" name="action" value="amis_cs_settings">
			<input type="hidden" name="amis_cs_action" value="regenerate">
			<p>Se il link è finito in mani sbagliate, creane uno nuovo: quello vecchio smette subito di funzionare, anche per chi l'aveva già aperto.</p>
			<button type="submit" class="button button-link-delete" onclick="return confirm('Creare un nuovo link? Quello vecchio smetterà di funzionare per tutti.');">Crea un nuovo link</button>
		</form>
	</div>

	<style>
		.amis-cs-wrap { max-width: 760px; }
		.amis-cs-stato { display: grid; grid-template-columns: auto 1fr auto; gap: 16px; align-items: center; margin: 20px 0 32px; padding: 20px 24px; border-radius: 12px; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.08), 0 8px 24px rgba(0,0,0,.04); }
		.amis-cs-stato.is-on { background: #a02c2c; color: #fbf3e4; }
		.amis-cs-stato p { margin: 0; }
		.amis-cs-stato-titolo { font-size: 18px; font-weight: 600; }
		.amis-cs-stato-testo { margin-top: 4px !important; opacity: .9; }
		.amis-cs-pallino { width: 14px; height: 14px; border-radius: 50%; background: #2e7d32; }
		.amis-cs-stato.is-on .amis-cs-pallino { background: #ffcc00; box-shadow: 0 0 0 4px rgba(255,204,0,.25); }
		.amis-cs-stato.is-on .button { background: #fbf3e4; border-color: #fbf3e4; color: #2a0d0b; }
		.amis-cs-stato.is-on .button:hover, .amis-cs-stato.is-on .button:focus { background: #ffcc00; border-color: #ffcc00; color: #2a0d0b; }
		.amis-cs-stato.is-on .button:focus { box-shadow: 0 0 0 2px #a02c2c, 0 0 0 4px #ffcc00; }
		.amis-cs-rigenera .button-link-delete { color: #b32d2e; border-color: #b32d2e; }
		.amis-cs-link { display: flex; gap: 8px; align-items: center; }
		.amis-cs-link input { font-size: 13px; }
		.amis-cs-rigenera { margin-top: 28px; padding-top: 16px; border-top: 1px solid #dcdcde; }
		@media (max-width: 600px) { .amis-cs-stato { grid-template-columns: auto 1fr; } .amis-cs-stato form { grid-column: 1 / -1; } .amis-cs-link { flex-direction: column; align-items: stretch; } }
	</style>
	<script>
		document.getElementById('amis-cs-copia').addEventListener('click', function () {
			var input = document.getElementById('amis-cs-url'), btn = this;
			navigator.clipboard.writeText(input.value).then(function () {
				btn.textContent = 'Copiato';
				setTimeout(function () { btn.textContent = 'Copia link'; }, 2000);
			}, function () { input.select(); });
		});
	</script>
	<?php
}
