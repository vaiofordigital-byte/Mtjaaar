<?php
/**
 * Hero — luminous beauty campaign. Product photography is the hero.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

if ( ! evelia_section_enabled( 'hero' ) ) {
	return;
}

$product = evelia_get_primary_product();
?>
<section class="evelia-hero" id="hero">
	<div class="evelia-hero__media">
		<div class="evelia-hero__glow" aria-hidden="true"></div>
		<?php evelia_the_hero_image( $product ); ?>
	</div>
	<div class="evelia-hero__copy">
		<p class="evelia-kicker evelia-kicker--latin"><?php echo esc_html( evelia_get_option( 'hero_kicker' ) ); ?></p>
		<h1 class="evelia-hero__title"><?php echo esc_html( evelia_get_option( 'hero_headline' ) ); ?></h1>
		<p class="evelia-hero__sub"><?php echo esc_html( evelia_get_option( 'hero_subheadline' ) ); ?></p>
		<?php if ( $product ) : ?>
			<div class="evelia-hero__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
		<?php endif; ?>
		<div class="evelia-actions">
			<a class="evelia-btn evelia-btn--primary" href="#buy"><?php echo esc_html( evelia_get_option( 'hero_primary_cta' ) ); ?></a>
			<a class="evelia-btn evelia-btn--ghost" href="#formula"><?php echo esc_html( evelia_get_option( 'hero_secondary_cta' ) ); ?></a>
		</div>
	</div>
</section>
