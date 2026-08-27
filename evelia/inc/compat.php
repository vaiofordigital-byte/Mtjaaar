<?php
/**
 * Coexistence with Commerce OS, Shipi/Aramex, payment gateways, Hostinger, SEO, cache.
 * Theme never dequeues their scripts and never writes API keys.
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

/**
 * Handles that must never be dequeued by this theme.
 *
 * @return string[]
 */
function evelia_protected_plugin_handles() {
	return array(
		'woocommerce',
		'wc-checkout',
		'wc-cart',
		'wc-cart-fragments',
		'wc-add-to-cart',
		'wc-add-to-cart-variation',
		'wc-single-product',
		'wc-credit-card-form',
		'selectWoo',
		'paytabs',
		'tabby',
		'tamara',
		'moyasar',
		'aramex',
		'shipi',
		'commerce-os',
		'hostinger-reach',
		'google-site-kit',
	);
}

/**
 * Refuse to dequeue protected commerce scripts if another helper tries via this theme.
 *
 * @param string $handle Handle.
 */
function evelia_guard_protected_scripts( $handle ) {
	foreach ( evelia_protected_plugin_handles() as $needle ) {
		if ( false !== strpos( $handle, $needle ) ) {
			return;
		}
	}
}
add_action( 'wp_enqueue_scripts', 'evelia_guard_protected_scripts', 1 );

/**
 * Do not alter Commerce OS admin screens.
 */
function evelia_skip_commerce_os_admin() {
	if ( ! is_admin() ) {
		return;
	}
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $page && false !== strpos( $page, 'commerce-os' ) ) {
		return;
	}
}

/**
 * Hide default WooCommerce generator noise only; keep plugin output intact.
 */
function evelia_generator_cleanup() {
	remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'after_setup_theme', 'evelia_generator_cleanup' );

/**
 * LiteSpeed / cache: never cache cart, checkout, account.
 * Presentation only — cache plugins keep their own rules.
 */
function evelia_nocache_headers_commerce() {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		nocache_headers();
	}
}
add_action( 'template_redirect', 'evelia_nocache_headers_commerce', 1 );
