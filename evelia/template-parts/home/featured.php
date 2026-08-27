<?php
/**
 * Featured product purchase experience — not a product grid.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

if ( ! evelia_section_enabled( 'featured' ) ) {
	return;
}

$product = evelia_get_primary_product();
if ( ! $product ) {
	return;
}

$gallery = $product->get_gallery_image_ids();
$main_id = $product->get_image_id();
$images  = array();
if ( $main_id ) {
	$images[] = $main_id;
}
foreach ( $gallery as $gid ) {
	if ( (int) $gid !== (int) $main_id ) {
		$images[] = $gid;
	}
}
?>
<section class="evelia-featured" id="buy">
	<div class="evelia-featured__gallery" data-evelia-gallery>
		<div class="evelia-featured__stage">
			<?php
			if ( $images ) {
				echo wp_get_attachment_image(
					$images[0],
					'evelia-product',
					false,
					array(
						'class' => 'evelia-media-img is-active',
						'id'    => 'evelia-gallery-main',
						'alt'   => $product->get_name(),
					)
				);
			} else {
				evelia_the_hero_image( $product, 'evelia-product' );
			}
			?>
		</div>
		<?php if ( count( $images ) > 1 ) : ?>
			<ul class="evelia-thumbs">
				<?php foreach ( $images as $index => $image_id ) : ?>
					<li>
						<button type="button" class="evelia-thumb<?php echo 0 === $index ? ' is-active' : ''; ?>" data-evelia-thumb="<?php echo esc_url( wp_get_attachment_image_url( $image_id, 'evelia-product' ) ); ?>">
							<?php echo wp_get_attachment_image( $image_id, 'woocommerce_gallery_thumbnail', false, array( 'alt' => $product->get_name() ) ); ?>
						</button>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>

	<div class="evelia-featured__info">
		<p class="evelia-kicker"><?php echo esc_html( evelia_get_option( 'product_descriptor' ) ); ?></p>
		<h2 class="evelia-featured__title"><?php echo esc_html( $product->get_name() ); ?></h2>
		<?php if ( $product->get_short_description() ) : ?>
			<div class="evelia-prose evelia-featured__excerpt"><?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?></div>
		<?php endif; ?>
		<p class="evelia-meta-line">
			<?php echo esc_html( evelia_get_option( 'product_size_label' ) ); ?>
			·
			<?php echo esc_html( evelia_get_option( 'origin_label' ) ); ?>
		</p>
		<?php evelia_the_price( $product ); ?>
		<?php if ( $product->is_on_sale() ) : ?>
			<p class="evelia-sale-note"><?php esc_html_e( 'السعر الحالي يشمل التخفيض المعرّف في WooCommerce.', 'evelia' ); ?></p>
		<?php endif; ?>
		<?php echo wp_kses_post( wc_get_stock_html( $product ) ); ?>
		<?php evelia_add_to_cart_form( $product ); ?>
		<?php evelia_single_product_reassurance(); ?>
	</div>
</section>
