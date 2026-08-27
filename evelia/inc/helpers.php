<?php
/**
 * Helpers and option accessors. WooCommerce remains the source of truth for price, stock, and shipping.
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default theme settings. Social handles are official; product claims stay conservative.
 *
 * @return array<string, mixed>
 */
function evelia_default_settings() {
	return array(
		'announcement_enabled'     => '1',
		'announcement_text'        => 'شحن مجاني للطلبات المؤهلة',
		'header_cta_text'          => 'اشتري الآن',
		'hero_kicker'              => 'EVELIA — SKINCARE & BEAUTY',
		'hero_headline'            => 'تونر الوجه لإشراقةٍ هادئة',
		'hero_subheadline'         => 'تركيبة إشراق ونضارة، بحجم ١٥٠ ملل، صُنعت في المملكة العربية السعودية.',
		'hero_primary_cta'         => 'اشتري الآن',
		'hero_secondary_cta'       => 'اكتشفي التركيبة',
		'hero_image_id'            => 0,
		'product_id'               => 0,
		'product_descriptor'       => 'Brightening & Radiance · Facial Toner · Formula 01',
		'product_size_label'       => '١٥٠ ملل',
		'formula_niacinamide'      => 'Niacinamide 5%',
		'formula_extra'            => '',
		'origin_label'             => 'صنع في السعودية',
		'trust_1_title'            => 'صنع في السعودية',
		'trust_1_text'             => 'Made in Saudi Arabia',
		'trust_2_title'            => '١٥٠ ملل',
		'trust_2_text'             => 'Facial Toner',
		'trust_3_title'            => 'دفع آمن',
		'trust_3_text'             => 'عبر بوابات WooCommerce المفعّلة',
		'trust_4_title'            => 'شحن موثوق',
		'trust_4_text'             => 'يُحسب تلقائياً عند إتمام الطلب',
		'trust_5_title'            => 'دعم مباشر',
		'trust_5_text'             => 'واتساب وبريد رسمي',
		'why_headline'             => 'لماذا EVELIA',
		'why_intro'                => 'علامة سعودية من تبوك، مبنية حول مستحضر واحد يُقدَّم بوضوح: التركيبة، الحجم، الأصل، والسعر الحقيقي من المتجر.',
		'why_1_title'              => 'منتج واحد، تجربة كاملة',
		'why_1_text'               => 'صُمم المتجر حول التونر لا حول كتالوج فارغ. كل صفحة تقود إلى فهم المنتج ثم شرائه بهدوء.',
		'why_2_title'              => 'صنع في السعودية',
		'why_2_text'               => 'من تبوك إلى بابك. الأصل معلن، والتوثيق الرسمي ظاهر في أسفل الموقع.',
		'why_3_title'              => 'وضوح بلا مبالغة',
		'why_3_text'               => 'لا نعد بما لا نملكه. السعر من WooCommerce، والشحن من شركة الشحن، والدفع من البوابة المعتمدة.',
		'why_4_title'              => 'عناية تُشترى براحة',
		'why_4_text'               => 'سلة لا تُفتح وحدها، ولا نوافذ منبثقة، ولا عدّ تنازلي مصطنع. المتجر يظهر كما هو.',
		'benefits_headline'        => 'ما يقدّمه التونر',
		'benefit_1_title'          => 'إشراق ونضارة',
		'benefit_1_text'           => 'Formula 01 لإشراقة البشرة ونضارتها، كما هو مدوّن على هوية المنتج.',
		'benefit_2_title'          => 'نياسيناميد ٥٪',
		'benefit_2_text'           => 'مكوّن مؤكد في التركيبة: Niacinamide 5٪.',
		'benefit_3_title'          => 'استخدام يومي هادئ',
		'benefit_3_text'           => 'مستحضر عناية يمكن إدخاله في روتين الصباح والمساء وفق تعليمات العبوة.',
		'story_headline'           => 'قصة EVELIA',
		'story_text'               => 'EVELIA علامة عناية سعودية من تبوك. نبدأ بتونر الوجه — Brightening & Radiance — ونقدّمه كما يستحق: بهدوء، ووضوح، وثقة يمكن التحقق منها.',
		'how_to_headline'          => 'طريقة الاستخدام',
		'how_to_text'              => 'بعد تنظيف البشرة، ضعي كمية مناسبة من التونر على الوجه بلطف، ثم أكملي روتين العناية المعتاد. اتبعي دائماً التعليمات المدوّنة على العبوة.',
		'faq_headline'             => 'الأسئلة الشائعة',
		'cta_headline'             => 'جاهزة لاكتشاف EVELIA؟',
		'cta_text'                 => 'اختاري التونر، أضيفيه إلى السلة أو اشتريه مباشرة. السعر والشحن والدفع تُحسب من WooCommerce كما هي.',
		'footer_about'             => 'EVELIA — SKINCARE & BEAUTY. علامة عناية سعودية من تبوك.',
		'email'                    => 'support@eveliaskincare.com',
		'whatsapp'                 => '0507952526',
		'instagram'                => 'eveliaskincare',
		'tiktok'                   => 'eveliaskincare',
		'snapchat'                 => 'eveliaskin',
		'location'                 => 'تبوك — المملكة العربية السعودية',
		'show_hero'                => '1',
		'show_trust'               => '1',
		'show_featured'            => '1',
		'show_why'                 => '1',
		'show_benefits'            => '1',
		'show_story'               => '1',
		'show_formula'             => '1',
		'show_howto'               => '1',
		'show_faq'                 => '1',
		'show_reviews'             => '1',
		'show_cta'                 => '1',
		'show_whatsapp'            => '1',
		'show_sticky_cta'          => '1',
		'show_announcement'        => '1',
		'faqs'                     => array(),
	);
}

