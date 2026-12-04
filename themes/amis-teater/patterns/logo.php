<?php
/**
 * Title: Logo Amis del Teàter (scuro)
 * Slug: amis-teater/logo
 * Description: Logo ufficiale con la tendina, versione scura per fondi chiari. Collegato alla home.
 * Categories: header
 * Inserter: true
 *
 * @package Amis_Teater
 */

?>
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"amis-logo"} -->
<figure class="wp-block-image size-full amis-logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/logo/amis-logo-oriz-scuro-piccolo.webp' ) ); ?>" alt="<?php esc_attr_e( 'Associazione culturale Amis del Teàter', 'amis-teater' ); ?>" width="480" height="156"/></a></figure>
<!-- /wp:image -->
