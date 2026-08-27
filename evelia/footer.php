<?php
/**
 * Footer.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

$product = evelia_get_primary_product();
$toner   = $product ? $product->get_permalink() : home_url( '/#buy' );
?>
</main>

<footer class="evelia-footer">
	<div class="evelia-footer__grid">
		<div class="evelia-footer__brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="evelia-brand evelia-brand--footer" aria-label="EVELIA">
				<?php evelia_the_logo(); ?>
			</a>
			<p class="evelia-footer__about"><?php echo wp_kses_post( evelia_get_option( 'footer_about' ) ); ?></p>
			<?php evelia_social_list(); ?>
		</div>

		<div>
			<p class="evelia-footer__title"><?php esc_html_e( 'التسوق', 'evelia' ); ?></p>
			<?php if ( has_nav_menu( 'footer_shop' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer_shop',
						'container'      => false,
						'menu_class'     => 'evelia-footer__list',
						'depth'          => 1,
					)
				);
				?>
			<?php else : ?>
				<ul class="evelia-footer__list">
					<li><a href="<?php echo esc_url( $toner ); ?>"><?php esc_html_e( 'التونر', 'evelia' ); ?></a></li>
					<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
						<li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'السلة', 'evelia' ); ?></a></li>
						<li><a href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php esc_html_e( 'الدفع', 'evelia' ); ?></a></li>
						<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'حسابي', 'evelia' ); ?></a></li>
					<?php endif; ?>
				</ul>
			<?php endif; ?>
		</div>

		<div>
			<p class="evelia-footer__title"><?php esc_html_e( 'عن EVELIA', 'evelia' ); ?></p>
			<?php if ( has_nav_menu( 'footer_about' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer_about',
						'container'      => false,
						'menu_class'     => 'evelia-footer__list',
						'depth'          => 1,
					)
				);
				?>
			<?php else : ?>
				<ul class="evelia-footer__list">
					<li><a href="<?php echo esc_url( evelia_page_url( 'story' ) ); ?>"><?php esc_html_e( 'قصة EVELIA', 'evelia' ); ?></a></li>
					<li><a href="<?php echo esc_url( evelia_page_url( 'about' ) ); ?>"><?php esc_html_e( 'من نحن', 'evelia' ); ?></a></li>
					<li><a href="<?php echo esc_url( evelia_page_url( 'faq' ) ); ?>"><?php esc_html_e( 'الأسئلة الشائعة', 'evelia' ); ?></a></li>
				</ul>
			<?php endif; ?>
		</div>

		<div>
			<p class="evelia-footer__title"><?php esc_html_e( 'المساعدة', 'evelia' ); ?></p>
			<?php if ( has_nav_menu( 'footer_support' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer_support',
						'container'      => false,
						'menu_class'     => 'evelia-footer__list',
						'depth'          => 1,
					)
				);
				?>
			<?php else : ?>
				<ul class="evelia-footer__list">
					<li><a href="<?php echo esc_url( evelia_page_url( 'shipping' ) ); ?>"><?php esc_html_e( 'الشحن', 'evelia' ); ?></a></li>
					<li><a href="<?php echo esc_url( evelia_page_url( 'returns' ) ); ?>"><?php esc_html_e( 'الاسترجاع', 'evelia' ); ?></a></li>
					<li><a href="<?php echo esc_url( evelia_page_url( 'privacy' ) ); ?>"><?php esc_html_e( 'الخصوصية', 'evelia' ); ?></a></li>
					<li><a href="<?php echo esc_url( evelia_page_url( 'terms' ) ); ?>"><?php esc_html_e( 'الشروط', 'evelia' ); ?></a></li>
					<li><a href="<?php echo esc_url( evelia_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'تواصل معنا', 'evelia' ); ?></a></li>
				</ul>
			<?php endif; ?>
		</div>

		<div class="evelia-footer__contact">
			<p class="evelia-footer__title"><?php esc_html_e( 'تواصل', 'evelia' ); ?></p>
			<p><a href="mailto:<?php echo esc_attr( evelia_get_option( 'email' ) ); ?>"><?php echo esc_html( evelia_get_option( 'email' ) ); ?></a></p>
			<p><a href="<?php echo esc_url( evelia_whatsapp_url() ); ?>"><?php echo esc_html( evelia_get_option( 'whatsapp' ) ); ?></a></p>
			<p><?php echo esc_html( evelia_get_option( 'location' ) ); ?></p>
		</div>
	</div>
	<div class="evelia-footer__legal">
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> EVELIA — SKINCARE & BEAUTY</p>
	</div>
</footer>

<?php get_template_part( 'template-parts/whatsapp' ); ?>
<?php get_template_part( 'template-parts/sticky-cta' ); ?>
<?php wp_footer(); ?>
</body>
</html>