/**
 * Default FAQ entries — objection handling without invented medical claims.
 *
 * @return array<int, array{q:string,a:string}>
 */
function evelia_default_faqs() {
	return array(
		array(
			'q' => 'ما هو منتج EVELIA؟',
			'a' => 'تونر الوجه EVELIA Facial Toner — Formula 01 لإشراق ونضارة البشرة، بحجم ١٥٠ ملل، مصنوع في المملكة العربية السعودية.',
		),
		array(
			'q' => 'ما المكوّن المؤكد في التركيبة؟',
			'a' => 'Niacinamide 5٪. أي مكوّنات إضافية تُعرض فقط إن وُجدت في بيانات المنتج داخل WooCommerce أو في إعدادات EVELIA.',
		),
		array(
			'q' => 'كيف أستخدم التونر؟',
			'a' => 'بعد تنظيف البشرة، ضعي كمية مناسبة على الوجه بلطف ثم أكملي روتينك. راجعي تعليمات العبوة دائماً.',
		),
		array(
			'q' => 'هل يناسب كل أنواع البشرة؟',
			'a' => 'اتبع تعليمات العبوة واستشيري مختصاً إذا كانت بشرتك شديدة الحساسية أو لديكِ حالة تستدعي تقييماً طبياً. لا نقدّم ادعاءات طبية.',
		),
		array(
			'q' => 'كيف يُحفظ المنتج؟',
			'a' => 'يُحفظ وفقاً لتعليمات العبوة، بعيداً عن الحرارة المفرطة وأشعة الشمس المباشرة.',
		),
		array(
			'q' => 'كيف يُحسب الشحن؟',
			'a' => 'الشحن يُحسب تلقائياً في صفحة الدفع عبر إعدادات WooCommerce وشركة الشحن المعتمدة (Aramex عبر التكامل المفعّل). القالب لا يفرض أسعاراً ثابتة.',
		),
		array(
			'q' => 'متى يصبح الشحن مجانياً؟',
			'a' => 'عند استيفاء حد الشحن المجاني المعرّف في WooCommerce. يظهر المتبقي للعميلة بشكل ديناميكي إن وُجد هذا الإعداد.',
		),
		array(
			'q' => 'ما وسائل الدفع؟',
			'a' => 'تظهر في صفحة الدفع البوابات المفعّلة فعلياً في WooCommerce (مثل مدى، فيزا، ماستركارد، Apple Pay أو غيرها حسب الإضافة).',
		),
		array(
			'q' => 'كيف أتابع الطلب أو أطلب استرجاعاً؟',
			'a' => 'من حسابي بعد تسجيل الدخول، أو عبر البريد support@eveliaskincare.com وواتساب 0507952526. راجعي سياسة الاسترجاع.',
		),
		array(
			'q' => 'كيف أتواصل مع EVELIA؟',
			'a' => 'البريد support@eveliaskincare.com — واتساب 0507952526 — إنستغرام @eveliaskincare — تيك توك @eveliaskincare — سناب شات eveliaskin.',
		),
	);
}

