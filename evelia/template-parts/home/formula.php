<?php
/**
 * Formula — Niacinamide 5% confirmed; extra only if provided.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
if ( ! evelia_section_enabled( 'formula' ) ) {
	return;
}
$extra = evelia_get_option( 'formula_extra' );
if ( $extra && evelia_copy_has_banned_claim( $extra ) ) {
	$extra = '';
}
?>
<section class="evelia-formula" id="formula">
	<div class="evelia-container">
		<p class="evelia-kicker"><?php esc_html_e( 'التركيبة', 'evelia' ); ?></p>
		<h2><?php esc_html_e( 'ما نؤكده في التركيبة', 'evelia' ); ?></h2>
		<div class="evelia-formula__card">
			<p class="evelia-formula__star"><?php echo esc_html( evelia_get_option( 'formula_niacinamide' ) ); ?></p>
			<p><?php echo esc_html( evelia_get_option( 'product_size_label' ) ); ?> · <?php echo esc_html( evelia_get_option( 'origin_label' ) ); ?></p>
			<?php if ( $extra ) : ?>
				<div class="evelia-prose"><?php echo wp_kses_post( wpautop( $extra ) ); ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
