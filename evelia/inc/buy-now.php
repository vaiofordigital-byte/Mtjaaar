<?php
/**
 * Buy Now — native WooCommerce add-to-cart + redirect to checkout.
 * No JavaScript cart hacks. Respects stock, quantity, sessions, coupons, variations.
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

/**
 * Redirect to checkout when the Buy Now submit is used.
 *
 * @param string $url Default redirect.
 * @return string
 */
function evelia_buy_now_redirect( $url ) {
	if ( ! isset( $_REQUEST['evelia_buy_now'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return $url;
	}

	$flag = sanitize_text_field( wp_unslash( $_REQUEST['evelia_buy_now'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( '1' !== $flag ) {
		return $url;
	}

	if ( function_exists( 'wc_get_checkout_url' ) ) {
		return wc_get_checkout_url();
	}

	return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'evelia_buy_now_redirect', 20 );

/**
 * Disable AJAX add-to-cart when Buy Now is submitted so quantity/stock run through core.
 *
 * @param bool $enabled Whether AJAX add to cart is enabled.
 * @return bool
 */
function evelia_disable_ajax_on_buy_now( $enabled ) {
	if ( isset( $_REQUEST['evelia_buy_now'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return false;
	}
	return $enabled;
}
add_filter( 'option_woocommerce_enable_ajax_add_to_cart', 'evelia_disable_ajax_on_buy_now' );

/**
 * Render Buy Now submit button inside the add-to-cart form.
 */
function evelia_render_buy_now_button() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	if ( ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return;
	}
	echo '<button type="submit" name="evelia_buy_now" value="1" class="evelia-btn evelia-btn--primary evelia-buy-now">' . esc_html__( 'اشتري الآن', 'evelia' ) . '</button>';
}
add_action( 'woocommerce_after_add_to_cart_button', 'evelia_render_buy_now_button', 20 );
