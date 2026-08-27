<?php
/**
 * Announcement bar — static, editable, never a frantic marquee.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

if ( ! evelia_section_enabled( 'announcement' ) ) {
	return;
}

$text = evelia_get_option( 'announcement_text' );
if ( ! $text ) {
	return;
}

$min = evelia_free_shipping_minimum();
if ( $min > 0 && function_exists( 'wc_price' ) && false !== strpos( $text, '{free_shipping}' ) ) {
	$text = str_replace( '{free_shipping}', wp_strip_all_tags( wc_price( $min ) ), $text );
}
?>
<div class="evelia-announce" role="region" aria-label="<?php esc_attr_e( 'إعلان', 'evelia' ); ?>">
	<p><?php echo esc_html( $text ); ?></p>
</div>
