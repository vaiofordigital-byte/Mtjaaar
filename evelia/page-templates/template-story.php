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
	<div class="evelia-container evelia-prose">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
</div>
<?php
get_footer();
