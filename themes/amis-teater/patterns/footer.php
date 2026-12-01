<?php
/**
 * Title: Piè di pagina Amis del Teàter
 * Slug: amis-teater/footer
 * Description: Fondo scuro con logo bianco, contatti ufficiali e copyright.
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: true
 *
 * @package Amis_Teater
 */

?>
<!-- wp:group {"metadata":{"name":"Piè di pagina"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0"},"blockGap":"var:preset|spacing|large"},"elements":{"link":{"color":{"text":"var:preset|color|carta"},":hover":{"color":{"text":"var:preset|color|luna"}}}}},"backgroundColor":"palco","textColor":"carta","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-carta-color has-palco-background-color has-text-color has-background has-link-color" style="margin-top:0;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--large);padding-left:var(--wp--preset--spacing--medium)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|large"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"50%"} -->
		<div class="wp-block-column" style="flex-basis:50%">
			<!-- wp:pattern {"slug":"amis-teater/logo-bianco"} /-->
			<!-- wp:paragraph {"fontSize":"small","style":{"color":{"text":"#d9c7bd"}}} -->
			<p class="has-text-color has-small-font-size" style="color:#d9c7bd"><?php esc_html_e( 'Associazione culturale di promozione teatrale.', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"width":"50%"} -->
		<div class="wp-block-column" style="flex-basis:50%">
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","letterSpacing":"0.02em"},"color":{"text":"#d9c7bd"}},"fontSize":"x-small"} -->
			<p class="has-text-color has-x-small-font-size" style="color:#d9c7bd;font-weight:500;letter-spacing:0.02em"><?php esc_html_e( 'Contatti', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><a href="mailto:info@amisdelteater.org">info@amisdelteater.org</a><br><a href="https://www.instagram.com/amisdelteater/" target="_blank" rel="noopener">Instagram @amisdelteater</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"rgba(251,243,228,0.15)","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|medium"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide" style="border-top-color:rgba(251,243,228,0.15);border-top-width:1px;padding-top:var(--wp--preset--spacing--medium)">
		<!-- wp:paragraph {"fontSize":"x-small","style":{"color":{"text":"#c9b8ae"}}} -->
		<p class="has-text-color has-x-small-font-size" style="color:#c9b8ae">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Amis del Teàter · <?php esc_html_e( 'associazione culturale', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
