<?php
/**
 * Pagina "Coming soon" mostrata ai visitatori.
 *
 * Pagina autonoma: non carica il tema né gli script degli altri plugin,
 * così resta identica al prototipo approvato e non invia dati a terzi.
 *
 * @package Amis_Coming_Soon
 */

defined( 'ABSPATH' ) || exit;

$amis_cs_assets = plugins_url( 'assets/', AMIS_CS_FILE );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Amis del Teàter — Coming soon</title>
<meta name="description" content="Il nuovo sito dell'associazione culturale Amis del Teàter apre presto.">
<?php if ( ! is_front_page() ) : ?>
<meta name="robots" content="noindex">
<?php endif; ?>
<link rel="preload" href="<?php echo esc_url( $amis_cs_assets . 'fonts/londrina-solid-latin-900-normal.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url( $amis_cs_assets . 'coming-soon.css?ver=' . AMIS_CS_VERSION ); ?>">
<?php
$amis_cs_icon = get_site_icon_url( 64 );
if ( $amis_cs_icon ) :
	?>
<link rel="icon" href="<?php echo esc_url( $amis_cs_icon ); ?>">
<?php endif; ?>
</head>
<body>
  <div class="sipario" aria-hidden="true"></div>
  <div class="mantovana" aria-hidden="true"></div>

  <main>
    <section class="scena">
      <h1 class="logo" aria-label="Amis del Teàter">
        <span aria-hidden="true">AMÍS</span>
        <span class="del-wrap" aria-hidden="true">
          <span class="luna" role="button" tabindex="0" aria-label="Fai dondolare la luna">
            <span class="filo"></span>
            <svg viewBox="20 20 60 60" preserveAspectRatio="none" aria-hidden="true"><path fill="#ffcc00" d="m 50.748,79.997 c -8.209,0 -15.932,-3.199 -21.744,-9.006 -5.807,-5.811 -9.006,-13.533 -9.006,-21.744 0,-6.754 2.174,-13.125 6.275,-18.43 1.963,-2.541 4.312,-4.756 6.99,-6.582 2.695,-1.842 5.666,-3.248 8.812,-4.176 0.58,-0.172 1.201,0.02 1.582,0.482 0.387,0.463 0.451,1.107 0.182,1.641 -1.934,3.771 -2.836,7.365 -2.836,11.318 0,14.059 11.438,25.5 25.5,25.5 3.949,0 7.547,-0.9 11.314,-2.836 0.533,-0.273 1.178,-0.207 1.641,0.178 0.463,0.387 0.65,1.008 0.486,1.582 -0.932,3.150 -2.338,6.117 -4.178,8.814 -1.828,2.676 -4.043,5.027 -6.58,6.994 -5.309,4.1 -11.684,6.27 -18.434,6.27 z"/></svg>
          </span>
          <span class="del">del</span>
        </span>
        <span aria-hidden="true">TEÀTER</span>
      </h1>
      <p class="sottotitolo">associazione culturale</p>

      <div class="annuncio">
        <h2>Coming soon</h2>
        <p>Stiamo montando la scena. Il sipario del nuovo sito si apre presto.</p>
        <ul class="contatti">
          <li>
            <a href="https://www.instagram.com/amisdelteater/" rel="noopener" target="_blank">
              <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.4" cy="6.6" r="1" class="pieno"/></svg>
              <span>@amisdelteater</span>
            </a>
          </li>
          <li>
            <a href="mailto:info@amisdelteater.org">
              <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7.5l8 5.5 8-5.5"/></svg>
              <span>info@amisdelteater.org</span>
            </a>
          </li>
        </ul>
      </div>
    </section>

    <footer>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Amis del Teàter · associazione culturale</footer>
  </main>
  <div class="ribalta" aria-hidden="true"></div>

<script src="<?php echo esc_url( $amis_cs_assets . 'coming-soon.js?ver=' . AMIS_CS_VERSION ); ?>"></script>
</body>
</html>
