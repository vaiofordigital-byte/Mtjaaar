<?php
/**
 * Real WooCommerce reviews only. No fake stars or counts.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
if ( ! evelia_section_enabled( 'reviews' ) ) {
	return;
}

$product = evelia_get_primary_product();
$count   = 0;
$rating  = 0;
if ( $product ) {
	$count  = (int) $product->get_review_count();
	$rating = (float) $product->get_average_rating();
}
?>
<section class="evelia-reviews" id="reviews">
	<div class="evelia-container">
		<p class="evelia-kicker"><?php esc_html_e( 'التجارب', 'evelia' ); ?></p>
		<h2><?php esc_html_e( 'تقييمات العميلات', 'evelia' ); ?></h2>
		<?php if ( $count > 0 ) : ?>
			<p class="evelia-reviews__summary">
				<?php
				echo esc_html(
					sprintf(
						/* translators: 1: rating 2: count */
						__( 'متوسط %1$s من 5 · %2$s تقييم حقيقي من WooCommerce', 'evelia' ),
						$rating,
						$count
					)
				);
				?>
			</p>
			<?php
			$comments = get_comments(
				array(
					'post_id' => $product->get_id(),
					'status'  => 'approve',
					'number'  => 6,
					'type'    => 'review',
				)
			);
			if ( $comments ) {
				echo '<ul class="evelia-reviews__list">';
				foreach ( $comments as $comment ) {
					echo '<li class="evelia-review">';
					echo '<p class="evelia-review__author">' . esc_html( $comment->comment_author ) . '</p>';
					$stars = intval( get_comment_meta( $comment->comment_ID, 'rating', true ) );
					if ( $stars ) {
						echo '<p class="evelia-review__stars">' . esc_html( str_repeat( '★', $stars ) ) . '</p>';
					}
					echo '<div class="evelia-prose">' . wp_kses_post( wpautop( $comment->comment_content ) ) . '</div>';
					echo '</li>';
				}
				echo '</ul>';
			}
			?>
		<?php else : ?>
			<div class="evelia-reviews__empty">
				<p><?php esc_html_e( 'كوني من أوائل من يشاركن تجربتهن مع EVELIA', 'evelia' ); ?></p>
				<?php if ( $product ) : ?>
					<p><a class="evelia-text-link" href="<?php echo esc_url( get_permalink( $product->get_id() ) . '#reviews' ); ?>"><?php esc_html_e( 'اكتبي تقييماً بعد الشراء', 'evelia' ); ?></a></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
