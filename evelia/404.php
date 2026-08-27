<?php
/**
 * 404.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
get_header();
$product = evelia_get_primary_product();
?>
<div class="evelia-page evelia-container evelia-empty">
	<p class="evelia-kicker">404</p>
	<h1 class="evelia-page-title"><?php esc_html_e( 'هذه الصفحة غير موجودة', 'evelia' ); ?></h1>
	<p><?php esc_html_e( 'يمكن العودة إلى الرئيسية أو إلى التونر مباشرة.', 'evelia' ); ?></p>
	<p class="evelia-actions">
		<a class="evelia-btn evelia-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'الرئيسية', 'evelia' ); ?></a>
		<?php if ( $product ) : ?>
			<a class="evelia-btn evelia-btn--ghost" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php esc_html_e( 'التونر', 'evelia' ); ?></a>
		<?php endif; ?>
	</p>
</div>
<?php
get_footer();
