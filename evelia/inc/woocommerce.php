<?php
/**
 * WooCommerce integration via hooks. Minimal template overrides live in /woocommerce.
 *
 * Reason for each override is documented in FILE-MAP.md:
 * - archive-product.php: one-product store should not look like an empty catalog.
 * - content-single-product.php: editorial product journey while keeping WC hooks.
 * - cart/cart-empty.php: calm empty state.
 * - checkout/thankyou.php: brand thank-you without removing WC payment hooks.
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

/**
 * Declare HPOS / compatibility features.
 */
function evelia_declare_wc_compat() {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', EVELIA_DIR . '/style.css', true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', EVELIA_DIR . '/style.css', true );
	}
}
add_action( 'before_woocommerce_init', 'evelia_declare_wc_compat' );

/**
 * Product page layout: keep core add-to-cart, gallery, price, rating, stock.
 */
function evelia_wc_hooks() {
	if ( ! function_exists( 'WC' ) ) {
		return;
	}

	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );

	add_action( 'woocommerce_after_single_product_summary', 'evelia_single_product_storytelling', 12 );
	add_action( 'woocommerce_single_product_summary', 'evelia_single_product_descriptor', 6 );
	add_action( 'woocommerce_single_product_summary', 'evelia_single_product_reassurance', 35 );
	add_action( 'woocommerce_before_shop_loop', 'evelia_shop_loop_intro', 5 );

	add_filter( 'woocommerce_output_related_products_args', 'evelia_related_products_args' );
	add_filter( 'woocommerce_product_tabs', 'evelia_filter_product_tabs', 40 );
	add_filter( 'woocommerce_add_to_cart_fragments', 'evelia_cart_fragments' );
	add_filter( 'woocommerce_get_availability_text', 'evelia_availability_text', 10, 2 );
	add_filter( 'woocommerce_sale_flash', 'evelia_sale_flash', 10, 3 );
	add_filter( 'loop_shop_per_page', 'evelia_loop_per_page' );
	add_filter( 'woocommerce_show_page_title', 'evelia_shop_page_title' );
}
add_action( 'wp', 'evelia_wc_hooks' );

/**
 * Hide related products in a one-product catalog (empty "You may also like" is worse than none).
 *
 * @param array<string, mixed> $args Args.
 * @return array<string, mixed>
 */
function evelia_related_products_args( $args ) {
	if ( evelia_is_one_product_store() ) {
		$args['posts_per_page'] = 0;
	}
	return $args;
}

/**
 * Soften default Woo tabs; content still available via our sections.
 *
 * @param array<string, array<string, mixed>> $tabs Tabs.
 * @return array<string, array<string, mixed>>
 */
function evelia_filter_product_tabs( $tabs ) {
	if ( isset( $tabs['additional_information'] ) && evelia_is_one_product_store() ) {
		unset( $tabs['additional_information'] );
	}
	if ( isset( $tabs['description'] ) ) {
		$tabs['description']['callback'] = 'evelia_product_description_tab';
	}
	return $tabs;
}

/**
 * Description tab uses official copy when WooCommerce text has banned claims.
 */
function evelia_product_description_tab() {
	$product = wc_get_product( get_the_ID() );
	echo '<div class="evelia-prose">' . wp_kses_post( wpautop( evelia_safe_product_excerpt( $product ) ) ) . '</div>';
}

/**
 * Mini-cart fragments — update count only. Never open a drawer.
 *
 * @param array<string, string> $fragments Fragments.
 * @return array<string, string>
 */
function evelia_cart_fragments( $fragments ) {
	ob_start();
	evelia_cart_count_badge();
	$fragments['.evelia-cart-count'] = ob_get_clean();
	return $fragments;
}

/**
 * Out of stock copy.
 *
 * @param string     $text    Default text.
 * @param WC_Product $product Product.
 * @return string
 */
function evelia_availability_text( $text, $product ) {
	if ( $product instanceof WC_Product && ! $product->is_in_stock() ) {
		return __( 'نفد مؤقتًا', 'evelia' );
	}
	return $text;
}

/**
 * Sale badge — only if WooCommerce actually has a sale price.
 *
 * @param string     $html    Flash HTML.
 * @param WP_Post    $post    Post.
 * @param WC_Product $product Product.
 * @return string
 */
function evelia_sale_flash( $html, $post, $product ) {
	unset( $post );
	if ( ! $product instanceof WC_Product || ! $product->is_on_sale() ) {
		return '';
	}
	return '<span class="onsale evelia-sale-badge">' . esc_html__( 'عرض', 'evelia' ) . '</span>';
}

/**
 * Shop loop size.
 *
 * @return int
 */
function evelia_loop_per_page() {
	return evelia_is_one_product_store() ? 1 : 12;
}

/**
 * Hide generic "Shop" title in one-product mode.
 *
 * @param bool $show Show title.
 * @return bool
 */
function evelia_shop_page_title( $show ) {
	if ( evelia_is_one_product_store() ) {
		return false;
	}
	return $show;
}

/**
 * Shop archive intro when multiple products exist.
 */
