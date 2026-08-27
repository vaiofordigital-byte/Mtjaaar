<?php
/**
 * Middle formula marquee — product identity, separate from the top trust ticker.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

if ( ! evelia_section_enabled( 'formula_marquee' ) ) {
	return;
}

$items = evelia_formula_marquee_items();
if ( empty( $items ) ) {
	return;
}

$sep    = evelia_get_option( 'formula_marquee_separator' );
$sep    = $sep ? $sep : '✿';
$speed  = max( 12, min( 80, absint( evelia_get_option( 'formula_marquee_speed', 36 ) ) ) );
$motion = '1' === (string) evelia_get_option( 'formula_marquee_motion', '1' );
$groups = array( $items, $items );
?>
<section
	class="evelia-formula-marquee<?php echo $motion ? '' : ' is-static'; ?>"
	aria-label="<?php esc_attr_e( 'هوية التركيبة', 'evelia' ); ?>"
	style="--evelia-formula-marquee-duration: <?php echo esc_attr( (string) $speed ); ?>s;"
>
	<div class="evelia-formula-marquee__viewport">
		<div class="evelia-formula-marquee__track">
			<?php foreach ( $groups as $g => $group ) : ?>
				<div class="evelia-formula-marquee__group" <?php echo 1 === $g ? 'aria-hidden="true"' : ''; ?>>
					<?php foreach ( $group as $i => $item ) : ?>
						<?php if ( $i ) : ?>
							<span class="evelia-formula-marquee__sep" aria-hidden="true"><?php echo esc_html( $sep ); ?></span>
						<?php endif; ?>
						<span class="evelia-formula-marquee__item"><?php echo esc_html( $item ); ?></span>
					<?php endforeach; ?>
					<span class="evelia-formula-marquee__sep" aria-hidden="true"><?php echo esc_html( $sep ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
