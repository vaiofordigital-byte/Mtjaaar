<?php
/**
 * Front page — one-product purchase journey.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

get_header();

$parts = array( 'hero', 'trust', 'featured', 'why', 'benefits', 'story', 'formula', 'how-to', 'faq', 'reviews', 'cta' );
foreach ( $parts as $part ) {
	get_template_part( 'template-parts/home/' . $part );
}

get_footer();
