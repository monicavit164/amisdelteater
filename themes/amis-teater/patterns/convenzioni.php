<?php
/**
 * Title: Pagina Convenzioni (contenuto)
 * Slug: amis-teater/convenzioni
 * Description: Contenuto della pagina Convenzioni: testo introduttivo, loghi delle realtà convenzionate con il link al loro sito (ordine alfabetico, Anteo in fondo), invito ad associarsi.
 * Categories: featured
 * Post Types: page
 * Inserter: true
 *
 * Prototipo approvato: prototipi/convenzioni.html (04/12/2026).
 * Ogni logo è un blocco Immagine con link (nuova scheda): per aggiungerne uno si duplica un logo
 * e si cambiano immagine, testo alternativo, link e larghezza.
 * La larghezza di ogni logo è calcolata in modo che abbiano tutti più o meno la stessa "superficie"
 * (i loghi quadrati non risultano minuscoli né quelli molto larghi enormi).
 *
 * @package Amis_Teater
 */

// id del logo nella libreria Media, larghezza in px, nome, sito.
$amis_loghi = array(
	array( 109, 138, 'TAM Teatro Arcimboldi Milano', 'https://www.teatroarcimboldi.it' ),
	array( 121, 87, 'Teatro Binario 7', 'https://www.binario7.org' ),
	array( 156, 86, 'Campo Teatrale', 'https://www.campoteatrale.it' ),
	array( 158, 138, 'Teatro Carcano', 'https://www.teatrocarcano.com' ),
	array( 122, 132, 'Teatro della Cooperativa', 'https://www.teatrodellacooperativa.it' ),
	array( 146, 149, 'Teatro Corvetto', 'https://www.teatrocorvetto.it' ),
	array( 155, 107, 'Teatro del Borgo', 'https://www.teatrodelborgomilano.com' ),
	array( 133, 170, 'Ecoteatro', 'https://www.ecoteatro.org' ),
	array( 154, 96, 'Teatro Elfo Puccini', 'https://www.elfo.org' ),
	array( 123, 137, 'fACTORy32', 'https://www.factory32.it' ),
	array( 153, 76, 'Teatro Filodrammatici', 'https://www.teatrofilodrammatici.eu' ),
	array( 149, 170, 'Teatro Fontana', 'https://www.teatrofontana.it' ),
	array( 150, 170, 'Teatro Franco Parenti', 'https://www.teatrofrancoparenti.it' ),
	array( 125, 133, 'Teatro Gerolamo', 'https://www.teatrogerolamo.it' ),
	array( 152, 130, 'Teatro Guanella', 'https://www.teatroguanellamilano.com' ),
	array( 139, 166, 'Teatro Linguaggi Creativi', 'https://www.linguaggicreativi.it' ),
	array( 114, 84, 'Teatro Lirico Giorgio Gaber', 'https://www.teatroliricogiorgiogaber.it' ),
	array( 115, 122, 'Teatro Manzoni', 'https://www.teatromanzoni.it' ),
	array( 126, 170, 'Teatro Martinitt', 'https://www.teatromartinitt.it' ),
	array( 136, 155, 'Teatro della Memoria', 'https://www.teatrodellamemoria.it' ),
	array( 127, 139, 'Teatro Menotti', 'https://www.teatromenotti.org' ),
	array( 116, 170, 'MTM – Manifatture Teatrali Milanesi', 'https://www.mtmteatro.it' ),
	array( 117, 87, 'Teatro Nazionale', 'https://www.teatronazionale.it' ),
	array( 129, 156, 'Teatro Oscar', 'https://www.teatrooscar.it' ),
	array( 148, 157, 'Teatro degli Angeli', 'https://www.teatrooscar.it' ),
	array( 131, 107, 'Teatro Out Off', 'https://www.teatrooutoff.it' ),
	array( 128, 96, 'PACTA . dei Teatri', 'https://www.pacta.org' ),
	array( 151, 157, 'Piccolo Teatro di Milano', 'https://www.piccoloteatro.org' ),
	array( 140, 143, 'Teatro PIME', 'https://www.teatropime.it' ),
	array( 144, 149, 'I Pomeriggi Musicali – Teatro Dal Verme', 'https://www.ipomeriggi.it' ),
	array( 147, 170, 'Teatro della Quattordicesima', 'https://www.teatrodellaquattordicesima.it' ),
	array( 119, 140, 'Teatro Repower', 'https://www.teatrorepower.com' ),
	array( 120, 137, 'Teatro San Babila', 'https://www.teatrosanbabilamilano.it' ),
	array( 143, 165, 'Teatro alla Scala', 'https://www.teatroallascala.org' ),
	array( 141, 127, 'Spazio Teatro 89', 'https://www.spazioteatro89.org' ),
	array( 142, 162, 'Spazio Tertulliano', 'https://www.spaziotertulliano.it' ),
	array( 157, 125, 'Anteo Spazio Cinema', 'https://www.spaziocinema.info' )
);

