<?php
/**
 * Template Name: EVELIA About
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="evelia-page evelia-container">
	<header class="evelia-page-head">
		<p class="evelia-kicker">EVELIA</p>
		<h1 class="evelia-page-title"><?php the_title(); ?></h1>
	</header>
	<div class="evelia-prose">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
	<?php get_template_part( 'template-parts/home/why' ); ?>
</div>
<?php
get_footer();
