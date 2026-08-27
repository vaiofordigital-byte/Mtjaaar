<?php
/**
 * Benefits — official positioning only.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
if ( ! evelia_section_enabled( 'benefits' ) ) {
	return;
}
?>
<section class="evelia-benefits" id="benefits">
	<div class="evelia-container">
		<p class="evelia-kicker"><?php esc_html_e( 'العناية', 'evelia' ); ?></p>
		<h2><?php echo esc_html( evelia_get_option( 'benefits_headline' ) ); ?></h2>
		<ol class="evelia-benefits__list">
			<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
				<li>
					<span class="evelia-num"><?php echo esc_html( str_pad( (string) $i, 2, '0', STR_PAD_LEFT ) ); ?></span>
					<div>
						<h3><?php echo esc_html( evelia_get_option( 'benefit_' . $i . '_title' ) ); ?></h3>
						<p><?php echo wp_kses_post( evelia_get_option( 'benefit_' . $i . '_text' ) ); ?></p>
					</div>
				</li>
			<?php endfor; ?>
		</ol>
	</div>
</section>
