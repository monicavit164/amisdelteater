<?php
/**
 * Title: Home Amis del Teàter (contenuto)
 * Slug: amis-teater/home
 * Description: Contenuto della Home sotto il sipario: Cosa facciamo (Teàter Studio, Teàter a Porter, Teàter di Quartiere), prossimo appuntamento, Entra in scena con noi, Instagram.
 * Categories: featured
 * Post Types: page
 * Inserter: true
 *
 * I riquadri colorati "foto …" sono segnaposto: in editor si sostituiscono con un blocco Immagine.
 *
 * @package Amis_Teater
 */

?>
<!-- wp:group {"metadata":{"name":"Cosa facciamo"},"align":"full","className":"amis-sezione amis-cosa","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull amis-sezione amis-cosa">
	<!-- wp:heading {"textAlign":"center","className":"amis-titolo-sezione"} -->
	<h2 class="wp-block-heading has-text-align-center amis-titolo-sezione"><?php esc_html_e( 'Cosa facciamo', 'amis-teater' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"amis-anima"} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center amis-anima">
		<!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%">
			<!-- wp:group {"className":"amis-foto amis-foto-studio","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-foto amis-foto-studio">
				<!-- wp:paragraph {"className":"amis-foto-didascalia"} -->
				<p class="amis-foto-didascalia"><?php esc_html_e( 'foto di una nostra messa in scena', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%">
			<!-- wp:heading {"level":3,"className":"amis-anima-titolo"} -->
			<h3 class="wp-block-heading amis-anima-titolo">Teàter Studio</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"amis-anima-testo"} -->
			<p class="amis-anima-testo"><?php esc_html_e( 'Il teatro è il più bel gioco che conosciamo, e per questo lo facciamo sul serio. Scegliamo o scriviamo i testi, proviamo insieme, costruiamo le scene e, infine, portiamo sul palco i nostri spettacoli.', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"amis-link-freccia"} -->
			<p class="amis-link-freccia"><a href="<?php echo esc_url( home_url( '/chi-siamo/' ) ); ?>"><?php esc_html_e( 'Scopri la compagnia', 'amis-teater' ); ?> →</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"amis-anima amis-anima-inversa"} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center amis-anima amis-anima-inversa">
		<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%">
			<!-- wp:heading {"level":3,"className":"amis-anima-titolo"} -->
			<h3 class="wp-block-heading amis-anima-titolo">Teàter a Porter</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"amis-anima-testo"} -->
			<p class="amis-anima-testo"><?php esc_html_e( 'Spettacoli con uno sfondo civile e sociale, dalla Resistenza alla storia di Giorgio Ambrosoli, che riproponiamo a scuole, enti e associazioni che vogliono ospitarli.', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"amis-link-freccia"} -->
			<p class="amis-link-freccia"><a href="<?php echo esc_url( home_url( '/teater-a-porter/' ) ); ?>"><?php esc_html_e( 'Scopri gli spettacoli da ospitare', 'amis-teater' ); ?> →</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%">
			<!-- wp:group {"className":"amis-foto amis-foto-porter","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-foto amis-foto-porter">
				<!-- wp:paragraph {"className":"amis-foto-didascalia"} -->
				<p class="amis-foto-didascalia"><?php esc_html_e( 'foto di uno spettacolo civile', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"amis-anima"} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center amis-anima">
		<!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%">
			<!-- wp:group {"className":"amis-foto amis-foto-quartiere","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-foto amis-foto-quartiere">
				<!-- wp:paragraph {"className":"amis-foto-didascalia"} -->
				<p class="amis-foto-didascalia"><?php esc_html_e( 'foto di una Domenica al Teàter', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%">
			<!-- wp:heading {"level":3,"className":"amis-anima-titolo"} -->
			<h3 class="wp-block-heading amis-anima-titolo">Teàter di Quartiere</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"amis-anima-testo"} -->
			<p class="amis-anima-testo"><?php esc_html_e( 'Organizziamo eventi nella nostra sede e in altri spazi per portare la cultura nel quartiere in cui viviamo, come Le Domeniche al Teàter.', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"amis-link-freccia"} -->
			<p class="amis-link-freccia"><a href="<?php echo esc_url( home_url( '/eventi/' ) ); ?>"><?php esc_html_e( 'Vai agli eventi', 'amis-teater' ); ?> →</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Prossimo appuntamento"},"align":"full","className":"amis-sezione amis-prossimo","backgroundColor":"tertiary","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull amis-sezione amis-prossimo has-tertiary-background-color has-background">
	<!-- wp:group {"align":"wide","className":"amis-prossimo-in","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide amis-prossimo-in">
		<!-- wp:paragraph {"className":"amis-prossimo-data"} -->
		<p class="amis-prossimo-data"><strong>15</strong> <?php esc_html_e( 'febbraio', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:group {"className":"amis-prossimo-info","layout":{"type":"default"}} -->
		<div class="wp-block-group amis-prossimo-info">
			<!-- wp:paragraph {"className":"amis-prossimo-rassegna"} -->
			<p class="amis-prossimo-rassegna">Le Domeniche al Teàter</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"className":"amis-prossimo-titolo"} -->
			<h2 class="wp-block-heading amis-prossimo-titolo"><?php esc_html_e( 'Titolo del prossimo appuntamento', 'amis-teater' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"amis-prossimo-dove"} -->
			<p class="amis-prossimo-dove"><?php esc_html_e( 'Domenica · ore 17:00 · nella nostra sede', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/eventi/' ) ); ?>"><?php esc_html_e( 'Tutte le date', 'amis-teater' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Entra in scena con noi"},"align":"full","className":"amis-sezione amis-partecipa","backgroundColor":"primary","textColor":"bianco","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull amis-sezione amis-partecipa has-bianco-color has-primary-background-color has-text-color has-background">
	<!-- wp:heading {"textAlign":"center","className":"amis-titolo-sezione"} -->
	<h2 class="wp-block-heading has-text-align-center amis-titolo-sezione"><?php esc_html_e( 'Entra in scena con noi', 'amis-teater' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:columns {"className":"amis-partecipa-due"} -->
	<div class="wp-block-columns amis-partecipa-due">
		<!-- wp:column {"className":"amis-partecipa-box"} -->
		<div class="wp-block-column amis-partecipa-box">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php esc_html_e( 'Assòciati', 'amis-teater' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Sul palco, dietro le quinte o in platea: diventa socio e partecipa alla vita della compagnia.', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-fill amis-btn-chiaro"} -->
				<div class="wp-block-button is-style-fill amis-btn-chiaro"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/associati/' ) ); ?>"><?php esc_html_e( 'Come associarsi', 'amis-teater' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"className":"amis-partecipa-box"} -->
		<div class="wp-block-column amis-partecipa-box">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php esc_html_e( 'Teatro sospeso', 'amis-teater' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Con una donazione o un nostro gadget sostieni gli spettacoli e le attività dell’associazione.', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline amis-btn-bordo-chiaro"} -->
				<div class="wp-block-button is-style-outline amis-btn-bordo-chiaro"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/teatro-sospeso/' ) ); ?>"><?php esc_html_e( 'Sostienici', 'amis-teater' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Instagram"},"align":"full","className":"amis-sezione amis-insta","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull amis-sezione amis-insta">
	<!-- wp:group {"align":"wide","className":"amis-insta-testa","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide amis-insta-testa">
		<!-- wp:heading {"className":"amis-titolo-sezione"} -->
		<h2 class="wp-block-heading amis-titolo-sezione"><?php esc_html_e( 'Dietro le quinte', 'amis-teater' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"amis-link-freccia"} -->
		<p class="amis-link-freccia"><a href="https://www.instagram.com/amisdelteater/" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Seguici su Instagram @amisdelteater', 'amis-teater' ); ?> →</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"align":"wide","className":"amis-insta-griglia","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide amis-insta-griglia">
		<!-- wp:paragraph {"className":"amis-insta-post amis-insta-1"} -->
		<p class="amis-insta-post amis-insta-1"><?php esc_html_e( 'post Instagram', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"amis-insta-post amis-insta-2"} -->
		<p class="amis-insta-post amis-insta-2"><?php esc_html_e( 'post Instagram', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"amis-insta-post amis-insta-3"} -->
		<p class="amis-insta-post amis-insta-3"><?php esc_html_e( 'post Instagram', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"amis-insta-post amis-insta-4"} -->
		<p class="amis-insta-post amis-insta-4"><?php esc_html_e( 'post Instagram', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"amis-insta-post amis-insta-5"} -->
		<p class="amis-insta-post amis-insta-5"><?php esc_html_e( 'post Instagram', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"amis-insta-post amis-insta-6"} -->
		<p class="amis-insta-post amis-insta-6"><?php esc_html_e( 'post Instagram', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
