<?php
/**
 * Storefront unification: copy upgrade, official product name, claim filter,
 * page templates, payment ticker, AI chatbot suppression.
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

/**
 * Merge 2.1 copy into saved settings without touching socials or media IDs.
 */
function evelia_upgrade_settings_210() {
	$settings = get_option( 'evelia_settings', array() );
	if ( ! is_array( $settings ) ) {
		$settings = array();
	}
	$ver = isset( $settings['_version'] ) ? (int) $settings['_version'] : 200;
	if ( $ver >= 210 ) {
		return;
	}

	$defaults = evelia_default_settings();
	$refresh  = array(
		'trust_3_title',
		'trust_3_text',
		'trust_4_title',
		'trust_4_text',
		'why_intro',
		'why_1_title',
		'why_1_text',
		'why_3_title',
		'why_3_text',
		'why_4_title',
		'why_4_text',
		'cta_text',
		'product_descriptor',
		'product_display_name',
		'product_short_copy',
		'top_marquee',
		'top_marquee_separator',
		'top_marquee_speed',
		'top_marquee_motion',
		'formula_marquee',
		'formula_marquee_separator',
		'formula_marquee_speed',
		'formula_marquee_motion',
		'show_formula_marquee',
		'show_commerce_trust',
		'faqs',
	);

	foreach ( $refresh as $key ) {
		if ( 'faqs' === $key ) {
			$settings['faqs'] = evelia_default_faqs();
			continue;
		}
		if ( array_key_exists( $key, $defaults ) ) {
			$settings[ $key ] = $defaults[ $key ];
		}
	}

	$settings['_version'] = 210;
	update_option( 'evelia_settings', $settings, false );
}
add_action( 'init', 'evelia_upgrade_settings_210', 5 );

/**
 * Official storefront product title.
 *
 * @param string $fallback Current name.
 * @return string
 */
function evelia_official_product_title( $fallback = '' ) {
	$official = trim( (string) evelia_get_option( 'product_display_name' ) );
	return $official ? $official : $fallback;
}

/**
 * Replace catalog name on the storefront (cart/checkout included). Not in wp-admin screens.
 *
 * @param string     $name    Name.
 * @param WC_Product $product Product.
 * @return string
 */
function evelia_filter_product_name( $name, $product ) {
	unset( $product );
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $name;
	}
	return evelia_official_product_title( $name );
}
add_filter( 'woocommerce_product_get_name', 'evelia_filter_product_name', 20, 2 );
add_filter( 'woocommerce_product_title', 'evelia_filter_product_name', 20, 2 );

/**
 * Official name in titles and breadcrumbs.
 *
 * @param string $title Title.
 * @param int    $id    Post ID.
 * @return string
 */
function evelia_filter_the_title( $title, $id = 0 ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $title;
	}
	if ( $id && 'product' === get_post_type( $id ) ) {
		return evelia_official_product_title( $title );
	}
	return $title;
}
add_filter( 'the_title', 'evelia_filter_the_title', 20, 2 );

/**
 * Phrases that must not reach customers unless they are the official 5% line.
 *
 * @return string[]
 */
function evelia_banned_claim_patterns() {
	return array(
		'niacinamide 4',
		'نياسيناميد ٤',
		'نياسيناميد 4',
		'72 ساعة',
		'٧٢ ساعة',
		'72-hour',
		'hyaluronic',
		'هيالورونيك',
		'panthenol',
		'بانثينول',
		'ceramide',
		'سيراميد',
		'damask',
		'ماء الورد',
		'ph 5.5',
		'pH 5.5',
		'cruelty',
		'care@evelia.store',
		'55 000 1187',
		'premium radiance',
		'woocommerce',
	);
}

/**
 * True when copy contains unverified claims.
 *
 * @param string $text Text.
 * @return bool
 */
