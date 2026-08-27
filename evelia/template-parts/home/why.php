<?php
/**
 * Why EVELIA.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
if ( ! evelia_section_enabled( 'why' ) ) {
	return;
}
?>
<section class="evelia-why" id="why">
	<div class="evelia-container evelia-why__intro">
		<p class="evelia-kicker"><?php esc_html_e( 'العلامة', 'evelia' ); ?></p>
		<h2><?php echo esc_html( evelia_get_option( 'why_headline' ) ); ?></h2>
		<p class="evelia-lead"><?php echo wp_kses_post( evelia_get_option( 'why_intro' ) ); ?></p>
	</div>
	<div class="evelia-why__grid evelia-container">
		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
			<article class="evelia-why__card">
				<h3><?php echo esc_html( evelia_get_option( 'why_' . $i . '_title' ) ); ?></h3>
				<p><?php echo wp_kses_post( evelia_get_option( 'why_' . $i . '_text' ) ); ?></p>
			</article>
		<?php endfor; ?>
	</div>
</section>
