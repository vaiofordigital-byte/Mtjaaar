<?php
/**
 * WooCommerce email presentation. Hooks preserved; no core email templates replaced wholesale.
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

/**
 * Brand colors for WooCommerce emails.
 *
 * @param string $css CSS.
 * @return string
 */
function evelia_email_styles( $css ) {
	$css .= '
		#wrapper { background-color: #faf8fc; }
		#template_header { background-color: #151215; }
		#template_header h1 { font-family: "IBM Plex Sans Arabic", Tahoma, sans-serif; }
		#template_container { border: 1px solid #e8e0e8; }
		#template_footer { color: #746b72; }
		a { color: #5e3f58; }
	';
	return $css;
}
add_filter( 'woocommerce_email_styles', 'evelia_email_styles' );

/**
 * Optional logo in emails when WooCommerce header image is empty.
 *
 * @param mixed $value Current.
 * @return mixed
 */
function evelia_email_header_image_fallback( $value ) {
	if ( ! empty( $value ) ) {
		return $value;
	}
	return evelia_logo_url();
}
add_filter( 'option_woocommerce_email_header_image', 'evelia_email_header_image_fallback' );

/**
 * Footer text hint — do not break email footer hook.
 *
 * @param string $text Footer.
 * @return string
 */
function evelia_email_footer_text( $text ) {
	$extra = sprintf(
		'%s · %s · %s',
		'EVELIA',
		evelia_get_option( 'email' ),
		evelia_get_option( 'whatsapp' )
	);
	if ( false !== strpos( (string) $text, 'EVELIA' ) ) {
		return $text;
	}
	return trim( $text . "\n" . $extra );
}
add_filter( 'woocommerce_email_footer_text', 'evelia_email_footer_text' );
