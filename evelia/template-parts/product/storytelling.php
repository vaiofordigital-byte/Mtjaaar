<?php
/**
 * Product storytelling below the buy box — same identity as the homepage.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

$product = wc_get_product( get_the_ID() );
if ( ! $product ) {
	return;
}

$excerpt = evelia_safe_product_excerpt( $product );
?>
<div class="evelia-product-journey">
	<?php if ( $excerpt ) : ?>
		<section class="evelia-section evelia-container" id="product-story">
			<p class="evelia-kicker"><?php esc_html_e( 'المنتج', 'evelia' ); ?></p>
			<h2><?php esc_html_e( 'تفاصيل التونر', 'evelia' ); ?></h2>
			<div class="evelia-prose"><?php echo wp_kses_post( wpautop( $excerpt ) ); ?></div>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/home/benefits' ); ?>
	<?php get_template_part( 'template-parts/home/formula' ); ?>
	<?php get_template_part( 'template-parts/home/formula-marquee' ); ?>
	<?php get_template_part( 'template-parts/home/how-to' ); ?>
	<?php get_template_part( 'template-parts/home/faq' ); ?>

	<section class="evelia-section evelia-container" id="product-shipping">
		<h2><?php esc_html_e( 'الشحن والاسترجاع', 'evelia' ); ?></h2>
		<p><?php esc_html_e( 'توصيل موثوق إلى عنوانك. تظهر خيارات وتكلفة الشحن تلقائياً حسب عنوان التسليم. الاسترجاع وفقاً لسياسة المتجر المعتمدة.', 'evelia' ); ?></p>
		<p>
			<a class="evelia-text-link" href="<?php echo esc_url( evelia_page_url( 'shipping' ) ); ?>"><?php esc_html_e( 'سياسة الشحن', 'evelia' ); ?></a>
			·
			<a class="evelia-text-link" href="<?php echo esc_url( evelia_page_url( 'returns' ) ); ?>"><?php esc_html_e( 'سياسة الاسترجاع', 'evelia' ); ?></a>
		</p>
	</section>

	<?php get_template_part( 'template-parts/home/reviews' ); ?>
	<?php get_template_part( 'template-parts/home/commerce-trust' ); ?>

	<section class="evelia-final-cta evelia-final-cta--compact">
		<div class="evelia-container">
			<h2><?php echo esc_html( evelia_get_option( 'cta_headline' ) ); ?></h2>
			<a class="evelia-btn evelia-btn--primary" href="#product-top"><?php esc_html_e( 'اشتري الآن', 'evelia' ); ?></a>
		</div>
	</section>
</div>