function evelia_copy_has_banned_claim( $text ) {
	$hay = mb_strtolower( wp_strip_all_tags( (string) $text ) );
	foreach ( evelia_banned_claim_patterns() as $needle ) {
		if ( '' !== $needle && false !== mb_stripos( $hay, mb_strtolower( $needle ) ) ) {
			return true;
		}
	}
	if ( preg_match( '/(?<![0-9٠-٩5٥])4\s*%/u', $hay ) ) {
		return true;
	}
	if ( preg_match( '/(?<![0-9٠-٩5٥])٤\s*٪/u', $hay ) ) {
		return true;
	}
	return false;
}

/**
 * Storefront-safe product excerpt.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function evelia_safe_product_excerpt( $product ) {
	$official = evelia_get_option( 'product_short_copy' );
	if ( ! $product instanceof WC_Product ) {
		return $official;
	}
	$short = $product->get_short_description();
	if ( $short && ! evelia_copy_has_banned_claim( $short ) ) {
		return $short;
	}
	$long = $product->get_description();
	if ( $long && ! evelia_copy_has_banned_claim( $long ) ) {
		return $long;
	}
	return $official;
}

/**
 * Hide Uncategorized on the product summary.
 */
function evelia_remove_uncategorized_meta() {
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
}
add_action( 'wp', 'evelia_remove_uncategorized_meta', 20 );

/**
 * Active payment labels for ticker/trust — only enabled gateways.
 *
 * @return string[]
 */
function evelia_active_payment_labels() {
	if ( ! function_exists( 'WC' ) || ! WC()->payment_gateways() ) {
		return array();
	}

	$gateways = WC()->payment_gateways()->get_available_payment_gateways();
	if ( empty( $gateways ) ) {
		return array();
	}

	$labels = array();
	$blob   = '';
	foreach ( $gateways as $id => $gateway ) {
		$blob .= ' ' . strtolower( $id . ' ' . $gateway->get_title() );
	}

	$map = array(
		'mada'        => 'مدى',
		'visa'        => 'فيزا',
		'mastercard'  => 'ماستركارد',
		'master card' => 'ماستركارد',
		'apple'       => 'Apple Pay',
		'stc'         => 'STC Pay',
		'amex'        => 'Amex',
		'tabby'       => 'Tabby',
		'tamara'      => 'Tamara',
		'moyasar'     => 'Moyasar',
	);

	foreach ( $map as $needle => $label ) {
		if ( false !== strpos( $blob, $needle ) && ! in_array( $label, $labels, true ) ) {
			$labels[] = $label;
		}
	}

	return $labels;
}

/**
 * Top marquee items: settings lines, with live shipping/payment tokens.
 *
 * @return string[]
 */
function evelia_top_marquee_items() {
	$raw = trim( (string) evelia_get_option( 'top_marquee' ) );
	if ( $raw ) {
		$items = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $raw ) ) );
	} else {
		$items = array(
			'{free_shipping}',
			'اكتشفي جمالك الطبيعي مع EVELIA',
			'عناية فاخرة لبشرة مشرقة وناعمة',
			'موثّق عبر المركز السعودي للأعمال',
			'{payments}',
			'EVELIA · SKINCARE & BEAUTY',
		);
	}

	$out = array();
	foreach ( $items as $item ) {
		if ( '{free_shipping}' === $item ) {
			$min = evelia_free_shipping_minimum();
			if ( $min > 0 && function_exists( 'wc_price' ) ) {
				$out[] = sprintf(
					/* translators: %s amount */
					'شحن مجاني للطلبات فوق %s داخل المملكة',
					wp_strip_all_tags( wc_price( $min ) )
				);
			} else {
				$out[] = 'شحن موثوق داخل المملكة';
			}
			continue;
		}
		if ( '{payments}' === $item ) {
			$labels = evelia_active_payment_labels();
			if ( $labels ) {
				$out[] = implode( ' · ', $labels );
			} else {
				$out[] = 'دفع آمن وموثوق';
			}
			continue;
		}
		if ( evelia_copy_has_banned_claim( $item ) && false === stripos( $item, '5%' ) ) {
			continue;
		}
		$out[] = $item;
	}

	return array_values( array_filter( $out ) );
}

/**
 * Formula marquee items.
 *
 * @return string[]
 */
