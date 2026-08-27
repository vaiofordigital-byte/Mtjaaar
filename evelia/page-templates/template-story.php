<?php
/**
 * Template Name: EVELIA Story
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="evelia-page">
	<header class="evelia-page-head evelia-container">
		<p class="evelia-kicker"><?php esc_html_e( 'القصة', 'evelia' ); ?></p>
		<h1 class="evelia-page-title"><?php the_title(); ?></h1>
	</header>
	<?php get_template_part( 'template-parts/home/story' ); ?>
	<div class="evelia-container evelia-prose evelia-page-prose">
		<?php
		while ( have_posts() ) :
			the_post();
			if ( evelia_page_has_copy() ) {
				the_content();
			} elseif ( ! evelia_section_enabled( 'story' ) ) {
				echo wp_kses_post( wpautop( evelia_story_fallback() ) );
			}
		endwhile;
		?>
	</div>
</div>
<?php
get_footer();
