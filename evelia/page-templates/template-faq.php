<?php
/**
 * Template Name: EVELIA FAQ
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
get_header();

$faqs   = evelia_get_option( 'faqs' );
$groups = array();
foreach ( (array) $faqs as $faq ) {
	$g = isset( $faq['g'] ) && $faq['g'] ? $faq['g'] : __( 'أسئلة', 'evelia' );
	$groups[ $g ][] = $faq;
}
?>
<div class="evelia-page evelia-container">
	<header class="evelia-page-head">
		<p class="evelia-kicker"><?php esc_html_e( 'مساعدة', 'evelia' ); ?></p>
		<h1 class="evelia-page-title"><?php the_title(); ?></h1>
	</header>
	<?php
	while ( have_posts() ) :
		the_post();
		if ( evelia_page_has_copy() ) {
			echo '<div class="evelia-prose">';
			the_content();
			echo '</div>';
		}
	endwhile;
	?>
	<?php foreach ( $groups as $label => $rows ) : ?>
		<section class="evelia-faq-group">
			<h2><?php echo esc_html( $label ); ?></h2>
			<div class="evelia-accordion">
				<?php foreach ( $rows as $i => $faq ) : ?>
					<details class="evelia-accordion__item" <?php echo 0 === $i ? 'open' : ''; ?>>
						<summary><?php echo esc_html( $faq['q'] ); ?></summary>
						<div class="evelia-accordion__body"><?php echo wp_kses_post( wpautop( $faq['a'] ) ); ?></div>
					</details>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endforeach; ?>
	<div class="evelia-faq__cta">
		<p><?php esc_html_e( 'إذا اتضحت الصورة، يمكن إتمام الطلب بهدوء.', 'evelia' ); ?></p>
		<a class="evelia-btn evelia-btn--primary" href="<?php echo esc_url( home_url( '/#buy' ) ); ?>"><?php esc_html_e( 'اشتري الآن', 'evelia' ); ?></a>
	</div>
</div>
<?php
get_footer();
