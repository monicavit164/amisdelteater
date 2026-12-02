<?php
/**
 * Title: Menu principale Amis del Teàter
 * Slug: amis-teater/menu
 * Description: Menu del sito: Chi siamo, Eventi, Teàter a Porter, Rete, Assòciati, Scuola di teatro (sito della scuola Macró Maudit) e il pulsante Sostienici.
 * Categories: header
 * Inserter: false
 *
 * Le pagine di destinazione si creano a parte; finché non esistono i link danno "pagina non trovata".
 *
 * @package Amis_Teater
 */

$amis_menu = array(
	array( __( 'Chi siamo', 'amis-teater' ), '/chi-siamo/', '' ),
	array( __( 'Eventi', 'amis-teater' ), '/eventi/', '' ),
	array( 'Teàter a Porter', '/teater-a-porter/', '' ),
	array( __( 'Rete', 'amis-teater' ), '/rete/', '' ),
	array( __( 'Assòciati', 'amis-teater' ), '/associati/', '' ),
	array( __( 'Scuola di teatro', 'amis-teater' ), 'https://www.macromaudit.org/', '' ), // sito della scuola Macró Maudit, si apre in una nuova scheda.
	array( __( 'Sostienici', 'amis-teater' ), '/teatro-sospeso/', 'amis-menu-cta' ),
);
?>
<!-- wp:navigation {"icon":"menu","overlayBackgroundColor":"base","overlayTextColor":"main","className":"amis-menu","style":{"spacing":{"blockGap":"var:preset|spacing|medium"}},"fontSize":"small","layout":{"type":"flex","justifyContent":"right"}} -->
<?php foreach ( $amis_menu as $amis_voce ) : ?>
<?php $amis_esterno = str_starts_with( $amis_voce[1], 'http' ); ?>
<!-- wp:navigation-link <?php echo wp_json_encode( array_filter( array( 'label' => $amis_voce[0], 'url' => $amis_esterno ? $amis_voce[1] : home_url( $amis_voce[1] ), 'kind' => 'custom', 'isTopLevelLink' => true, 'opensInNewTab' => $amis_esterno, 'className' => $amis_voce[2] ) ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?> /-->
<?php endforeach; ?>
<!-- /wp:navigation -->
