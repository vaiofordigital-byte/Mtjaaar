<?php
/**
 * Top announcement — continuous CSS marquee. Never a slider or fade.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

if ( ! evelia_section_enabled( 'announcement' ) ) {
	return;
}
if ( function_exists( 'evelia_is_compact_checkout' ) && evelia_is_compact_checkout() ) {
	return;
}

$items = evelia_top_marquee_items();
if ( empty( $items ) ) {
	return;
}

$sep    = evelia_get_option( 'top_marquee_separator' );
$sep    = $sep ? $sep : '✦';
$speed  = max( 12, min( 60, absint( evelia_get_option( 'top_marquee_speed', 28 ) ) ) );
$motion = '1' === (string) evelia_get_option( 'top_marquee_motion', '1' );
$groups = array( $items, $items );
?>
<div
	class="evelia-announce<?php echo $motion ? '' : ' is-static'; ?>"
	role="region"
	aria-label="<?php esc_attr_e( 'إعلان المتجر', 'evelia' ); ?>"
	style="--evelia-marquee-duration: <?php echo esc_attr( (string) $speed ); ?>s;"
>
	<div class="evelia-announce__viewport">
		<div class="evelia-announce__track">
			<?php foreach ( $groups as $g => $group ) : ?>
				<div class="evelia-announce__group" <?php echo 1 === $g ? 'aria-hidden="true"' : ''; ?>>
					<?php foreach ( $group as $i => $item ) : ?>
						<?php if ( $i ) : ?>
							<span class="evelia-announce__sep" aria-hidden="true"><?php echo esc_html( $sep ); ?></span>
						<?php endif; ?>
						<span class="evelia-announce__item"><?php echo esc_html( $item ); ?></span>
					<?php endforeach; ?>
					<span class="evelia-announce__sep" aria-hidden="true"><?php echo esc_html( $sep ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
