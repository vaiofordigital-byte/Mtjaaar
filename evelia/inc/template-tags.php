<?php
/**
 * Template tags used across header, footer, and commerce chrome.
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

/**
 * Official SVG logo image tag. Never a text logo.
 *
 * @param string $extra_class Extra class.
 */
function evelia_the_logo( $extra_class = '' ) {
	$class = trim( 'evelia-logo ' . $extra_class );
	printf(
		'<img class="%1$s" src="%2$s" alt="%3$s" width="1278" height="872" decoding="async">',
		esc_attr( $class ),
		esc_url( evelia_logo_url() ),
		esc_attr__( 'EVELIA', 'evelia' )
	);
}

/**
 * Cart count badge markup (fragment target).
 */
function evelia_cart_count_badge() {
	$count = 0;
	if ( function_exists( 'WC' ) && WC()->cart ) {
		$count = (int) WC()->cart->get_cart_contents_count();
	}
	$hidden = $count > 0 ? '' : ' is-empty';
	printf(
		'<span class="evelia-cart-count%1$s" data-evelia-cart-count>%2$s</span>',
		esc_attr( $hidden ),
		esc_html( (string) $count )
	);
}

/**
 * Default primary navigation when no menu is assigned.
 */
function evelia_fallback_nav() {
	$product = evelia_get_primary_product();
	$toner   = $product ? $product->get_permalink() : home_url( '/#buy' );
	$items   = array(
		home_url( '/' )              => __( 'الرئيسية', 'evelia' ),
		$toner                       => __( 'التونر', 'evelia' ),
		home_url( '/#why' )          => __( 'لماذا EVELIA', 'evelia' ),
		evelia_page_url( 'story' )   => __( 'قصة EVELIA', 'evelia' ),
		evelia_page_url( 'faq' )     => __( 'الأسئلة الشائعة', 'evelia' ),
		evelia_page_url( 'contact' ) => __( 'تواصل معنا', 'evelia' ),
	);

	echo '<ul class="evelia-nav">';
	foreach ( $items as $url => $label ) {
		printf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url( $url ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Social list.
 *
 * @param string $class List class.
 */
function evelia_social_list( $class = 'evelia-social' ) {
	$links = array(
		array( 'instagram', evelia_instagram_url(), 'Instagram @' . ltrim( evelia_get_option( 'instagram' ), '@' ) ),
		array( 'tiktok', evelia_tiktok_url(), 'TikTok @' . ltrim( evelia_get_option( 'tiktok' ), '@' ) ),
		array( 'snapchat', evelia_snapchat_url(), 'Snapchat ' . evelia_get_option( 'snapchat' ) ),
		array( 'whatsapp', evelia_whatsapp_url(), 'WhatsApp ' . evelia_get_option( 'whatsapp' ) ),
	);

	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $links as $item ) {
		if ( empty( $item[1] ) ) {
			continue;
		}
		printf(
			'<li><a class="evelia-social__link evelia-social__link--%1$s" href="%2$s" target="_blank" rel="noopener noreferrer">%3$s</a></li>',
			esc_attr( $item[0] ),
			esc_url( $item[1] ),
			esc_html( $item[2] )
		);
	}
	echo '</ul>';
}

/**
 * Render product price HTML from WooCommerce (sale-aware). Never hardcode.
 *
 * @param WC_Product $product Product.
 */
function evelia_the_price( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	echo '<div class="evelia-price">' . wp_kses_post( $product->get_price_html() ) . '</div>';
}

/**
 * Hero / featured product image: settings → product image → packaging fallback.
 *
 * @param WC_Product|null $product Product.
 * @param string          $size    Size.
 */
function evelia_the_hero_image( $product = null, $size = 'evelia-hero' ) {
	$hero_id = absint( evelia_get_option( 'hero_image_id' ) );
	if ( $hero_id ) {
		echo wp_get_attachment_image(
			$hero_id,
			$size,
			false,
			array(
				'class'    => 'evelia-media-img',
				'loading'  => 'eager',
				'fetchpriority' => 'high',
				'alt'      => 'EVELIA',
			)
		);
		return;
	}

	if ( $product instanceof WC_Product && $product->get_image_id() ) {
		echo wp_get_attachment_image(
			$product->get_image_id(),
			$size,
			false,
			array(
				'class'    => 'evelia-media-img',
				'loading'  => 'eager',
				'fetchpriority' => 'high',
				'alt'      => $product->get_name(),
			)
		);
		return;
	}

	$fallback = EVELIA_URI . '/assets/images/packaging.jpg';
	printf(
		'<img class="evelia-media-img" src="%1$s" alt="%2$s" width="900" height="1200" fetchpriority="high" decoding="async">',
		esc_url( $fallback ),
		esc_attr__( 'EVELIA Facial Toner', 'evelia' )
	);
}

/**
 * Native add-to-cart + buy now form for a product.
 *
 * @param WC_Product $product Product.
 */
function evelia_add_to_cart_form( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	if ( ! $product->is_in_stock() ) {
		echo '<p class="evelia-oos">' . esc_html__( 'نفد مؤقتًا', 'evelia' ) . '</p>';
		return;
	}

	if ( ! $product->is_purchasable() ) {
		return;
	}

	$GLOBALS['product'] = $product;

	echo '<div class="evelia-purchase">';
	woocommerce_template_single_add_to_cart();
	echo evelia_shipping_progress_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- already escaped.
	echo '</div>';
}
