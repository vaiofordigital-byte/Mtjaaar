<?php
/**
 * EVELIA theme bootstrap.
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

define( 'EVELIA_VERSION', '2.1.0' );
define( 'EVELIA_DIR', get_template_directory() );
define( 'EVELIA_URI', get_template_directory_uri() );
define( 'EVELIA_SBC_TOKEN', 'aHdyekV3ZTRtbW9TNHBsbEtkeDRpQT09' );
define( 'EVELIA_SBC_SCRIPT', 'https://eauthenticate.saudibusiness.gov.sa/EAuthSealApi/seal.js' );

$evelia_includes = array(
	'/inc/helpers.php',
	'/inc/storefront.php',
	'/inc/setup.php',
	'/inc/enqueue.php',
	'/inc/settings.php',
	'/inc/template-tags.php',
	'/inc/activation.php',
	'/inc/saudi-seal.php',
	'/inc/schema.php',
	'/inc/compat.php',
	'/inc/woocommerce.php',
	'/inc/buy-now.php',
	'/inc/emails.php',
);

foreach ( $evelia_includes as $evelia_file ) {
	$evelia_path = EVELIA_DIR . $evelia_file;
	if ( is_readable( $evelia_path ) ) {
		require_once $evelia_path;
	}
}