function evelia_formula_marquee_items() {
	$raw = trim( (string) evelia_get_option( 'formula_marquee' ) );
	if ( ! $raw ) {
		$raw = "FORMULA 01\nNIACINAMIDE 5%\nBRIGHTENING + RADIANCE\nFACIAL TONER\n150 mL\nMADE IN SAUDI ARABIA";
	}
	$items = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $raw ) ) );
	$clean = array();
	foreach ( $items as $item ) {
		if ( evelia_copy_has_banned_claim( $item ) && false === stripos( $item, '5%' ) ) {
			continue;
		}
		$clean[] = $item;
	}
	return $clean;
}

/**
 * Force designed templates onto known slugs even if WP page meta is empty/legacy.
 *
 * @param string $template Template path.
 * @return string
 */
function evelia_force_page_templates( $template ) {
	if ( ! is_page() ) {
		return $template;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	$map  = array(
		'faq'      => '/page-templates/template-faq.php',
		'contact'  => '/page-templates/template-contact.php',
		'about'    => '/page-templates/template-about.php',
		'story'    => '/page-templates/template-story.php',
		'shipping' => '/page-templates/template-policy.php',
		'returns'  => '/page-templates/template-policy.php',
		'privacy'  => '/page-templates/template-policy.php',
		'terms'    => '/page-templates/template-policy.php',
	);
	if ( isset( $map[ $slug ] ) && is_readable( EVELIA_DIR . $map[ $slug ] ) ) {
		return EVELIA_DIR . $map[ $slug ];
	}
	return $template;
}
add_filter( 'template_include', 'evelia_force_page_templates', 40 );

/**
 * Designed policy fallback when the WP page body is empty.
 *
 * @param string $slug Page slug.
 * @return string
 */
function evelia_policy_fallback( $slug ) {
	$copies = array(
		'shipping' => "يُشحن الطلب إلى عنوانك عبر شركة الشحن المعتمدة في المتجر.\n\nتظهر خيارات وتكلفة الشحن تلقائياً حسب عنوان التسليم عند إتمام الطلب.\n\nالشحن المجاني يُطبَّق عند استيفاء الحد المعتمد في إعدادات المتجر، إن كان مفعّلاً.",
		'returns'  => "يمكن تقديم طلب الاسترجاع وفقاً لسياسة المتجر المعتمدة.\n\nتواصلي معنا عبر support@eveliaskincare.com أو واتساب 0507952526 مع رقم الطلب.\n\nيُدار الاسترجاع والمبالغ المستردة من سجل الطلب، لا من واجهة العرض.",
		'privacy'  => "تجمع EVELIA البيانات اللازمة لتنفيذ الطلبات: الاسم، العنوان، ووسيلة التواصل، بالإضافة إلى تفاصيل الدفع عبر بوابة الدفع.\n\nلا تُباع بيانات العميلات. يمكن طلب الاطلاع أو التصحيح عبر support@eveliaskincare.com.",
		'terms'    => "باستخدام متجر EVELIA فإنك توافقين على شروط الشراء والدفع والشحن المعروضة عند إتمام الطلب.\n\nالأسعار المعروضة هي الأسعار النهائية الظاهرة في السلة والدفع. وسائل الدفع هي الوسائل المفعّلة فقط.",
	);
	return isset( $copies[ $slug ] ) ? $copies[ $slug ] : '';
}

/**
 * About page fallback — confirmed facts only.
 *
 * @return string
 */
function evelia_about_fallback() {
	return "EVELIA علامة عناية بالبشرة من تبوك، المملكة العربية السعودية.\n\nنبدأ بتونر الوجه Formula 01 لإشراق ونضارة البشرة، بحجم ١٥٠ ملل، مع Niacinamide 5٪.\n\nالمتجر موثّق عبر المركز السعودي للأعمال. للتواصل: support@eveliaskincare.com — واتساب 0507952526.";
}

/**
 * Story page fallback — no invented history.
 *
 * @return string
 */
function evelia_story_fallback() {
	$story = trim( (string) evelia_get_option( 'story_text' ) );
	if ( $story && ! evelia_copy_has_banned_claim( $story ) ) {
		return $story;
	}
	return "EVELIA وُلدت من رغبة في عناية سعودية هادئة: مستحضر واحد، تركيبة واضحة، وضوء يكفي.\n\nتونر الوجه Formula 01 — Brightening + Radiance — بحجم ١٥٠ ملل، مصنوع في المملكة. لا نروي ما لا نؤكده، ونترك للعبوة أن تتكلم بصدقها.";
}

/**
 * Contact intro fallback.
 *
 * @return string
 */
function evelia_contact_fallback() {
	return "يسعدنا التواصل بهدوء. راسلينا عبر البريد أو واتساب، وتابعينا على إنستغرام وتيك توك وسناب شات.";
}

/**
 * Print page content or a designed fallback.
 *
 * @param string $fallback Fallback text.
 */
function evelia_the_designed_content( $fallback ) {
	if ( evelia_page_has_copy() ) {
		the_content();
		return;
	}
	echo wp_kses_post( wpautop( $fallback ) );
}

/**
 * Hide Uncategorized crumbs.
 *
 * @param array<int, array<int, string>> $crumbs Crumbs.
 * @return array<int, array<int, string>>
 */
function evelia_filter_breadcrumbs( $crumbs ) {
	$out = array();
	foreach ( (array) $crumbs as $crumb ) {
		$label = isset( $crumb[0] ) ? (string) $crumb[0] : '';
		if ( false !== stripos( $label, 'uncategorized' ) || false !== strpos( $label, 'غير مصنف' ) ) {
			continue;
		}
		$out[] = $crumb;
	}
	return $out;
}
add_filter( 'woocommerce_get_breadcrumb', 'evelia_filter_breadcrumbs', 40 );

/**
 * Replace storefront product short description when it carries banned claims.
 *
 * @param string $html HTML.
 * @return string
 */
function evelia_filter_short_description( $html ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $html;
	}
	if ( evelia_copy_has_banned_claim( $html ) ) {
		return wpautop( evelia_get_option( 'product_short_copy' ) );
	}
	return $html;
}
add_filter( 'woocommerce_short_description', 'evelia_filter_short_description', 20 );

