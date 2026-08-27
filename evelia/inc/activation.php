<?php
/**
 * Theme activation: create pages and menus if missing. Never overwrite existing content.
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

/**
 * Run on switch_theme.
 */
function evelia_on_activate() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	evelia_maybe_seed_settings();
	evelia_maybe_create_pages();
	evelia_maybe_create_primary_menu();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'evelia_on_activate' );

/**
 * Seed settings once.
 */
function evelia_maybe_seed_settings() {
	$existing = get_option( 'evelia_settings', null );
	if ( null === $existing || false === $existing ) {
		$defaults         = evelia_default_settings();
		$defaults['faqs'] = evelia_default_faqs();
		add_option( 'evelia_settings', $defaults, '', false );
	}
}

/**
 * Create storefront pages when they do not exist.
 */
function evelia_maybe_create_pages() {
	$pages = array(
		'home'     => array(
			'title'    => 'الرئيسية',
			'template' => '',
			'content'  => '',
		),
		'about'    => array(
			'title'    => 'من نحن',
			'template' => 'page-templates/template-about.php',
			'content'  => "EVELIA علامة عناية بالبشرة من تبوك، المملكة العربية السعودية.\n\nنبدأ بتونر الوجه Formula 01 لإشراق ونضارة البشرة. المتجر موثّق عبر المركز السعودي للأعمال.",
		),
		'story'    => array(
			'title'    => 'قصة EVELIA',
			'template' => 'page-templates/template-story.php',
			'content'  => evelia_get_option( 'story_text' ),
		),
		'faq'      => array(
			'title'    => 'الأسئلة الشائعة',
			'template' => 'page-templates/template-faq.php',
			'content'  => '',
		),
		'contact'  => array(
			'title'    => 'تواصل معنا',
			'template' => 'page-templates/template-contact.php',
			'content'  => '',
		),
		'shipping' => array(
			'title'    => 'سياسة الشحن',
			'template' => 'page-templates/template-policy.php',
			'content'  => "يُحسب الشحن تلقائياً في صفحة إتمام الطلب عبر WooCommerce وشركة الشحن المعتمدة (Aramex).\n\nالشحن المجاني يُطبَّق عند استيفاء الحد المعرّف في إعدادات WooCommerce.\n\nالقالب لا يفرض أسعار شحن ثابتة ولا ينشئ بوليصات شحن.",
		),
		'returns'  => array(
			'title'    => 'سياسة الاسترجاع',
			'template' => 'page-templates/template-policy.php',
			'content'  => "يمكن تقديم طلب الاسترجاع وفقاً لسياسة المتجر المعتمدة. تواصلي معنا عبر support@eveliaskincare.com أو واتساب 0507952526 مع رقم الطلب.\n\nيُدار الاسترجاع والمبالغ المستردة من WooCommerce وليس من القالب.",
		),
		'privacy'  => array(
			'title'    => 'سياسة الخصوصية',
			'template' => 'page-templates/template-policy.php',
			'content'  => "تجمع EVELIA البيانات اللازمة لتنفيذ الطلبات (الاسم، العنوان، وسيلة التواصل، تفاصيل الدفع عبر بوابة الدفع).\n\nلا تُباع بيانات العميلات. يمكن طلب الاطلاع أو التصحيح عبر support@eveliaskincare.com.",
		),
		'terms'    => array(
			'title'    => 'الشروط والأحكام',
			'template' => 'page-templates/template-policy.php',
			'content'  => "باستخدام متجر EVELIA فإنك توافقين على شروط الشراء والدفع والشحن المعمول بها في WooCommerce.\n\nالأسعار المعروضة هي الأسعار الحقيقية من المتجر. وسائل الدفع هي البوابات المفعّلة فقط.",
		),
	);

	$created = array();

	foreach ( $pages as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( $existing instanceof WP_Post ) {
			$created[ $slug ] = $existing->ID;
			continue;
		}

		$id = wp_insert_post(
			array(
				'post_title'   => $data['title'],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => $data['content'],
				'post_author'  => get_current_user_id() ? get_current_user_id() : 1,
			),
			true
		);

		if ( is_wp_error( $id ) ) {
			continue;
		}

		if ( ! empty( $data['template'] ) ) {
			update_post_meta( $id, '_wp_page_template', $data['template'] );
		}

		$created[ $slug ] = $id;
	}

	if ( ! empty( $created['home'] ) ) {
		$front = (int) get_option( 'page_on_front' );
		if ( ! $front ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', (int) $created['home'] );
		}
	}
}

/**
 * Create the primary menu if missing.
 */
function evelia_maybe_create_primary_menu() {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( ! empty( $locations['primary'] ) && wp_get_nav_menu_object( $locations['primary'] ) ) {
		return;
	}

	$name = 'EVELIA Primary';
	$menu = wp_get_nav_menu_object( $name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $name );
	} else {
		$menu_id = (int) $menu->term_id;
	}

	if ( is_wp_error( $menu_id ) || ! $menu_id ) {
		return;
	}

	$items = wp_get_nav_menu_items( $menu_id );
	if ( empty( $items ) ) {
		$map = array(
			'الرئيسية'         => home_url( '/' ),
			'التونر'           => '',
			'لماذا EVELIA'     => home_url( '/#why' ),
			'قصة EVELIA'       => evelia_page_url( 'story' ),
			'الأسئلة الشائعة'  => evelia_page_url( 'faq' ),
			'تواصل معنا'       => evelia_page_url( 'contact' ),
		);

		$product = evelia_get_primary_product();
		if ( $product ) {
			$map['التونر'] = $product->get_permalink();
		} else {
			$map['التونر'] = home_url( '/#buy' );
		}

		$position = 1;
		foreach ( $map as $title => $url ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $title,
					'menu-item-url'    => $url,
					'menu-item-status' => 'publish',
					'menu-item-type'   => 'custom',
					'menu-item-position' => $position,
				)
			);
			++$position;
		}
	}

	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}
