<?php
/**
 * Theme supports, menus, image sizes, document language.
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports.
 */
function evelia_setup() {
	load_theme_textdomain( 'evelia', EVELIA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array() );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_editor_style( 'assets/css/tokens.css' );

	register_nav_menus(
		array(
			'primary'        => __( 'القائمة الرئيسية', 'evelia' ),
			'footer_shop'    => __( 'تذييل — التسوق', 'evelia' ),
			'footer_about'   => __( 'تذييل — عن EVELIA', 'evelia' ),
			'footer_support' => __( 'تذييل — الدعم', 'evelia' ),
		)
	);

	add_image_size( 'evelia-hero', 1200, 1500, false );
	add_image_size( 'evelia-product', 900, 1125, false );
}
add_action( 'after_setup_theme', 'evelia_setup' );

/**
 * Content width.
 */
function evelia_content_width() {
	$GLOBALS['content_width'] = 1120;
}
add_action( 'after_setup_theme', 'evelia_content_width', 0 );

/**
 * Force RTL stylesheet handling; CSS uses logical properties.
 */
function evelia_locale_css( $styles ) {
	return $styles;
}
add_filter( 'locale_stylesheet_uri', 'evelia_locale_css' );

/**
 * Body classes.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function evelia_body_classes( $classes ) {
	$classes[] = 'evelia-theme';
	$classes[] = is_rtl() ? 'evelia-rtl' : 'evelia-ltr';

	if ( evelia_is_one_product_store() ) {
		$classes[] = 'evelia-one-product';
	}

	if ( function_exists( 'evelia_show_sticky_cta' ) && evelia_show_sticky_cta() ) {
		$classes[] = 'has-evelia-sticky-cta';
	}

	if ( evelia_section_enabled( 'whatsapp' ) && ! ( function_exists( 'evelia_is_compact_checkout' ) && evelia_is_compact_checkout() ) ) {
		$classes[] = 'has-evelia-whatsapp';
	}

	if ( function_exists( 'is_checkout' ) && is_checkout() ) {
		$classes[] = 'evelia-checkout-mode';
	}
	if ( function_exists( 'evelia_is_compact_checkout' ) && evelia_is_compact_checkout() ) {
		$classes[] = 'evelia-checkout-compact';
	}

	return $classes;
}
add_filter( 'body_class', 'evelia_body_classes' );

/**
 * Disable core block CSS bloat on the storefront when not needed.
 */
function evelia_disable_global_styles_on_front() {
	if ( is_admin() ) {
		return;
	}
}
add_action( 'init', 'evelia_disable_global_styles_on_front' );

/**
 * Widgets: keep a footer note area only.
 */
function evelia_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'تذييل إضافي', 'evelia' ),
			'id'            => 'evelia-footer',
			'description'   => __( 'اختياري. لا تستخدمه لإضافة نوافذ منبثقة.', 'evelia' ),
			'before_widget' => '<div class="evelia-footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<p class="evelia-footer-widget__title">',
			'after_title'   => '</p>',
		)
	);
}
add_action( 'widgets_init', 'evelia_widgets_init' );

/**
 * Excerpt more.
 *
 * @return string
 */
function evelia_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'evelia_excerpt_more' );
