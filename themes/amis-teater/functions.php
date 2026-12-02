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
