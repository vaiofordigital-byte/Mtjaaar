<?php
/**
 * Sticky mobile CTA: price + buy. Hidden on cart/checkout/account/policies.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

if ( ! evelia_section_enabled( 'sticky_cta' ) ) {
	return;
}
if ( evelia_is_commerce_chrome_hidden() || evelia_is_policy_context() ) {
	return;
}

$product = evelia_get_primary_product();
if ( ! $product ) {
	return;
}
if ( ! $product->is_in_stock() ) {
	return;
}
?>
<div class="evelia-sticky-cta" data-evelia-sticky-cta>
	<div class="evelia-sticky-cta__price">
		<?php echo wp_kses_post( $product->get_price_html() ); ?>
	</div>
	<a class="evelia-btn evelia-btn--primary" href="<?php echo esc_url( home_url( '/#buy' ) ); ?>">
		<?php esc_html_e( 'اشتري الآن', 'evelia' ); ?>
	</a>
</div>
