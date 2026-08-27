<?php
/**
 * Shipping / payment / verification trust — customer language only.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

if ( ! evelia_section_enabled( 'commerce_trust' ) ) {
	return;
}

$labels = function_exists( 'evelia_active_payment_labels' ) ? evelia_active_payment_labels() : array();
$min    = evelia_free_shipping_minimum();
?>
<section class="evelia-commerce-trust" id="trust-commerce">
	<div class="evelia-container">
		<p class="evelia-kicker"><?php esc_html_e( 'الثقة', 'evelia' ); ?></p>
		<h2><?php esc_html_e( 'طلب واضح من البداية حتى بابك', 'evelia' ); ?></h2>
		<div class="evelia-commerce-trust__grid">
			<article>
				<h3><?php esc_html_e( 'دفع آمن وموثوق', 'evelia' ); ?></h3>
				<p><?php esc_html_e( 'اختاري وسيلة الدفع المتاحة لك بأمان عند إتمام الطلب.', 'evelia' ); ?></p>
				<?php if ( $labels ) : ?>
					<p class="evelia-commerce-trust__meta"><?php echo esc_html( implode( ' · ', $labels ) ); ?></p>
				<?php endif; ?>
			</article>
			<article>
				<h3><?php esc_html_e( 'توصيل موثوق إلى عنوانك', 'evelia' ); ?></h3>
				<p><?php esc_html_e( 'تظهر خيارات وتكلفة الشحن المناسبة تلقائياً حسب عنوان التسليم.', 'evelia' ); ?></p>
				<?php if ( $min > 0 && function_exists( 'wc_price' ) ) : ?>
					<p class="evelia-commerce-trust__meta">
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: %s amount */
								__( 'شحن مجاني للطلبات فوق %s داخل المملكة، حيث ينطبق.', 'evelia' ),
								wc_price( $min )
							)
						);
						?>
					</p>
				<?php endif; ?>
			</article>
			<article>
				<h3><?php esc_html_e( 'السعر النهائي واضح', 'evelia' ); ?></h3>
				<p><?php esc_html_e( 'السعر النهائي واضح قبل تأكيد الطلب.', 'evelia' ); ?></p>
			</article>
			<article>
				<h3><?php esc_html_e( 'توثيق سعودي رسمي', 'evelia' ); ?></h3>
				<p><?php esc_html_e( 'موثّق عبر المركز السعودي للأعمال.', 'evelia' ); ?></p>
			</article>
		</div>
	</div>
</section>
