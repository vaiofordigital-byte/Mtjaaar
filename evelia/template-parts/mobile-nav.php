<?php
/**
 * Mobile navigation. Closed by default.
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;
?>
<div id="evelia-mobile-nav" class="evelia-mobile-nav" hidden data-evelia-mobile-nav>
	<div class="evelia-mobile-nav__panel" role="dialog" aria-modal="true" aria-labelledby="evelia-mobile-nav-title">
		<div class="evelia-mobile-nav__head">
			<p id="evelia-mobile-nav-title" class="screen-reader-text">EVELIA</p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="evelia-brand" aria-label="EVELIA">
				<?php evelia_the_logo(); ?>
			</a>
			<button type="button" class="evelia-icon-btn" data-evelia-close-menu>
				<span class="screen-reader-text"><?php esc_html_e( 'إغلاق', 'evelia' ); ?></span>
				<span aria-hidden="true">×</span>
			</button>
		</div>
		<nav class="evelia-mobile-nav__nav">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'evelia-nav evelia-nav--mobile',
						'depth'          => 2,
					)
				);
			} else {
				evelia_fallback_nav();
			}
			?>
		</nav>
		<a class="evelia-btn evelia-btn--primary" href="<?php echo esc_url( home_url( '/#buy' ) ); ?>"><?php echo esc_html( evelia_get_option( 'header_cta_text' ) ); ?></a>
		<?php evelia_social_list( 'evelia-social evelia-social--mobile' ); ?>
	</div>
</div>
