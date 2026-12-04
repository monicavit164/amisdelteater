<?php
/**
 * Tema figlio Amis del Teàter.
 *
 * Quasi tutto lo stile è in theme.json; qui si carica solo style.css
 * del tema figlio, che Ollie da solo non carica.
 *
 * @package Amis_Teater
 */

defined( 'ABSPATH' ) || exit;

/**
 * Carica il foglio di stile del tema figlio dopo quello di Ollie.
 */
function amis_teater_enqueue_styles(): void {
	wp_enqueue_style(
		'amis-teater',
		get_stylesheet_uri(),
		array( 'ollie' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'amis_teater_enqueue_styles', 20 );

/**
 * Lo stesso foglio di stile anche nell'editor, così si lavora vedendo il risultato vero.
 */
function amis_teater_editor_styles(): void {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'amis_teater_editor_styles' );

/**
 * Home: la luna scende solo la prima volta che si apre la Home nella visita.
 * Lo script sta nell'<head>, prima che la pagina si disegni, così dalle volte
 * successive la luna è già al suo posto senza scatti.
 */
function amis_teater_luna_head(): void {
	if ( ! is_front_page() ) {
		return;
	}
	wp_print_inline_script_tag(
		"try{if(sessionStorage.getItem('amis-luna')){document.documentElement.classList.add('luna-vista');}else{sessionStorage.setItem('amis-luna','1');}}catch(e){}"
	);
}
add_action( 'wp_head', 'amis_teater_luna_head', 1 );

/**
 * Home: toccando la luna, dondola di nuovo (solo se non è attivo "riduci movimento").
 */
function amis_teater_luna_footer(): void {
	if ( ! is_front_page() ) {
		return;
	}
	wp_print_inline_script_tag(
		"(function(){var l=document.querySelector('.amis-luna-cala');if(!l||!window.matchMedia('(prefers-reduced-motion: no-preference)').matches){return;}l.style.cursor='pointer';l.addEventListener('click',function(){l.classList.remove('amis-dondola-ora');void l.offsetWidth;l.classList.add('amis-dondola-ora');});})();"
	);
}
add_action( 'wp_footer', 'amis_teater_luna_footer' );

/**
 * Immagini più leggere: le versioni ridimensionate delle foto JPEG, PNG e HEIC
 * caricate nella Libreria media vengono salvate in WebP.
 * L'originale caricato resta com'è. Se il server non sa scrivere WebP,
 * WordPress continua da solo a usare il formato originale.
 *
 * @param array $formats Formato di partenza => formato di uscita.
 * @return array
 */
function amis_teater_immagini_webp( array $formats ): array {
	$formats['image/jpeg'] = 'image/webp';
	$formats['image/png']  = 'image/webp';
	// Foto dell'iPhone (HEIC/HEIF): WordPress di suo le convertirebbe in JPEG.
	foreach ( array( 'image/heic', 'image/heif', 'image/heic-sequence', 'image/heif-sequence' ) as $amis_mime ) {
		$formats[ $amis_mime ] = 'image/webp';
	}
	return $formats;
}
add_filter( 'image_editor_output_format', 'amis_teater_immagini_webp', 20 ); // dopo la regola di WordPress per HEIC.

/**
 * Stile "Passe-partout" per il blocco Immagine: bordo color carta e ombra morbida,
 * come una stampa fotografica. Si sceglie dall'editor (Stili del blocco Immagine).
 */
function amis_teater_stili_blocchi(): void {
	register_block_style(
		'core/image',
		array(
			'name'  => 'passepartout',
			'label' => __( 'Passe-partout', 'amis-teater' ),
		)
	);
}
add_action( 'init', 'amis_teater_stili_blocchi' );

/**
 * Immagini dentro una colonna: dice al browser quanto è larga davvero la foto,
 * così scarica la versione giusta (es. 1024 px) invece di quella da 2048.
 * 1) la colonna segna le sue immagini con la propria larghezza (data-amis-col);
 * 2) quando WordPress aggiunge srcset/sizes, sostituiamo sizes con la misura reale.
 *
 * @param string $html  HTML della colonna.
 * @param array  $block Dati del blocco.
 * @return string
 */
function amis_teater_segna_colonne( string $html, array $block ): string {
	$larghezza = (string) ( $block['attrs']['width'] ?? '' );
	if ( ! str_ends_with( $larghezza, '%' ) || ! str_contains( $html, '<img' ) ) {
		return $html;
	}
	$quota = (float) $larghezza / 100;
	if ( $quota <= 0 || $quota > 1 ) {
		return $html;
	}
	return str_replace( '<img ', '<img data-amis-col="' . esc_attr( (string) round( $quota, 3 ) ) . '" ', $html );
}
add_filter( 'render_block_core/column', 'amis_teater_segna_colonne', 10, 2 );

/**
 * @param string $img     Tag img già completo di srcset/sizes.
 * @return string
 */
function amis_teater_sizes_colonne( string $img ): string {
	if ( ! preg_match( '/\sdata-amis-col="([0-9.]+)"/', $img, $m ) ) {
		return $img;
	}
	$img   = str_replace( $m[0], '', $img );
	$sizes = '(max-width: 781px) 92vw, calc((min(100vw, 1040px) - 64px) * ' . $m[1] . ')';
	if ( str_contains( $img, ' sizes="' ) ) {
		$img = preg_replace( '/\ssizes="[^"]*"/', ' sizes="' . esc_attr( $sizes ) . '"', $img );
	}
	return $img;
}
add_filter( 'wp_content_img_tag', 'amis_teater_sizes_colonne', 20 );

/**
 * Home: linea di volo tratteggiata dietro le foto di "Cosa facciamo" (circa 2 KB, solo in Home).
 */
function amis_teater_linea_volo(): void {
	if ( ! is_front_page() ) {
		return;
	}
	wp_enqueue_script(
		'amis-volo',
		get_stylesheet_directory_uri() . '/assets/js/volo.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'amis_teater_linea_volo' );

/**
 * Menu fisso in tutte le pagine (circa 1 KB): barra che si abbassa scorrendo,
 * in Home diventa chiara dopo il sipario, sul telefono si nasconde scorrendo verso il basso.
 */
function amis_teater_menu_fisso(): void {
	wp_enqueue_script(
		'amis-testata',
		get_stylesheet_directory_uri() . '/assets/js/testata.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'amis_teater_menu_fisso' );

/**
 * Pagina Sostienici: pulsante "Copia" per IBAN e causale (meno di 1 KB),
 * solo nelle pagine che hanno paragrafi con la classe amis-copiabile.
 */
function amis_teater_copia(): void {
	if ( ! is_singular() || ! str_contains( (string) get_post_field( 'post_content' ), 'amis-copiabile' ) ) {
		return;
	}
	wp_enqueue_script(
		'amis-copia',
		get_stylesheet_directory_uri() . '/assets/js/copia.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'amis_teater_copia' );
