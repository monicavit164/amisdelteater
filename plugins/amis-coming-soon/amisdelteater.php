<?php
/**
 * Plugin Name:       Amis del Teàter — Coming soon
 * Plugin URI:        https://www.amisdelteater.org
 * Description:       Mostra a tutti i visitatori la pagina "Coming soon". Chi ha fatto l'accesso, o apre il link segreto di anteprima, vede il sito vero.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            Amis del Teàter
 * License:           GPL-2.0-or-later
 * Text Domain:       amis-teater
 *
 * @package Amis_Coming_Soon
 */

defined( 'ABSPATH' ) || exit;

const AMIS_CS_VERSION = '1.0.0';
const AMIS_CS_FILE    = __FILE__;

require_once __DIR__ . '/includes/core.php';
require_once __DIR__ . '/includes/admin.php';

register_activation_hook( __FILE__, 'amis_cs_activate' );
