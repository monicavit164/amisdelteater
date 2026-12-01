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
