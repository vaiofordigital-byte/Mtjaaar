<?php
/**
 * Template Name: EVELIA Contact
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="evelia-page evelia-container evelia-contact">
	<header class="evelia-page-head">
		<h1 class="evelia-page-title"><?php the_title(); ?></h1>
	</header>
	<div class="evelia-contact__grid">
		<div>
			<p class="evelia-kicker"><?php esc_html_e( 'خدمة العميلات', 'evelia' ); ?></p>
			<ul class="evelia-contact__list">
				<li><a href="mailto:<?php echo esc_attr( evelia_get_option( 'email' ) ); ?>"><?php echo esc_html( evelia_get_option( 'email' ) ); ?></a></li>
				<li><a href="<?php echo esc_url( evelia_whatsapp_url() ); ?>"><?php echo esc_html( evelia_get_option( 'whatsapp' ) ); ?></a></li>
				<li><?php echo esc_html( evelia_get_option( 'location' ) ); ?></li>
			</ul>
			<?php evelia_social_list(); ?>
		</div>
		<div class="evelia-prose">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</div>
</div>
<?php
get_footer();
