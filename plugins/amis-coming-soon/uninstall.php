<?php
/**
 * Pulizia quando il plugin viene eliminato dalla bacheca.
 *
 * @package Amis_Coming_Soon
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'amis_cs_enabled' );
delete_option( 'amis_cs_token' );
