<?php
/**
 * Template Name: EVELIA FAQ
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="evelia-page evelia-container">
	<header class="evelia-page-head">
		<h1 class="evelia-page-title"><?php the_title(); ?></h1>
	</header>
	<?php
	while ( have_posts() ) :
		the_post();
		if ( get_the_content() ) {
			echo '<div class="evelia-prose">';
			the_content();
			echo '</div>';
		}
	endwhile;
	get_template_part( 'template-parts/home/faq' );
	?>
</div>
<?php
get_footer();
