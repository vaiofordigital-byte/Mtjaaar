<?php
/**
 * Template Name: EVELIA Policy
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
get_header();

$slug     = get_post_field( 'post_name', get_the_ID() );
$fallback = function_exists( 'evelia_policy_fallback' ) ? evelia_policy_fallback( $slug ) : '';
?>
<div class="evelia-page evelia-container evelia-policy">
	<header class="evelia-page-head">
		<p class="evelia-kicker"><?php esc_html_e( 'السياسات', 'evelia' ); ?></p>
		<h1 class="evelia-page-title"><?php the_title(); ?></h1>
	</header>
	<div class="evelia-prose">
		<?php
		while ( have_posts() ) :
			the_post();
			evelia_the_designed_content( $fallback );
		endwhile;
		?>
	</div>
</div>
<?php
get_footer();
