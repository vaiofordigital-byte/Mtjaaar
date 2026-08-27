<?php
/**
 * Thank you / order received.
 *
 * Override reason: branded confirmation while keeping payment-method and order hooks.
 *
 * @package Evelia
 * @var WC_Order $order
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="evelia-thankyou">
	<?php if ( $order ) : ?>
		<?php do_action( 'woocommerce_before_thankyou', $order->get_id() ); ?>

		<?php if ( $order->has_status( 'failed' ) ) : ?>
			<h1 class="evelia-page-title"><?php esc_html_e( 'تعذّر إتمام الدفع', 'evelia' ); ?></h1>
			<p><?php esc_html_e( 'يمكن إعادة المحاولة أو اختيار وسيلة دفع أخرى. لم يُفقد الطلب.', 'evelia' ); ?></p>
			<p class="evelia-actions">
				<a class="evelia-btn evelia-btn--primary" href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>"><?php esc_html_e( 'إعادة محاولة الدفع', 'evelia' ); ?></a>
			</p>
		<?php else : ?>
			<p class="evelia-kicker">EVELIA</p>
			<h1 class="evelia-page-title"><?php esc_html_e( 'شكرًا لاختيارك EVELIA', 'evelia' ); ?></h1>
			<p><?php esc_html_e( 'تم استلام طلبك. يصلك تأكيد على البريد، ويمكن متابعة الحالة من حسابك.', 'evelia' ); ?></p>
			<ul class="evelia-thankyou__meta">
				<li><strong><?php esc_html_e( 'رقم الطلب', 'evelia' ); ?>:</strong> <?php echo esc_html( $order->get_order_number() ); ?></li>
				<li><strong><?php esc_html_e( 'التاريخ', 'evelia' ); ?>:</strong> <?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></li>
				<li><strong><?php esc_html_e( 'الإجمالي', 'evelia' ); ?>:</strong> <?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></li>
				<?php if ( $order->get_payment_method_title() ) : ?>
					<li><strong><?php esc_html_e( 'الدفع', 'evelia' ); ?>:</strong> <?php echo wp_kses_post( $order->get_payment_method_title() ); ?></li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>

		<?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
		<?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>

		<div class="evelia-thankyou__support">
			<p><?php esc_html_e( 'للدعم:', 'evelia' ); ?>
				<a href="mailto:<?php echo esc_attr( evelia_get_option( 'email' ) ); ?>"><?php echo esc_html( evelia_get_option( 'email' ) ); ?></a>
				·
				<a href="<?php echo esc_url( evelia_whatsapp_url() ); ?>"><?php echo esc_html( evelia_get_option( 'whatsapp' ) ); ?></a>
			</p>
			<?php evelia_social_list(); ?>
		</div>
	<?php else : ?>
		<h1 class="evelia-page-title"><?php esc_html_e( 'شكرًا لاختيارك EVELIA', 'evelia' ); ?></h1>
		<p><?php esc_html_e( 'تم استلام طلبك.', 'evelia' ); ?></p>
	<?php endif; ?>
</div>
