<?php
/**
 * Default page.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="evelia-page evelia-container">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'evelia-article' ); ?>>
			<header class="evelia-page-head">
				<h1 class="evelia-page-title"><?php the_title(); ?></h1>
			</header>
			<div class="evelia-prose">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	endwhile;
	?>
</div>
<?php
get_footer();
