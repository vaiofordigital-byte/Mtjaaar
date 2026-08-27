<?php
/**
 * Final CTA.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
if ( ! evelia_section_enabled( 'cta' ) ) {
	return;
}
$product = evelia_get_primary_product();
?>
<section class="evelia-final-cta" id="final-cta">
	<div class="evelia-container">
		<h2><?php echo esc_html( evelia_get_option( 'cta_headline' ) ); ?></h2>
		<p><?php echo wp_kses_post( evelia_get_option( 'cta_text' ) ); ?></p>
		<?php if ( $product ) : ?>
			<div class="evelia-final-cta__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
		<?php endif; ?>
		<div class="evelia-actions">
			<a class="evelia-btn evelia-btn--primary" href="#buy"><?php esc_html_e( 'اشتري الآن', 'evelia' ); ?></a>
		</div>
	</div>
</section>
