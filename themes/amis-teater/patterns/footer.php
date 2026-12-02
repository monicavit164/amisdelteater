<?php
/**
 * Title: Piè di pagina Amis del Teàter
 * Slug: amis-teater/footer
 * Description: Fondo scuro con logo bianco, contatti con icone, sede e piccola mappa.
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: true
 *
 * La mappa è un'unica immagine statica (assets/mappa-sede.webp, da OpenStreetMap):
 * niente script né cookie di terzi. Al clic apre la scheda della sede (Macró Maudit Teàter) su Google Maps.
 *
 * @package Amis_Teater
 */

$amis_maps  = 'https://maps.app.goo.gl/5VjBUvB6UaMkeD5f6'; // Scheda della sede su Google Maps (Macró Maudit Teàter): Amis del Teàter non ha una scheda propria.
$amis_mappa = get_theme_file_uri( 'assets/mappa-sede.webp' );
?>
<!-- wp:group {"metadata":{"name":"Piè di pagina"},"align":"full","className":"amis-piede","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|large","right":"var:preset|spacing|medium","left":"var:preset|spacing|medium"},"margin":{"top":"0"},"blockGap":"var:preset|spacing|large"},"elements":{"link":{"color":{"text":"var:preset|color|carta"},":hover":{"color":{"text":"var:preset|color|luna"}}}}},"backgroundColor":"palco","textColor":"carta","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull amis-piede has-carta-color has-palco-background-color has-text-color has-background has-link-color" style="margin-top:0;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--large);padding-left:var(--wp--preset--spacing--medium)">
	<!-- wp:group {"align":"wide","className":"amis-piede-in","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide amis-piede-in">
		<!-- wp:group {"className":"amis-piede-col","layout":{"type":"default"}} -->
		<div class="wp-block-group amis-piede-col">
			<!-- wp:pattern {"slug":"amis-teater/logo-bianco"} /-->
			<!-- wp:paragraph {"className":"amis-piede-motto"} -->
			<p class="amis-piede-motto"><?php esc_html_e( 'Teatro come strumento culturale e sociale.', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"className":"amis-piede-col","layout":{"type":"default"}} -->
		<div class="wp-block-group amis-piede-col">
			<!-- wp:paragraph {"className":"amis-piede-titolo"} -->
			<p class="amis-piede-titolo"><?php esc_html_e( 'Contatti e sede', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:html -->
			<ul class="amis-contatti">
				<li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg><span><span class="screen-reader-text"><?php esc_html_e( 'Indirizzo:', 'amis-teater' ); ?> </span>Via Grigna 5<br>20155 Milano<small><?php esc_html_e( 'Nella sede della scuola di teatro', 'amis-teater' ); ?> <a href="https://www.macromaudit.org" target="_blank" rel="noopener">Macró Maudit</a></small></span></li>
				<li><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/></svg><a href="mailto:info@amisdelteater.org"><span class="screen-reader-text"><?php esc_html_e( 'Email:', 'amis-teater' ); ?> </span>info@amisdelteater.org</a></li>
				<li><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".6"/></svg><a href="https://www.instagram.com/amisdelteater/" target="_blank" rel="noopener"><span class="screen-reader-text"><?php esc_html_e( 'Instagram:', 'amis-teater' ); ?> </span>@amisdelteater</a></li>
			</ul>
			<!-- /wp:html -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"className":"amis-piede-col amis-piede-col-mappa","layout":{"type":"default"}} -->
		<div class="wp-block-group amis-piede-col amis-piede-col-mappa">
			<!-- wp:paragraph {"className":"amis-piede-titolo"} -->
			<p class="amis-piede-titolo"><?php esc_html_e( 'Dove siamo', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:html -->
			<a class="amis-mappa" href="<?php echo esc_url( $amis_maps ); ?>" target="_blank" rel="noopener">
				<img src="<?php echo esc_url( $amis_mappa ); ?>" alt="<?php esc_attr_e( 'Mappa: Via Grigna 5, Milano. Apri in Google Maps', 'amis-teater' ); ?>" width="520" height="318" loading="lazy" decoding="async">
				<svg class="amis-mappa-pin" viewBox="0 0 30 40" aria-hidden="true"><path d="M15 39S2 24.5 2 14.5a13 13 0 0 1 26 0C28 24.5 15 39 15 39z" fill="#a02c2c" stroke="#fbf3e4" stroke-width="2"/><circle cx="15" cy="14.5" r="4.5" fill="#ffcc00"/></svg>
				<span class="amis-mappa-apri" aria-hidden="true"><?php esc_html_e( 'Apri la mappa', 'amis-teater' ); ?> ↗</span>
			</a>
			<p class="amis-mappa-credito"><?php esc_html_e( 'Mappa ©', 'amis-teater' ); ?> <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener"><?php esc_html_e( 'contributori OpenStreetMap', 'amis-teater' ); ?></a></p>
			<!-- /wp:html -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"align":"wide","className":"amis-piede-fondo","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide amis-piede-fondo">
		<!-- wp:paragraph -->
		<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Amis del Teàter · <?php esc_html_e( 'associazione culturale', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
