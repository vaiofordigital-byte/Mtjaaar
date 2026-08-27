<?php
/**
 * Front page — one-product purchase journey.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

get_header();

foreach ( evelia_home_parts() as $part ) {
	get_template_part( 'template-parts/home/' . $part );
}

get_footer();
