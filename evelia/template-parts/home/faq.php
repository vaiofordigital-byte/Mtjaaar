<?php
/**
 * Homepage FAQ accordion. One CTA after the group, never after every answer.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
if ( ! evelia_section_enabled( 'faq' ) ) {
	return;
}
$faqs = evelia_get_option( 'faqs' );
if ( empty( $faqs ) ) {
	return;
}
$show_cta = is_front_page() || is_home();
?>
<section class="evelia-faq" id="faq">
	<div class="evelia-container">
		<p class="evelia-kicker"><?php esc_html_e( 'أسئلة', 'evelia' ); ?></p>
		<h2><?php echo esc_html( evelia_get_option( 'faq_headline' ) ); ?></h2>
		<div class="evelia-accordion">
			<?php foreach ( $faqs as $i => $faq ) : ?>
				<details class="evelia-accordion__item" <?php echo 0 === $i ? 'open' : ''; ?>>
					<summary><?php echo esc_html( $faq['q'] ); ?></summary>
					<div class="evelia-accordion__body"><?php echo wp_kses_post( wpautop( $faq['a'] ) ); ?></div>
				</details>
			<?php endforeach; ?>
		</div>
		<?php if ( $show_cta ) : ?>
			<div class="evelia-faq__cta">
				<p><?php esc_html_e( 'إذا اتضحت الصورة، يمكن إتمام الطلب بهدوء.', 'evelia' ); ?></p>
				<a class="evelia-btn evelia-btn--primary" href="#buy"><?php esc_html_e( 'اشتري الآن', 'evelia' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