function evelia_shop_loop_intro() {
	if ( evelia_is_one_product_store() ) {
		return;
	}
	echo '<p class="evelia-shop-intro">' . esc_html__( 'مجموعة EVELIA', 'evelia' ) . '</p>';
}

/**
 * Descriptor under the product title.
 */
function evelia_single_product_descriptor() {
	$descriptor = evelia_get_option( 'product_descriptor' );
	if ( $descriptor ) {
		echo '<p class="evelia-product-descriptor">' . esc_html( $descriptor ) . '</p>';
	}
}

/**
 * Shipping / payment reassurance — presentation only.
 */
function evelia_single_product_reassurance() {
	$min = evelia_free_shipping_minimum();
	echo '<ul class="evelia-reassurance">';
	echo '<li>' . esc_html__( 'دفع آمن وموثوق — اختاري وسيلة الدفع المتاحة لك بأمان عند إتمام الطلب.', 'evelia' ) . '</li>';
	if ( $min > 0 && function_exists( 'wc_price' ) ) {
		echo '<li>' . wp_kses_post(
			sprintf(
				/* translators: %s: formatted minimum */
				__( 'شحن مجاني للطلبات فوق %s داخل المملكة، حيث ينطبق.', 'evelia' ),
				wc_price( $min )
			)
		) . '</li>';
	} else {
		echo '<li>' . esc_html__( 'توصيل موثوق إلى عنوانك. تظهر خيارات وتكلفة الشحن تلقائياً حسب عنوان التسليم.', 'evelia' ) . '</li>';
	}
	echo '<li>' . esc_html__( 'السعر النهائي واضح قبل تأكيد الطلب.', 'evelia' ) . '</li>';
	echo '<li>' . esc_html__( 'متجر موثّق عبر المركز السعودي للأعمال.', 'evelia' ) . '</li>';
	echo '</ul>';
}

/**
 * Storytelling below the product summary.
 */
function evelia_single_product_storytelling() {
	get_template_part( 'template-parts/product/storytelling' );
}

/**
 * Redirect the shop archive to the single product when only one product exists.
 */
function evelia_maybe_redirect_shop() {
	if ( is_admin() || ! function_exists( 'is_shop' ) || ! is_shop() ) {
		return;
	}
	if ( ! evelia_is_one_product_store() ) {
		return;
	}
	$product = evelia_get_primary_product();
	if ( $product ) {
		wp_safe_redirect( $product->get_permalink(), 302 );
		exit;
	}
}
add_action( 'template_redirect', 'evelia_maybe_redirect_shop' );

/**
 * Empty cart — still use WooCommerce cart object.
 */
function evelia_cart_is_empty() {
	return function_exists( 'WC' ) && WC()->cart && WC()->cart->is_empty();
}

/**
 * Free-shipping notice fragment for cart/mini-cart.
 */
function evelia_shipping_progress_html() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
		return '';
	}

	$min = evelia_free_shipping_minimum();
	if ( $min <= 0 ) {
		return '';
	}

	if ( evelia_cart_has_free_shipping_rate() ) {
		return '<p class="evelia-ship-progress evelia-ship-progress--met">' . esc_html__( 'مؤهلة للشحن المجاني حسب إعدادات المتجر.', 'evelia' ) . '</p>';
	}

	$remaining = evelia_free_shipping_remaining();
	if ( $remaining <= 0 ) {
		return '<p class="evelia-ship-progress evelia-ship-progress--met">' . esc_html__( 'مؤهلة للشحن المجاني حسب إعدادات المتجر.', 'evelia' ) . '</p>';
	}

	return '<p class="evelia-ship-progress">' . wp_kses_post(
		sprintf(
			/* translators: %s: remaining amount */
			__( 'تبقى لك %s للحصول على الشحن المجاني.', 'evelia' ),
			wc_price( $remaining )
		)
	) . '</p>';
}

/**
 * Wrap checkout in a calm layout class; do not remove required WC hooks.
 */
function evelia_checkout_wrapper_open() {
	echo '<div class="evelia-checkout-wrap">';
}
function evelia_checkout_wrapper_close() {
	echo '</div>';
}
add_action( 'woocommerce_before_checkout_form', 'evelia_checkout_wrapper_open', 1 );
add_action( 'woocommerce_after_checkout_form', 'evelia_checkout_wrapper_close', 99 );

/**
 * Keep classic checkout hooks available for PayTabs / Tabby / Tamara / Moyasar / Aramex.
 * Do not dequeue WooCommerce checkout scripts.
 */
function evelia_protect_checkout_scripts( $tag, $handle, $src ) {
	unset( $src );
	$protected = array(
		'wc-checkout',
		'wc-cart',
		'wc-cart-fragments',
		'wc-add-to-cart',
		'wc-add-to-cart-variation',
		'woocommerce',
		'jquery-blockui',
		'js-cookie',
		'selectWoo',
		'wc-country-select',
		'wc-address-i18n',
		'wc-credit-card-form',
	);
	if ( in_array( $handle, $protected, true ) ) {
		return $tag;
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'evelia_protect_checkout_scripts', 10, 3 );
