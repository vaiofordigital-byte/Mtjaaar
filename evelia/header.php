<?php
/**
 * Header — logo SVG official, nav, account, cart (click-to-open only).
 *
 * @package Evelia
 */
defined( 'ABSPATH' ) || exit;

$compact = function_exists( 'evelia_is_compact_checkout' ) && evelia_is_compact_checkout();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#evelia-main"><?php esc_html_e( 'تخطي إلى المحتوى', 'evelia' ); ?></a>

<?php get_template_part( 'template-parts/announcement' ); ?>

<header class="evelia-header<?php echo $compact ? ' evelia-header--compact' : ''; ?>" data-evelia-header>
	<div class="evelia-header__inner">
		<?php if ( ! $compact ) : ?>
			<button type="button" class="evelia-icon-btn evelia-header__menu" data-evelia-open-menu aria-controls="evelia-mobile-nav" aria-expanded="false">
				<span class="screen-reader-text"><?php esc_html_e( 'القائمة', 'evelia' ); ?></span>
				<span class="evelia-icon-btn__bars" aria-hidden="true"></span>
			</button>
		<?php else : ?>
			<span class="evelia-header__menu-spacer" aria-hidden="true"></span>
		<?php endif; ?>

		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="evelia-brand" aria-label="EVELIA">
			<?php evelia_the_logo(); ?>
		</a>

		<?php if ( ! $compact ) : ?>
		<nav class="evelia-header__nav" aria-label="<?php esc_attr_e( 'القائمة الرئيسية', 'evelia' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'evelia-nav',
						'depth'          => 2,
						'fallback_cb'    => false,
					)
				);
			} else {
				evelia_fallback_nav();
			}
			?>
		</nav>
		<?php endif; ?>

		<div class="evelia-header__tools">
			<?php if ( ! $compact && evelia_has_real_multicurrency() ) : ?>
				<div class="evelia-currency">
					<?php
					if ( function_exists( 'do_action' ) ) {
						do_action( 'evelia_currency_switcher' );
					}
					?>
				</div>
			<?php endif; ?>

			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<?php if ( ! $compact ) : ?>
				<a class="evelia-icon-btn" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<span class="screen-reader-text"><?php esc_html_e( 'حسابي', 'evelia' ); ?></span>
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.2" stroke="currentColor" stroke-width="1.4"/><path d="M5 19.2c1.6-3 4-4.5 7-4.5s5.4 1.5 7 4.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
				</a>
				<?php endif; ?>
				<button type="button" class="evelia-icon-btn evelia-header__cart" data-evelia-mini-cart-open aria-controls="evelia-mini-cart" aria-expanded="false">
					<span class="screen-reader-text"><?php esc_html_e( 'السلة', 'evelia' ); ?></span>
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 7h12l-1 12H7L6 7z" stroke="currentColor" stroke-width="1.4"/><path d="M9 7a3 3 0 0 1 6 0" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
					<?php evelia_cart_count_badge(); ?>
				</button>
			<?php endif; ?>

			<?php if ( ! $compact ) : ?>
			<a class="evelia-btn evelia-btn--header" href="<?php echo esc_url( home_url( '/#buy' ) ); ?>">
				<?php echo esc_html( evelia_get_option( 'header_cta_text' ) ); ?>
			</a>
			<?php endif; ?>
		</div>
	</div>
</header>

<?php if ( ! $compact ) : ?>
	<?php get_template_part( 'template-parts/mobile-nav' ); ?>
<?php endif; ?>
<?php get_template_part( 'template-parts/mini-cart' ); ?>

<main id="evelia-main" class="evelia-main">
