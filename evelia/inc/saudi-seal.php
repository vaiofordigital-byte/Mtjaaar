<?php
/**
 * Saudi Business Center official verification seal.
 * Script is enqueued once. Token and URL must never change.
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue the official E-Authentication seal script once.
 */
function evelia_enqueue_sbc_seal() {
	if ( is_admin() ) {
		return;
	}

	wp_enqueue_script(
		'evelia-sbc-seal',
		EVELIA_SBC_SCRIPT,
		array(),
		null,
		array(
			'in_footer' => true,
			'strategy'  => 'async',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'evelia_enqueue_sbc_seal', 20 );

/**
 * Print the official seal element once in the footer.
 */
function evelia_render_sbc_seal() {
	if ( is_admin() ) {
		return;
	}
	echo '<div class="sbc-verify-seal" data-token="' . esc_attr( EVELIA_SBC_TOKEN ) . '" data-position="bottom-left"></div>' . "\n";
}
add_action( 'wp_footer', 'evelia_render_sbc_seal', 5 );

/**
 * Do not concatenate the official seal with other scripts.
 *
 * @param bool   $do_concat Whether to concat.
 * @param string $handle    Script handle.
 * @return bool
 */
function evelia_no_concat_sbc( $do_concat, $handle ) {
	if ( 'evelia-sbc-seal' === $handle ) {
		return false;
	}
	return $do_concat;
}
add_filter( 'js_do_concat', 'evelia_no_concat_sbc', 10, 2 );
