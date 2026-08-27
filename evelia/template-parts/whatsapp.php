<?php
/**
 * Floating WhatsApp — link only, no popup, no auto-open.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

if ( ! evelia_section_enabled( 'whatsapp' ) ) {
	return;
}
if ( function_exists( 'evelia_is_compact_checkout' ) && evelia_is_compact_checkout() ) {
	return;
}

$url = evelia_whatsapp_url();
if ( ! $url ) {
	return;
}
?>
<a class="evelia-whatsapp" href="<?php echo esc_url( $url ); ?>" data-evelia-whatsapp target="_blank" rel="noopener noreferrer">
	<span class="screen-reader-text"><?php esc_html_e( 'واتساب EVELIA', 'evelia' ); ?></span>
	<svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M12.04 2C6.58 2 2.15 6.4 2.15 11.84c0 1.74.46 3.44 1.32 4.94L2 22l5.37-1.4a10 10 0 0 0 4.67 1.18h.01c5.46 0 9.89-4.4 9.89-9.84C21.94 6.4 17.5 2 12.04 2zm5.76 14.16c-.24.68-1.4 1.3-1.94 1.38-.5.08-1.12.11-1.81-.11-.42-.14-.95-.31-1.64-.6-2.89-1.25-4.77-4.16-4.92-4.35-.14-.2-1.18-1.57-1.18-3 0-1.42.74-2.12 1.01-2.4.24-.26.64-.38.86-.38h.62c.2 0 .46-.04.72.55.27.62.9 2.15.98 2.3.08.16.13.34.03.55-.1.2-.14.34-.28.52-.14.18-.3.4-.42.54-.14.14-.28.3-.12.58.16.28.7 1.15 1.5 1.86 1.04.92 1.9 1.2 2.2 1.34.28.14.46.12.62-.06.18-.2.74-.86.94-1.16.2-.3.4-.24.66-.14.28.1 1.76.83 2.06.98.3.14.5.22.58.34.08.14.08.78-.16 1.46z"/></svg>
</a>
