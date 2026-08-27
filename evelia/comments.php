<?php
/**
 * Comments / reviews wrapper. WooCommerce reviews stay on the product template.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}

if ( ! comments_open() && ! get_comments_number() ) {
	return;
}
?>
<section class="evelia-comments" id="comments">
	<?php
	if ( function_exists( 'woocommerce_comments_template' ) && function_exists( 'is_product' ) && is_product() ) {
		return;
	}
	comment_form();
	?>
</section>