$amis_logo_blocco = static function ( int $id, int $larghezza, string $nome, string $sito ): string {
	$size = 'medium';
	$src  = wp_get_attachment_image_src( $id, 'medium' );
	$meta = wp_get_attachment_metadata( $id );
	if ( empty( $meta['sizes']['medium'] ) ) {
		$size = 'full';
		$src  = wp_get_attachment_image_src( $id, 'full' );
	}
	$url   = $src ? $src[0] : '';
	$attrs = array(
		'id'              => $id,
		'width'           => $larghezza . 'px',
		'sizeSlug'        => $size,
		'linkDestination' => 'custom',
		'linkTarget'      => '_blank',
		'rel'             => 'noreferrer noopener',
		'className'       => 'amis-logo-conv',
	);
	return '<!-- wp:image ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->'
		. '<figure class="wp-block-image size-' . $size . ' is-resized amis-logo-conv"><a href="' . esc_url( $sito ) . '" target="_blank" rel="noreferrer noopener"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $nome ) . '" class="wp-image-' . $id . '" style="width:' . $larghezza . 'px"/></a></figure>'
		. '<!-- /wp:image -->';
};
?>
<!-- wp:group {"metadata":{"name":"Apertura"},"align":"full","className":"amis-sezione amis-conv-apertura","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull amis-sezione amis-conv-apertura">
	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"amis-occhiello"} -->
		<p class="amis-occhiello"><?php esc_html_e( 'Per i soci', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":1,"className":"amis-assoc-titolo"} -->
		<h1 class="wp-block-heading amis-assoc-titolo"><?php esc_html_e( 'Convenzioni', 'amis-teater' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"amis-sost-lead"} -->
		<p class="amis-sost-lead"><?php esc_html_e( 'La tessera degli Amis del Teàter dà diritto a sconti presso le realtà convenzionate: teatri, cinema e altre realtà culturali.', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"amis-sost-lead amis-conv-grigio"} -->
		<p class="amis-sost-lead amis-conv-grigio"><?php esc_html_e( 'Le modalità cambiano da realtà a realtà: al momento dell’iscrizione ogni socio riceve un documento con tutte le istruzioni per usufruire delle convenzioni.', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"amis-sost-lead amis-conv-grigio"} -->
		<p class="amis-sost-lead amis-conv-grigio"><?php esc_html_e( 'Consulta gli spettacoli in programma direttamente nel sito dei teatri: clicca sul logo.', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Loghi delle realtà convenzionate"},"align":"full","className":"amis-sezione amis-conv-sezione","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull amis-sezione amis-conv-sezione">
	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"amis-conv-conta"} -->
		<p class="amis-conv-conta"><?php echo esc_html( sprintf( /* translators: %d: numero di realtà */ __( '%d realtà convenzionate · stagione 2026-2027', 'amis-teater' ), count( $amis_loghi ) ) ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:group {"metadata":{"name":"Loghi"},"className":"amis-conv-loghi","layout":{"type":"default"}} -->
		<div class="wp-block-group amis-conv-loghi">
<?php
foreach ( $amis_loghi as $amis_l ) {
	echo "\t\t\t" . $amis_logo_blocco( $amis_l[0], $amis_l[1], $amis_l[2], $amis_l[3] ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}
?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Invito ad associarsi"},"align":"full","backgroundColor":"tertiary","className":"amis-conv-invito","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull amis-conv-invito has-tertiary-background-color has-background">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"amis-conv-invito-testo"} -->
		<p class="amis-conv-invito-testo"><?php esc_html_e( 'Non sei ancora socio?', 'amis-teater' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/associati/"><?php esc_html_e( 'Scopri come associarti', 'amis-teater' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
