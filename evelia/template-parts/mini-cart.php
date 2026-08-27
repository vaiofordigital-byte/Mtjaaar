<?php
/**
 * Mini cart panel. NEVER auto-opens. Opens only on cart icon click.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'woocommerce_mini_cart' ) ) {
	return;
}
?>
<div id="evelia-mini-cart" class="evelia-mini-cart" hidden data-evelia-mini-cart>
	<div class="evelia-mini-cart__backdrop" data-evelia-mini-cart-close></div>
	<div class="evelia-mini-cart__panel" role="dialog" aria-modal="true" aria-labelledby="evelia-mini-cart-title">
		<div class="evelia-mini-cart__head">
			<h2 id="evelia-mini-cart-title"><?php esc_html_e( 'السلة', 'evelia' ); ?></h2>
			<button type="button" class="evelia-icon-btn" data-evelia-mini-cart-close>
				<span class="screen-reader-text"><?php esc_html_e( 'إغلاق السلة', 'evelia' ); ?></span>
				<span aria-hidden="true">×</span>
			</button>
		</div>
		<div class="evelia-mini-cart__body widget_shopping_cart_content">
			<?php woocommerce_mini_cart(); ?>
		</div>
		<?php echo evelia_shipping_progress_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>
