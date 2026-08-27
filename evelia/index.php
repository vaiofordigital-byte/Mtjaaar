<?php
/**
 * Fallback index — still a purchase journey, never an empty blog catalog.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

get_header();

if ( function_exists( 'WC' ) && ( is_home() || is_front_page() ) ) {
	$parts = array( 'hero', 'trust', 'featured', 'why', 'benefits', 'story', 'formula', 'how-to', 'faq', 'reviews', 'cta' );
	foreach ( $parts as $part ) {
		get_template_part( 'template-parts/home/' . $part );
	}
} elseif ( have_posts() ) {
	echo '<div class="evelia-page evelia-container">';
	while ( have_posts() ) {
		the_post();
		echo '<article class="evelia-article">';
		the_title( '<h1 class="evelia-page-title">', '</h1>' );
		the_content();
		echo '</article>';
	}
	echo '</div>';
} else {
	echo '<div class="evelia-page evelia-container"><h1>' . esc_html__( 'لا يوجد محتوى', 'evelia' ) . '</h1></div>';
}

get_footer();
