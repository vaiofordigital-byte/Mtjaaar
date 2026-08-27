<?php
/**
 * Sticky mobile CTA: price + buy. Home and product only.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'evelia_show_sticky_cta' ) || ! evelia_show_sticky_cta() ) {
	return;
}

$product = evelia_get_primary_product();
if ( ! $product ) {
	return;
}
if ( ! $product->is_in_stock() ) {
	return;
}

$href = home_url( '/#buy' );
if ( function_exists( 'is_product' ) && is_product() ) {
	$href = '#product-top';
}
?>
<div class="evelia-sticky-cta" data-evelia-sticky-cta>
	<div class="evelia-sticky-cta__price">
		<?php echo wp_kses_post( $product->get_price_html() ); ?>
	</div>
	<a class="evelia-btn evelia-btn--primary" href="<?php echo esc_url( $href ); ?>">
		<?php esc_html_e( 'اشتري الآن', 'evelia' ); ?>
	</a>
</div>
