<?php
/**
 * Title: Pagina Assòciati (contenuto)
 * Slug: amis-teater/associati
 * Description: Contenuto della pagina Assòciati: perché associarsi con la tessera (quota e validità), vantaggi per i soci, come associarsi e statuto.
 * Categories: featured
 * Post Types: page
 * Inserter: true
 *
 * Prototipo approvato: prototipi/associati-v3.html (03/12/2026).
 * Il link al PDF dello statuto è da completare dall’editor ("Scopri le convenzioni" → /convenzioni/ dal tema 1.9.0).
 *
 * @package Amis_Teater
 */

$amis_logo = get_theme_file_uri( 'assets/logo/amis-logo-oriz-bianco-piede.webp' );
?>
<!-- wp:group {"metadata":{"name":"Perché associarsi"},"align":"full","className":"amis-sezione amis-assoc-apertura","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull amis-sezione amis-assoc-apertura">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"amis-assoc-griglia"} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center amis-assoc-griglia">
		<!-- wp:column {"verticalAlignment":"center","width":"57%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:57%">
			<!-- wp:paragraph {"className":"amis-occhiello"} -->
			<p class="amis-occhiello"><?php esc_html_e( 'Assòciati', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":1,"className":"amis-assoc-titolo"} -->
			<h1 class="wp-block-heading amis-assoc-titolo"><?php esc_html_e( 'Unisciti agli Amis', 'amis-teater' ); ?></h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"amis-assoc-lead"} -->
			<p class="amis-assoc-lead"><?php esc_html_e( 'Associarsi è il modo più concreto per sostenere le nostre attività e aiutarci a realizzare i nostri progetti: spettacoli, eventi nel quartiere, iniziative di impegno civile.', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"amis-assoc-testo"} -->
			<p class="amis-assoc-testo"><?php esc_html_e( 'I soci partecipano alle assemblee e alle decisioni dell’associazione e, se vogliono, possono darci una mano anche attivamente, ognuno in base alle proprie possibilità.', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"43%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:43%">
			<!-- wp:group {"metadata":{"name":"Tessera"},"className":"amis-tessera","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-tessera">
				<!-- wp:group {"className":"amis-tessera-fascetta","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
				<div class="wp-block-group amis-tessera-fascetta">
					<!-- wp:image {"width":"141px","sizeSlug":"full","linkDestination":"none","className":"amis-tessera-logo"} -->
					<figure class="wp-block-image size-full is-resized amis-tessera-logo"><img src="<?php echo esc_url( $amis_logo ); ?>" alt="<?php esc_attr_e( 'Amis del Teàter', 'amis-teater' ); ?>" width="442" height="144" style="width:141px"/></figure>
					<!-- /wp:image -->
					<!-- wp:paragraph {"className":"amis-tessera-etichetta"} -->
					<p class="amis-tessera-etichetta"><?php esc_html_e( 'Tessera socio', 'amis-teater' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:paragraph {"className":"amis-tessera-prezzo"} -->
				<p class="amis-tessera-prezzo">20 €</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"amis-tessera-periodo"} -->
				<p class="amis-tessera-periodo"><?php echo wp_kses_post( __( 'Valida <strong>dal 1° settembre al 31 agosto</strong>', 'amis-teater' ) ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Vantaggi e come associarsi"},"align":"full","backgroundColor":"tertiary","className":"amis-sezione amis-assoc-soci","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull amis-sezione amis-assoc-soci has-tertiary-background-color has-background">
	<!-- wp:columns {"align":"wide","className":"amis-assoc-griglia"} -->
	<div class="wp-block-columns alignwide amis-assoc-griglia">
		<!-- wp:column {"width":"55%"} -->
		<div class="wp-block-column" style="flex-basis:55%">
			<!-- wp:heading {"className":"amis-assoc-h2"} -->
			<h2 class="wp-block-heading amis-assoc-h2"><?php esc_html_e( 'Vantaggi per i soci', 'amis-teater' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:group {"metadata":{"name":"Vantaggio: informato"},"className":"amis-vantaggio amis-v-info","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-vantaggio amis-v-info">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Sempre informato', 'amis-teater' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Ti teniamo aggiornato su spettacoli, eventi e progetti.', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"metadata":{"name":"Vantaggio: eventi"},"className":"amis-vantaggio amis-v-eventi","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-vantaggio amis-v-eventi">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Eventi gratuiti', 'amis-teater' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Partecipi gratis ad alcuni dei nostri eventi.', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"metadata":{"name":"Vantaggio: convenzioni"},"className":"amis-vantaggio amis-v-convenzioni","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-vantaggio amis-v-convenzioni">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Tessera convenzioni', 'amis-teater' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Sconti in teatri, cinema e altre realtà culturali.', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/convenzioni/"><?php esc_html_e( 'Scopri le convenzioni', 'amis-teater' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"width":"45%"} -->
		<div class="wp-block-column" style="flex-basis:45%">
			<!-- wp:group {"metadata":{"name":"Come associarsi"},"className":"amis-come","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-come">
				<!-- wp:heading {"className":"amis-assoc-h2"} -->
				<h2 class="wp-block-heading amis-assoc-h2"><?php esc_html_e( 'Come associarsi', 'amis-teater' ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php echo wp_kses_post( __( 'Puoi iscriverti <strong>durante i nostri eventi</strong>, oppure scriverci: ti diciamo noi come fare.', 'amis-teater' ) ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"amis-mail"} -->
				<p class="amis-mail"><a href="mailto:info@amisdelteater.org">info@amisdelteater.org</a></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'La quota si paga in contanti, con bonifico o con carta. Riceverai la tessera di carta, valida fino al 31 agosto.', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"amis-statuto"} -->
				<p class="amis-statuto"><a href="#" aria-label="<?php esc_attr_e( 'Scarica lo statuto (PDF)', 'amis-teater' ); ?>">PDF</a><?php esc_html_e( 'Prima di associarti puoi leggere il nostro statuto.', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
