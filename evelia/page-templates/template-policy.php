<?php
/**
 * Template Name: EVELIA Policy
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="evelia-page evelia-container evelia-policy">
	<header class="evelia-page-head">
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
</div>
<?php
get_footer();
