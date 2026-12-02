<?php
/**
 * Title: Sipario della Home
 * Slug: amis-teater/sipario
 * Description: Apertura della Home: sipario rosso, logo con la tendina, la luna che scende da dietro la tendina, motto e pulsanti.
 * Categories: banner
 * Inserter: false
 *
 * Luna e filo sono staccati dal logo ufficiale (stesso disegno) e posizionati in CSS esattamente al loro posto;
 * una maschera con la sagoma della tendina li nasconde finché non escono da sotto la tendina.
 * Le immagini hanno data-no-lazy per non essere ritardate dal plugin di lazy load.
 *
 * @package Amis_Teater
 */

$amis_logo = get_theme_file_uri( 'assets/logo/amis-logo-oriz-bianco-senza-luna.webp' );
$amis_luna = get_theme_file_uri( 'assets/logo/amis-luna-filo.webp' );
?>
<!-- wp:html -->
<section class="amis-sipario" aria-label="<?php esc_attr_e( 'Apertura', 'amis-teater' ); ?>">
	<div class="amis-sipario-centro">
		<p class="amis-logo-hero">
			<img src="<?php echo esc_url( $amis_logo ); ?>" alt="<?php esc_attr_e( 'Associazione culturale Amis del Teàter', 'amis-teater' ); ?>" width="1800" height="586" fetchpriority="high" decoding="async" data-no-lazy="1" class="skip-lazy">
			<span class="amis-luna-maschera" aria-hidden="true"><span class="amis-luna-cala"><img src="<?php echo esc_url( $amis_luna ); ?>" alt="" width="160" height="240" data-no-lazy="1" class="skip-lazy"></span></span>
		</p>
		<h1 class="amis-motto"><?php esc_html_e( 'Teatro come strumento culturale e sociale', 'amis-teater' ); ?></h1>
		<p class="amis-lead-hero"><?php esc_html_e( 'Siamo un gruppo di amici con la passione per il teatro: mettiamo in scena spettacoli e usiamo il palco per promuovere la cultura e sostenere iniziative sociali.', 'amis-teater' ); ?></p>
		<div class="amis-azioni-hero">
			<a class="amis-btn amis-btn-crema" href="<?php echo esc_url( home_url( '/chi-siamo/' ) ); ?>"><?php esc_html_e( 'Chi siamo', 'amis-teater' ); ?></a>
			<a class="amis-btn amis-btn-bordo-crema" href="<?php echo esc_url( home_url( '/associati/' ) ); ?>"><?php esc_html_e( 'Assòciati', 'amis-teater' ); ?></a>
		</div>
	</div>
</section>
<!-- /wp:html -->
