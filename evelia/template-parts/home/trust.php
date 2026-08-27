<?php
/**
 * Trust strip — confirmed facts only.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

if ( ! evelia_section_enabled( 'trust' ) ) {
	return;
}

$items = array();
for ( $i = 1; $i <= 5; $i++ ) {
	$title = evelia_get_option( 'trust_' . $i . '_title' );
	if ( $title ) {
		$items[] = array(
			'title' => $title,
			'text'  => evelia_get_option( 'trust_' . $i . '_text' ),
		);
	}
}
if ( empty( $items ) ) {
	return;
}
?>
<section class="evelia-trust" aria-label="<?php esc_attr_e( 'عناصر الثقة', 'evelia' ); ?>">
	<ul class="evelia-trust__list">
		<?php foreach ( $items as $item ) : ?>
			<li>
				<strong><?php echo esc_html( $item['title'] ); ?></strong>
				<?php if ( $item['text'] ) : ?>
					<span><?php echo esc_html( $item['text'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
