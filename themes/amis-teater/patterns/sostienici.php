<?php
/**
 * Title: Pagina Sostienici – Teatro sospeso (contenuto)
 * Slug: amis-teater/sostienici
 * Description: Contenuto della pagina Teatro sospeso: apertura con i tre modi per sostenerci, donazione (bonifico e PayPal), Adotta un teatro (Teatro dei Chiostri), gadget.
 * Categories: featured
 * Post Types: page
 * Inserter: true
 *
 * Prototipo approvato: prototipi/sostienici-v3.html (04/12/2026).
 * Da completare dall'editor: intestatario e IBAN, link e QR di PayPal.
 *
 * @package Amis_Teater
 */

/**
 * Blocco Immagine per una foto della libreria Media (se sul sito non c'è, resta vuoto e si sceglie dall'editor).
 */
$amis_foto = static function ( int $id, string $size, string $alt, string $class = '' ): string {
	$src   = wp_get_attachment_image_src( $id, $size );
	$url   = $src ? $src[0] : '';
	$attrs = array(
		'id'              => $id,
		'sizeSlug'        => $size,
		'linkDestination' => 'none',
	);
	if ( $class ) {
		$attrs['className'] = $class;
	}
	$classi = trim( 'wp-block-image size-' . $size . ' ' . $class );
	return '<!-- wp:image ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->'
		. '<figure class="' . esc_attr( $classi ) . '"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/></figure>'
		. '<!-- /wp:image -->';
};