/**
 * Get a theme setting.
 *
 * @param string $key     Option key.
 * @param mixed  $default Fallback.
 * @return mixed
 */
function evelia_get_option( $key, $default = null ) {
	$settings = get_option( 'evelia_settings', array() );
	if ( ! is_array( $settings ) ) {
		$settings = array();
	}
	$defaults = evelia_default_settings();

	if ( 'faqs' === $key ) {
		if ( ! empty( $settings['faqs'] ) && is_array( $settings['faqs'] ) ) {
			return $settings['faqs'];
		}
		return evelia_default_faqs();
	}

	if ( array_key_exists( $key, $settings ) && '' !== $settings[ $key ] && null !== $settings[ $key ] ) {
		return $settings[ $key ];
	}

	if ( null !== $default ) {
		return $default;
	}

	return array_key_exists( $key, $defaults ) ? $defaults[ $key ] : '';
}

/**
 * Whether a homepage section is enabled.
 *
 * @param string $section Section key without show_ prefix.
 * @return bool
 */
function evelia_section_enabled( $section ) {
	return '1' === (string) evelia_get_option( 'show_' . $section, '1' );
}

/**
 * Primary store product from settings or the first published product.
 *
 * @return WC_Product|null
 */
function evelia_get_primary_product() {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return null;
	}

	$id = absint( evelia_get_option( 'product_id', 0 ) );
	if ( $id ) {
		$product = wc_get_product( $id );
		if ( $product && $product->is_visible() ) {
			return $product;
		}
	}

	$ids = wc_get_products(
		array(
			'limit'    => 1,
			'status'   => 'publish',
			'return'   => 'ids',
			'orderby'  => 'date',
			'order'    => 'DESC',
		)
	);

	if ( empty( $ids ) ) {
		return null;
	}

	$product = wc_get_product( $ids[0] );
	return $product instanceof WC_Product ? $product : null;
}

/**
 * Count published products.
 *
 * @return int
 */
function evelia_published_product_count() {
	$counts = wp_count_posts( 'product' );
	return isset( $counts->publish ) ? (int) $counts->publish : 0;
}

/**
 * Whether the catalog currently has a single product.
 *
 * @return bool
 */
function evelia_is_one_product_store() {
	return evelia_published_product_count() <= 1;
}

/**
 * Official logo URL.
 *
 * @return string
 */
function evelia_logo_url() {
	return EVELIA_URI . '/assets/images/evelia-logo.svg';
}

/**
 * Normalize a local Saudi mobile number to digits.
 *
 * @param string $number Raw number.
 * @return string
 */
function evelia_normalize_phone( $number ) {
	$number = preg_replace( '/[^0-9+]/', '', (string) $number );
	return is_string( $number ) ? $number : '';
}

/**
 * WhatsApp international number (966…).
 *
 * @return string
 */
function evelia_whatsapp_e164() {
	$raw = evelia_normalize_phone( evelia_get_option( 'whatsapp' ) );
	$raw = ltrim( $raw, '+' );
	if ( 0 === strpos( $raw, '966' ) ) {
		return $raw;
	}
	if ( 0 === strpos( $raw, '0' ) ) {
		return '966' . substr( $raw, 1 );
	}
	if ( strlen( $raw ) === 9 ) {
		return '966' . $raw;
	}
	return $raw;
}

/**
 * WhatsApp click-to-chat URL.
 *
 * @return string
 */
function evelia_whatsapp_url() {
	$n = evelia_whatsapp_e164();
	return $n ? 'https://wa.me/' . rawurlencode( $n ) : '';
}

/**
 * Instagram URL from official username.
 *
 * @return string
 */
function evelia_instagram_url() {
	$user = ltrim( (string) evelia_get_option( 'instagram' ), '@' );
	return $user ? 'https://www.instagram.com/' . rawurlencode( $user ) . '/' : '';
}

/**
 * TikTok URL from official username.
 *
 * @return string
 */
function evelia_tiktok_url() {
	$user = ltrim( (string) evelia_get_option( 'tiktok' ), '@' );
	return $user ? 'https://www.tiktok.com/@' . rawurlencode( $user ) : '';
}

/**
 * Snapchat add URL from official username.
 *
 * @return string
 */
