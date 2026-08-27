<?php
/**
 * WooCommerce single product wrapper.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>
<div id="product-top">
<?php
do_action( 'woocommerce_before_main_content' );

while ( have_posts() ) {
	the_post();
	wc_get_template_part( 'content', 'single-product' );
}

do_action( 'woocommerce_after_main_content' );
?>
</div>
<?php
get_footer( 'shop' );
