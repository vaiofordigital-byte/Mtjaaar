<?php
/**
 * SEO: Organization schema. Product schema is left to WooCommerce / SEO plugins to avoid duplicates.
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

/**
 * Output Organization + WebSite JSON-LD.
 */
function evelia_schema_organization() {
	if ( is_admin() ) {
		return;
	}

	$same = array_filter(
		array(
			evelia_instagram_url(),
			evelia_tiktok_url(),
			evelia_snapchat_url(),
		)
	);

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'           => 'Organization',
				'@id'             => home_url( '/#organization' ),
				'name'            => 'EVELIA',
				'legalName'       => 'EVELIA — SKINCARE & BEAUTY',
				'url'             => home_url( '/' ),
				'logo'            => evelia_logo_url(),
				'email'           => evelia_get_option( 'email' ),
				'telephone'       => evelia_get_option( 'whatsapp' ),
				'address'         => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => 'تبوك',
					'addressCountry'  => 'SA',
				),
				'sameAs'          => array_values( $same ),
			),
			array(
				'@type'           => 'WebSite',
				'@id'             => home_url( '/#website' ),
				'url'             => home_url( '/' ),
				'name'            => 'EVELIA',
				'inLanguage'      => 'ar',
				'publisher'       => array(
					'@id' => home_url( '/#organization' ),
				),
			),
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'evelia_schema_organization', 30 );

/**
 * Basic Open Graph only when no SEO plugin is present.
 */
function evelia_fallback_open_graph() {
	if ( defined( 'AIOSEO_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) ) {
		return;
	}

	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : home_url( '/' );
	$desc  = evelia_get_option( 'footer_about' );

	if ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_the_ID() );
		if ( $product ) {
			$desc = wp_strip_all_tags( evelia_safe_product_excerpt( $product ) );
		}
	}

	$image = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( get_the_ID(), 'large' );
	} else {
		$hero_id = absint( evelia_get_option( 'hero_image_id' ) );
		if ( $hero_id ) {
			$image = wp_get_attachment_image_url( $hero_id, 'large' );
		}
		if ( ! $image ) {
			$product = evelia_get_primary_product();
			if ( $product ) {
				$image = wp_get_attachment_image_url( $product->get_image_id(), 'large' );
			}
		}
	}

	echo '<meta property="og:type" content="' . ( function_exists( 'is_product' ) && is_product() ? 'product' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:locale" content="ar_SA">' . "\n";
	echo '<meta property="og:site_name" content="EVELIA">' . "\n";
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'evelia_fallback_open_graph', 5 );
