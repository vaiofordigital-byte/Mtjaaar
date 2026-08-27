<?php
/**
 * Content single product.
 *
 * Override reason: editorial one-product layout. Core hooks for gallery, price,
 * rating, stock, add-to-cart, reviews, and payment plugins are preserved.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

global $product;

do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'evelia-single-product', $product ); ?>>
	<div id="product-top"></div>
	<?php if ( function_exists( 'woocommerce_breadcrumb' ) ) : ?>
		<div class="evelia-container"><?php woocommerce_breadcrumb(); ?></div>
	<?php endif; ?>

	<div class="evelia-single-product__grid">
		<div class="evelia-single-product__gallery">
			<?php do_action( 'woocommerce_before_single_product_summary' ); ?>
		</div>
		<div class="summary entry-summary evelia-single-product__summary">
			<?php do_action( 'woocommerce_single_product_summary' ); ?>
		</div>
	</div>

	<?php do_action( 'woocommerce_after_single_product_summary' ); ?>
</div>
<?php do_action( 'woocommerce_after_single_product' ); ?>
