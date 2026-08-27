<?php
/**
 * Empty cart.
 *
 * Override reason: calm empty state instead of default WooCommerce chrome.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

$product = evelia_get_primary_product();
?>
<div class="evelia-empty evelia-container">
	<?php do_action( 'woocommerce_cart_is_empty' ); ?>
	<h1 class="evelia-page-title"><?php esc_html_e( 'سلتك فارغة', 'evelia' ); ?></h1>
	<p><?php esc_html_e( 'لم تضيفي التونر بعد. يمكن العودة لإضافته متى شئت.', 'evelia' ); ?></p>
	<p class="evelia-actions">
		<?php if ( $product ) : ?>
			<a class="evelia-btn evelia-btn--primary" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php esc_html_e( 'اكتشفي التونر', 'evelia' ); ?></a>
		<?php else : ?>
			<a class="evelia-btn evelia-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'العودة للرئيسية', 'evelia' ); ?></a>
		<?php endif; ?>
	</p>
</div>