function evelia_snapchat_url() {
	$user = ltrim( (string) evelia_get_option( 'snapchat' ), '@' );
	return $user ? 'https://www.snapchat.com/add/' . rawurlencode( $user ) : '';
}

/**
 * Lowest enabled WooCommerce free-shipping minimum, or 0 if none.
 *
 * @return float
 */
function evelia_free_shipping_minimum() {
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return 0.0;
	}

	$min      = 0.0;
	$zone_ids = array_map(
		static function ( $zone ) {
			return isset( $zone['id'] ) ? (int) $zone['id'] : 0;
		},
		WC_Shipping_Zones::get_zones()
	);
	$zone_ids[] = 0;

	foreach ( array_unique( $zone_ids ) as $zone_id ) {
		$zone = new WC_Shipping_Zone( $zone_id );
		foreach ( $zone->get_shipping_methods( true ) as $method ) {
			if ( 'free_shipping' !== $method->id ) {
				continue;
			}
			$amount = (float) $method->get_option( 'min_amount' );
			if ( $amount > 0 && ( 0.0 === $min || $amount < $min ) ) {
				$min = $amount;
			}
		}
	}

	return $min;
}

/**
 * Remaining amount (in store currency) until free shipping, or 0 if qualified / unavailable.
 *
 * @return float
 */
function evelia_free_shipping_remaining() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return 0.0;
	}

	$min = evelia_free_shipping_minimum();
	if ( $min <= 0 ) {
		return 0.0;
	}

	if ( evelia_cart_has_free_shipping_rate() ) {
		return 0.0;
	}

	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	if ( WC()->cart->display_prices_including_tax() ) {
		$subtotal = $subtotal - (float) WC()->cart->get_discount_tax();
	} else {
		$subtotal = $subtotal - (float) WC()->cart->get_discount_total();
	}

	$remaining = $min - $subtotal;
	return $remaining > 0 ? $remaining : 0.0;
}

/**
 * Whether current cart packages already include a free_shipping rate.
 *
 * @return bool
 */
function evelia_cart_has_free_shipping_rate() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart || ! WC()->shipping() ) {
		return false;
	}

	$packages = WC()->shipping()->get_packages();
	if ( empty( $packages ) ) {
		WC()->cart->calculate_shipping();
		$packages = WC()->shipping()->get_packages();
	}

	foreach ( (array) $packages as $package ) {
		if ( empty( $package['rates'] ) || ! is_array( $package['rates'] ) ) {
			continue;
		}
		foreach ( $package['rates'] as $rate ) {
			$method_id = is_object( $rate ) && method_exists( $rate, 'get_method_id' ) ? $rate->get_method_id() : '';
			$rate_id   = is_object( $rate ) && method_exists( $rate, 'get_id' ) ? $rate->get_id() : '';
			if ( false !== strpos( (string) $method_id, 'free_shipping' ) || false !== strpos( (string) $rate_id, 'free_shipping' ) ) {
				return true;
			}
		}
	}

	return false;
}

/**
 * Detect a real multi-currency plugin (never a theme-only symbol swap).
 *
 * @return bool
 */
function evelia_has_real_multicurrency() {
	return class_exists( 'WOOCS' )
		|| class_exists( 'Aelia\WC\CurrencySwitcher\WC_Aelia_CurrencySwitcher' )
		|| defined( 'WOOCOMMERCE_MULTICURRENCY_VERSION' )
		|| class_exists( 'WCML_Multi_Currency' )
		|| class_exists( 'WCPBC_Pricing_Zones' )
		|| defined( 'ALG_WC_CS_VERSION' )
		|| class_exists( 'Yay_Currency\Engine\AJAXFilter\AutoDetect' )
		|| function_exists( 'wmc_get_currencies' );
}

/**
 * Pages where sticky mobile CTA must not appear.
 *
 * @return bool
 */
function evelia_is_commerce_chrome_hidden() {
	if ( ! function_exists( 'is_cart' ) ) {
		return false;
	}
	return is_cart() || is_checkout() || is_account_page() || is_wc_endpoint_url();
}

/**
 * Policy / legal templates where sticky CTA is hidden.
 *
 * @return bool
 */