/**
 * Compact checkout / cart chrome.
 *
 * @return bool
 */
function evelia_is_compact_checkout() {
	if ( ! function_exists( 'is_checkout' ) ) {
		return false;
	}
	return is_checkout() && ! is_wc_endpoint_url( 'order-received' );
}

/**
 * Sticky CTA only on home and product.
 *
 * @return bool
 */
function evelia_show_sticky_cta() {
	if ( '1' !== (string) evelia_get_option( 'show_sticky_cta', '1' ) ) {
		return false;
	}
	if ( evelia_is_commerce_chrome_hidden() || evelia_is_policy_context() ) {
		return false;
	}
	if ( is_front_page() || is_home() ) {
		return true;
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		return true;
	}
	return false;
}

/**
 * Hide storefront AI chat widgets. Plugins remain installed for admin.
 */
function evelia_disable_storefront_ai() {
	if ( is_admin() ) {
		return;
	}

	$handles = array(
		'hostinger-ai-assistant',
		'hostinger-ai-chatbot',
		'hostinger-easy-onboarding',
		'hostinger-ai-assistant-frontend',
		'hostinger-reach-chat',
		'hostinger-ai-chat',
		'hostinger_ai_assistant',
		'hstngr-ai',
		'ai-chatbot',
	);
	foreach ( $handles as $handle ) {
		wp_dequeue_script( $handle );
		wp_dequeue_style( $handle );
		wp_deregister_script( $handle );
		wp_deregister_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'evelia_disable_storefront_ai', 999 );
add_action( 'wp_print_scripts', 'evelia_disable_storefront_ai', 999 );

add_filter( 'hostinger_ai_assistant_is_enabled', '__return_false' );
add_filter( 'hostinger_ai_chatbot_enabled', '__return_false' );
add_filter( 'hostinger_reach_chat_enabled', '__return_false' );
add_filter( 'hostinger_easy_onboarding_show_chat', '__return_false' );
