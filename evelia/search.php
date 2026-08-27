<?php
/**
 * Search — not featured in the header of a one-product store.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="evelia-page evelia-container">
	<h1 class="evelia-page-title"><?php esc_html_e( 'نتائج البحث', 'evelia' ); ?></h1>
	<?php if ( have_posts() ) : ?>
		<ul class="evelia-search-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
			<?php endwhile; ?>
		</ul>
	<?php else : ?>
		<p><?php esc_html_e( 'لا توجد نتائج. يمكن العودة إلى التونر من القائمة.', 'evelia' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