function evelia_is_policy_context() {
	if ( ! is_page() ) {
		return false;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	$slugs = array( 'privacy', 'terms', 'shipping', 'returns', 'refund', 'policy', 'alshhn', 'alastirjaa', 'alkhsosyh', 'alshrot' );
	if ( in_array( $slug, $slugs, true ) ) {
		return true;
	}
	$template = get_page_template_slug( get_queried_object_id() );
	return 'page-templates/template-policy.php' === $template;
}

/**
 * Sanitize a settings array from the admin form.
 *
 * @param array<string, mixed> $input Raw input.
 * @return array<string, mixed>
 */
function evelia_sanitize_settings( $input ) {
	$defaults = evelia_default_settings();
	$clean    = array();
	$text_keys = array(
		'announcement_text',
		'header_cta_text',
		'hero_kicker',
		'hero_headline',
		'hero_subheadline',
		'hero_primary_cta',
		'hero_secondary_cta',
		'product_descriptor',
		'product_size_label',
		'formula_niacinamide',
		'formula_extra',
		'origin_label',
		'trust_1_title',
		'trust_1_text',
		'trust_2_title',
		'trust_2_text',
		'trust_3_title',
		'trust_3_text',
		'trust_4_title',
		'trust_4_text',
		'trust_5_title',
		'trust_5_text',
		'why_headline',
		'why_intro',
		'why_1_title',
		'why_1_text',
		'why_2_title',
		'why_2_text',
		'why_3_title',
		'why_3_text',
		'why_4_title',
		'why_4_text',
		'benefits_headline',
		'benefit_1_title',
		'benefit_1_text',
		'benefit_2_title',
		'benefit_2_text',
		'benefit_3_title',
		'benefit_3_text',
		'story_headline',
		'story_text',
		'how_to_headline',
		'how_to_text',
		'faq_headline',
		'cta_headline',
		'cta_text',
		'footer_about',
		'email',
		'whatsapp',
		'instagram',
		'tiktok',
		'snapchat',
		'location',
	);

	$checkboxes = array(
		'show_hero',
		'show_trust',
		'show_featured',
		'show_why',
		'show_benefits',
		'show_story',
		'show_formula',
		'show_howto',
		'show_faq',
		'show_reviews',
		'show_cta',
		'show_whatsapp',
		'show_sticky_cta',
		'show_announcement',
		'announcement_enabled',
	);

	foreach ( $text_keys as $key ) {
		$value = isset( $input[ $key ] ) ? $input[ $key ] : ( $defaults[ $key ] ?? '' );
		if ( in_array( $key, array( 'why_intro', 'story_text', 'how_to_text', 'cta_text', 'footer_about', 'formula_extra', 'why_1_text', 'why_2_text', 'why_3_text', 'why_4_text', 'benefit_1_text', 'benefit_2_text', 'benefit_3_text' ), true ) ) {
			$clean[ $key ] = wp_kses_post( $value );
		} elseif ( 'email' === $key ) {
			$clean[ $key ] = sanitize_email( $value );
		} else {
			$clean[ $key ] = sanitize_text_field( $value );
		}
	}

	foreach ( $checkboxes as $key ) {
		$clean[ $key ] = ( ! empty( $input[ $key ] ) && '0' !== $input[ $key ] ) ? '1' : '0';
	}

	$clean['hero_image_id'] = isset( $input['hero_image_id'] ) ? absint( $input['hero_image_id'] ) : 0;
	$clean['product_id']    = isset( $input['product_id'] ) ? absint( $input['product_id'] ) : 0;

	$clean['instagram'] = ltrim( $clean['instagram'], '@' );
	$clean['tiktok']    = ltrim( $clean['tiktok'], '@' );
	$clean['snapchat']  = ltrim( $clean['snapchat'], '@' );

	$faqs = array();
	if ( isset( $input['faqs'] ) && is_array( $input['faqs'] ) ) {
		foreach ( $input['faqs'] as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$q = isset( $row['q'] ) ? sanitize_text_field( $row['q'] ) : '';
			$a = isset( $row['a'] ) ? wp_kses_post( $row['a'] ) : '';
			if ( '' === $q && '' === $a ) {
				continue;
			}
			$faqs[] = array(
				'q' => $q,
				'a' => $a,
			);
		}
	}
	$clean['faqs'] = $faqs;

	return $clean;
}

/**
 * Resolve a page URL by slug with home fallback.
 *
 * @param string $slug Page slug.
 * @return string
 */
function evelia_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}
