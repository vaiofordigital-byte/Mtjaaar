<?php
/**
 * Conditional, cache-friendly asset loading. No animation libraries.
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue front-end assets.
 */
function evelia_enqueue_assets() {
	$ver = EVELIA_VERSION;

	wp_enqueue_style(
		'evelia-tokens',
		EVELIA_URI . '/assets/css/tokens.css',
		array(),
		$ver
	);

	wp_enqueue_style(
		'evelia-base',
		EVELIA_URI . '/assets/css/base.css',
		array( 'evelia-tokens' ),
		$ver
	);

	wp_enqueue_style(
		'evelia-header',
		EVELIA_URI . '/assets/css/header-footer.css',
		array( 'evelia-base' ),
		$ver
	);

	$needs_home = is_front_page() || is_home()
		|| is_page_template( 'page-templates/template-about.php' )
		|| is_page_template( 'page-templates/template-story.php' )
		|| is_page_template( 'page-templates/template-faq.php' );
	if ( function_exists( 'is_product' ) && is_product() ) {
		$needs_home = true;
	}
	if ( $needs_home ) {
		wp_enqueue_style(
			'evelia-home',
			EVELIA_URI . '/assets/css/home.css',
			array( 'evelia-header' ),
			$ver
		);
	}

	if ( function_exists( 'is_product' ) && ( is_product() || is_shop() || is_product_taxonomy() ) ) {
		wp_enqueue_style(
			'evelia-product',
			EVELIA_URI . '/assets/css/product.css',
			array( 'evelia-header' ),
			$ver
		);
	}

	$is_commerce = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
	if ( $is_commerce ) {
		wp_enqueue_style(
			'evelia-commerce',
			EVELIA_URI . '/assets/css/commerce.css',
			array( 'evelia-header' ),
			$ver
		);
	}

	if ( is_page() || is_404() || is_singular( 'post' ) ) {
		wp_enqueue_style(
			'evelia-pages',
			EVELIA_URI . '/assets/css/pages.css',
			array( 'evelia-header' ),
			$ver
		);
	}

	wp_enqueue_script(
		'evelia-theme',
		EVELIA_URI . '/assets/js/theme.js',
		array(),
		$ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$product = function_exists( 'evelia_get_primary_product' ) ? evelia_get_primary_product() : null;

	wp_localize_script(
		'evelia-theme',
		'eveliaTheme',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'homeUrl' => home_url( '/' ),
			'hasCart' => function_exists( 'WC' ) ? 1 : 0,
			'product' => $product ? (int) $product->get_id() : 0,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'evelia_enqueue_assets' );

/**
 * Admin assets for the settings screen.
 *
 * @param string $hook Current admin page.
 */
function evelia_admin_assets( $hook ) {
	if ( 'appearance_page_evelia-settings' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style(
		'evelia-admin',
		EVELIA_URI . '/assets/css/admin.css',
		array(),
		EVELIA_VERSION
	);
	wp_enqueue_script(
		'evelia-admin',
		EVELIA_URI . '/assets/js/admin.js',
		array( 'jquery' ),
		EVELIA_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'evelia_admin_assets' );

/**
 * Preload the logo for LCP-adjacent identity.
 */
function evelia_preload_logo() {
	printf(
		'<link rel="preload" as="image" href="%s" type="image/svg+xml">' . "\n",
		esc_url( evelia_logo_url() )
	);
}
add_action( 'wp_head', 'evelia_preload_logo', 1 );

/**
 * Resource hints: only the official Saudi seal origin.
 */
function evelia_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://eauthenticate.saudibusiness.gov.sa',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'evelia_resource_hints', 10, 2 );