$amis_qr = get_theme_file_uri( 'assets/qr-segnaposto.svg' );
?>
<!-- wp:group {"metadata":{"name":"Apertura"},"align":"full","className":"amis-sezione amis-sost-apertura","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull amis-sezione amis-sost-apertura">
	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"amis-occhiello"} -->
		<p class="amis-occhiello"><?php esc_html_e( 'Sostienici', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":1,"className":"amis-assoc-titolo"} -->
		<h1 class="wp-block-heading amis-assoc-titolo"><?php esc_html_e( 'Teatro sospeso', 'amis-teater' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"amis-sost-lead"} -->
		<p class="amis-sost-lead"><?php esc_html_e( 'Gli Amis del Teàter sono volontari, che mettono a disposizione del gruppo il loro tempo (tanto!). Noi ci mettiamo tutta la passione che possiamo, ma ogni spettacolo, evento e iniziativa ha un costo, e per continuare a fare quello che facciamo abbiamo bisogno anche di voi.', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"amis-sost-lead"} -->
		<p class="amis-sost-lead"><?php echo wp_kses_post( __( 'Il modo migliore per sostenerci è <a href="/associati/">associarvi</a> e diventare parte del nostro progetto. In alternativa, o in aggiunta, ci sono tanti altri modi per dare una mano.', 'amis-teater' ) ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"amis-sost-lead amis-sost-sospeso"} -->
		<p class="amis-sost-lead amis-sost-sospeso"><?php esc_html_e( 'Come il caffè sospeso, che si lascia pagato per qualcun altro, il teatro sospeso è un gesto per chi verrà dopo: un aiuto che oggi ci permette di realizzare spettacoli, eventi e progetti per tutti.', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:group {"metadata":{"name":"Modi per sostenerci"},"className":"amis-vie","layout":{"type":"default"}} -->
		<div class="wp-block-group amis-vie">
			<!-- wp:group {"metadata":{"name":"Via: donazione"},"className":"amis-via amis-via-dona","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-via amis-via-dona">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><a href="#dona"><?php esc_html_e( 'Fai una donazione', 'amis-teater' ); ?></a></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Con bonifico o PayPal, per sostenere le nostre attività.', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"metadata":{"name":"Via: Adotta un teatro"},"className":"amis-via amis-via-adotta","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-via amis-via-adotta">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><a href="#adotta"><?php esc_html_e( 'Adotta un teatro', 'amis-teater' ); ?></a></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Aiutaci a rinnovare il Teatro dei Chiostri.', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"metadata":{"name":"Via: gadget"},"className":"amis-via amis-via-gadget","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-via amis-via-gadget">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><a href="#gadget"><?php esc_html_e( 'I nostri gadget', 'amis-teater' ); ?></a></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Segnalibri e quaderni da prenotare e ritirare in sede.', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Fai una donazione"},"align":"full","backgroundColor":"tertiary","className":"amis-sezione amis-sost-dona","layout":{"type":"constrained"}} -->
<div id="dona" class="wp-block-group alignfull amis-sezione amis-sost-dona has-tertiary-background-color has-background">
	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading {"className":"amis-assoc-h2"} -->
		<h2 class="wp-block-heading amis-assoc-h2"><?php esc_html_e( 'Fai una donazione', 'amis-teater' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"amis-sost-testo"} -->
		<p class="amis-sost-testo"><?php esc_html_e( 'Ogni contributo, piccolo o grande, sostiene le nostre attività. Se vuoi destinarlo ad Adotta un teatro, scrivilo nella causale.', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:columns {"className":"amis-dona"} -->
		<div class="wp-block-columns amis-dona">
			<!-- wp:column {"width":"62%","className":"amis-dona-bonifico"} -->
			<div class="wp-block-column amis-dona-bonifico" style="flex-basis:62%">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Con bonifico', 'amis-teater' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"amis-etichetta"} -->
				<p class="amis-etichetta"><?php esc_html_e( 'Intestato a', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"amis-valore"} -->
				<p class="amis-valore">Associazione Culturale Amis del Teater</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"amis-etichetta"} -->
				<p class="amis-etichetta">IBAN</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"amis-valore amis-copiabile"} -->
				<p class="amis-valore amis-copiabile"><?php esc_html_e( 'IBAN da inserire', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"amis-etichetta"} -->
				<p class="amis-etichetta"><?php esc_html_e( 'Causale', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"amis-valore amis-copiabile"} -->
				<p class="amis-valore amis-copiabile"><?php esc_html_e( 'Donazione', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"amis-dona-nota"} -->
				<p class="amis-dona-nota"><?php esc_html_e( 'oppure «Adotta un teatro»', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->
			<!-- wp:column {"width":"38%","className":"amis-dona-paypal"} -->
			<div class="wp-block-column amis-dona-paypal" style="flex-basis:38%">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php esc_html_e( 'Con PayPal', 'amis-teater' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:image {"width":"150px","sizeSlug":"full","linkDestination":"none","className":"amis-qr"} -->
				<figure class="wp-block-image size-full is-resized amis-qr"><img src="<?php echo esc_url( $amis_qr ); ?>" alt="<?php esc_attr_e( 'Codice QR per donare con PayPal', 'amis-teater' ); ?>" style="width:150px"/></figure>
				<!-- /wp:image -->
				<!-- wp:paragraph {"className":"amis-dona-nota"} -->
				<p class="amis-dona-nota"><?php esc_html_e( 'Inquadra il codice con il telefono', 'amis-teater' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"amis-dona-link"} -->
				<p class="amis-dona-link"><?php echo wp_kses_post( __( 'oppure <a href="#">dona con PayPal ↗</a>', 'amis-teater' ) ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Adotta un teatro"},"align":"full","className":"amis-sezione amis-sost-adotta","layout":{"type":"constrained"}} -->
<div id="adotta" class="wp-block-group alignfull amis-sezione amis-sost-adotta">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"amis-assoc-griglia"} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center amis-assoc-griglia">
		<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
			<?php echo $amis_foto( 103, 'large', __( 'Il palco del Teatro dei Chiostri durante uno spettacolo', 'amis-teater' ), 'is-style-passepartout' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
			<!-- wp:heading {"className":"amis-assoc-h2 amis-sost-h2-stretto"} -->
			<h2 class="wp-block-heading amis-assoc-h2 amis-sost-h2-stretto"><?php esc_html_e( 'Adotta un teatro', 'amis-teater' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"amis-sost-sotto"} -->
			<p class="amis-sost-sotto"><?php esc_html_e( 'Il Teatro dei Chiostri', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"amis-sost-testo"} -->
			<p class="amis-sost-testo"><?php esc_html_e( 'Il Teatro dei Chiostri, nel Chiostro di San Simpliciano (Municipio 1), è da sempre per noi un punto di riferimento: ci ha ospitati per i primi saggi e ancora oggi fa da cornice a molti dei nostri spettacoli. Negli anni ha attraversato un periodo di abbandono che lo ha reso inadatto alla sua funzione. Dal 2024 l’associazione promuove una serie di iniziative per riportarlo in vita: eventi e spettacoli che ci hanno permesso di raccogliere fondi per la sua ristrutturazione.', 'amis-teater' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"amis-sost-testo"} -->
			<p class="amis-sost-testo"><?php echo wp_kses_post( __( 'Tanto è stato fatto, ma tanto resta ancora da fare: dall’impianto luci a quello audio, dallo sfondo alle quinte. Se vuoi aiutarci a restituire alla città questo piccolo gioiello nascosto, scrivi «Adotta un teatro» nella causale della tua <a href="#dona">donazione</a>.', 'amis-teater' ) ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"I nostri gadget"},"align":"full","backgroundColor":"tertiary","className":"amis-sezione amis-sost-gadget","layout":{"type":"constrained"}} -->
<div id="gadget" class="wp-block-group alignfull amis-sezione amis-sost-gadget has-tertiary-background-color has-background">
	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading {"className":"amis-assoc-h2 amis-sost-h2-stretto"} -->
		<h2 class="wp-block-heading amis-assoc-h2 amis-sost-h2-stretto"><?php esc_html_e( 'I nostri gadget', 'amis-teater' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"amis-sost-testo"} -->
		<p class="amis-sost-testo"><?php esc_html_e( 'Un piccolo regalo, per te o per qualcuno, che aiuta anche noi.', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:group {"metadata":{"name":"Schede dei gadget"},"className":"amis-gadget","layout":{"type":"default"}} -->
		<div class="wp-block-group amis-gadget">
			<!-- wp:group {"metadata":{"name":"Gadget"},"className":"amis-gadget-scheda","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-gadget-scheda">
				<?php echo $amis_foto( 107, 'full', __( 'Due segnalibri degli Amis del Teàter, giallo e arancione, con citazioni teatrali', 'amis-teater' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<!-- wp:group {"className":"amis-gadget-info","layout":{"type":"default"}} -->
				<div class="wp-block-group amis-gadget-info">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading"><?php esc_html_e( 'Segnalibro', 'amis-teater' ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"className":"amis-prezzo"} -->
					<p class="amis-prezzo">2 €</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"metadata":{"name":"Gadget"},"className":"amis-gadget-scheda","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-gadget-scheda">
				<?php echo $amis_foto( 106, 'medium_large', __( 'Quaderno rosso con la luna appesa al filo e il logo', 'amis-teater' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<!-- wp:group {"className":"amis-gadget-info","layout":{"type":"default"}} -->
				<div class="wp-block-group amis-gadget-info">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading"><?php esc_html_e( 'Quaderno luna', 'amis-teater' ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"className":"amis-prezzo"} -->
					<p class="amis-prezzo">12 €</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"metadata":{"name":"Gadget"},"className":"amis-gadget-scheda","layout":{"type":"default"}} -->
			<div class="wp-block-group amis-gadget-scheda">
				<?php echo $amis_foto( 105, 'medium_large', __( 'Quaderno nero con citazioni teatrali e il logo', 'amis-teater' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<!-- wp:group {"className":"amis-gadget-info","layout":{"type":"default"}} -->
				<div class="wp-block-group amis-gadget-info">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading"><?php esc_html_e( 'Quaderno citazioni', 'amis-teater' ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"className":"amis-prezzo"} -->
					<p class="amis-prezzo">12 €</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<!-- wp:paragraph {"className":"amis-prenota"} -->
		<p class="amis-prenota"><?php esc_html_e( 'Disponibili fino a esaurimento. Prenotali scrivendoci e ritirali in sede, in via Grigna 5:', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"amis-mail"} -->
		<p class="amis-mail"><a href="mailto:info@amisdelteater.org">info@amisdelteater.org</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
