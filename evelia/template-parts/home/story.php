<?php
/**
 * Brand story — editorial.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
if ( ! evelia_section_enabled( 'story' ) ) {
	return;
}
$product = evelia_get_primary_product();
?>
<section class="evelia-story" id="story">
	<div class="evelia-story__media">
		<?php if ( $product && $product->get_image_id() ) : ?>
			<?php echo wp_get_attachment_image( $product->get_image_id(), 'evelia-hero', false, array( 'class' => 'evelia-media-img', 'loading' => 'lazy', 'alt' => $product->get_name() ) ); ?>
		<?php else : ?>
			<?php evelia_the_hero_image( $product ); ?>
		<?php endif; ?>
	</div>
	<div class="evelia-story__copy">
		<p class="evelia-kicker"><?php esc_html_e( 'القصة', 'evelia' ); ?></p>
		<h2><?php echo esc_html( evelia_get_option( 'story_headline' ) ); ?></h2>
		<div class="evelia-prose"><?php echo wp_kses_post( wpautop( evelia_get_option( 'story_text' ) ) ); ?></div>
		<p><a class="evelia-text-link" href="<?php echo esc_url( evelia_page_url( 'story' ) ); ?>"><?php esc_html_e( 'اقرأ القصة كاملة', 'evelia' ); ?></a></p>
	</div>
</section>
