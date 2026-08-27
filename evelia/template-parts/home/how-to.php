<?php
/**
 * How to use.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
if ( ! evelia_section_enabled( 'howto' ) ) {
	return;
}
?>
<section class="evelia-howto" id="howto">
	<div class="evelia-container evelia-howto__box">
		<p class="evelia-kicker"><?php esc_html_e( 'الاستخدام', 'evelia' ); ?></p>
		<h2><?php echo esc_html( evelia_get_option( 'how_to_headline' ) ); ?></h2>
		<div class="evelia-prose"><?php echo wp_kses_post( wpautop( evelia_get_option( 'how_to_text' ) ) ); ?></div>
	</div>
</section>
