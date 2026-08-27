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
		'announcement_text'        => '',
		'top_marquee'              => "{free_shipping}\nاكتشفي جمالك الطبيعي مع EVELIA\nعناية فاخرة لبشرة مشرقة وناعمة\nموثّق عبر المركز السعودي للأعمال\n{payments}\nEVELIA · SKINCARE & BEAUTY",
		'top_marquee_separator'    => '✦',
		'top_marquee_speed'        => '28',
		'top_marquee_motion'       => '1',
		'formula_marquee'          => "FORMULA 01\nNIACINAMIDE 5%\nBRIGHTENING + RADIANCE\nFACIAL TONER\n150 mL\nMADE IN SAUDI ARABIA",
		'formula_marquee_separator'=> '✿',
		'formula_marquee_speed'    => '36',
		'formula_marquee_motion'   => '1',
		'product_display_name'     => 'EVELIA FACIAL TONER',
		'product_short_copy'       => 'تونر الوجه Formula 01 لإشراق ونضارة البشرة. ١٥٠ ملل، صنع في السعودية.',
		'header_cta_text'          => 'اشتري الآن',
		'hero_kicker'              => 'EVELIA — SKINCARE & BEAUTY',
		'hero_headline'            => 'تونر الوجه لإشراقةٍ هادئة',
		'hero_subheadline'         => 'تركيبة إشراق ونضارة، بحجم ١٥٠ ملل، صُنعت في المملكة العربية السعودية.',
		'hero_primary_cta'         => 'اشتري الآن',
		'hero_secondary_cta'       => 'اكتشفي التركيبة',
		'hero_image_id'            => 0,
		'product_id'               => 0,
		'product_descriptor'       => 'Formula 01 · Brightening + Radiance',
		'product_size_label'       => '١٥٠ ملل',
		'formula_niacinamide'      => 'Niacinamide 5%',
		'formula_extra'            => '',
		'origin_label'             => 'صنع في السعودية',
		'trust_1_title'            => 'صنع في السعودية',
		'trust_1_text'             => 'Made in Saudi Arabia',
		'trust_2_title'            => '١٥٠ ملل',
		'trust_2_text'             => 'Facial Toner',
		'trust_3_title'            => 'دفع آمن وموثوق',
		'trust_3_text'             => 'اختاري وسيلة الدفع المتاحة لك بأمان',
		'trust_4_title'            => 'توصيل موثوق',
		'trust_4_text'             => 'حسب عنوان التسليم',
		'trust_5_title'            => 'دعم مباشر',
		'trust_5_text'             => 'واتساب وبريد رسمي',
		'why_headline'             => 'لماذا EVELIA',
		'why_intro'                => 'عناية سعودية من تبوك، مبنية حول مستحضر واحد يُقدَّم بهدوء: تركيبة واضحة، طقس يومي رقيق، وثقة يمكن التحقق منها.',
		'why_1_title'              => 'بساطة مقصودة',
		'why_1_text'               => 'مستحضر واحد يكتمل حوله الروتين. لا تشتيت، ولا وعود زائدة — فقط عناية تُفهم من أول نظرة.',
		'why_2_title'              => 'صنع في السعودية',
		'why_2_text'               => 'من تبوك إلى بابك. الأصل معلن، والمتجر موثّق عبر المركز السعودي للأعمال.',
		'why_3_title'              => 'وضوح يليق بالعناية',
		'why_3_text'               => 'نشارك ما نؤكده: Formula 01، Niacinamide 5٪، ١٥٠ ملل. وما لا نؤكده لا نعرضه.',
		'why_4_title'              => 'طقس يومي رقيق',
		'why_4_text'               => 'لحظة قصيرة بعد التنظيف، قبل بقية خطواتك. عناية هادئة تُرافق الإشراق لا تُجهد البشرة بادعاءات.',
		'benefits_headline'        => 'ما يقدّمه التونر',
		'benefit_1_title'          => 'إشراق ونضارة',
		'benefit_1_text'           => 'Formula 01 لإشراقة البشرة ونضارتها، كما هو مدوّن على هوية المنتج.',
		'benefit_2_title'          => 'نياسيناميد ٥٪',
		'benefit_2_text'           => 'مكوّن مؤكد في التركيبة: Niacinamide 5٪.',
		'benefit_3_title'          => 'استخدام يومي هادئ',
		'benefit_3_text'           => 'خطوة خفيفة يمكن إدخالها في روتين الصباح والمساء وفق تعليمات العبوة.',
		'story_headline'           => 'قصة EVELIA',
		'story_text'               => 'EVELIA علامة عناية سعودية من تبوك. نبدأ بتونر الوجه — Brightening + Radiance — ونقدّمه كما يستحق: بنور هادئ، وتركيبة واضحة، وثقة يمكن التحقق منها.',
		'how_to_headline'          => 'طريقة الاستخدام',
		'how_to_text'              => 'بعد تنظيف البشرة، ضعي كمية مناسبة من التونر على الوجه بلطف، ثم أكملي روتين العناية المعتاد. اتبعي دائماً التعليمات المدوّنة على العبوة.',
		'faq_headline'             => 'الأسئلة الشائعة',
		'cta_headline'             => 'جاهزة لاكتشاف EVELIA؟',
		'cta_text'                 => 'اكتشفي التونر بوضوح: التركيبة، الحجم، والأصل. ثم أتمي طلبك بهدوء.',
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
		'show_formula_marquee'     => '1',
		'show_commerce_trust'      => '1',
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
			'g' => 'المنتج',
			'q' => 'ما هو منتج EVELIA؟',
			'a' => 'تونر الوجه EVELIA Facial Toner — Formula 01 لإشراق ونضارة البشرة، بحجم ١٥٠ ملل، مصنوع في المملكة العربية السعودية.',
		),
		array(
			'g' => 'المنتج',
			'q' => 'ما المكوّن المؤكد في التركيبة؟',
			'a' => 'Niacinamide 5٪. لا نعرض مكوّنات أو نتائج غير مؤكدة على المتجر.',
		),
		array(
			'g' => 'المنتج',
			'q' => 'أين يُصنع التونر؟',
			'a' => 'صُنع في المملكة العربية السعودية. EVELIA علامة من تبوك.',
		),
		array(
			'g' => 'الاستخدام',
			'q' => 'كيف أستخدم التونر؟',
			'a' => 'بعد تنظيف البشرة، ضعي كمية مناسبة على الوجه بلطف ثم أكملي روتينك. راجعي تعليمات العبوة دائماً.',
		),
		array(
			'g' => 'الاستخدام',
			'q' => 'كيف يُحفظ المنتج؟',
			'a' => 'يُحفظ وفقاً لتعليمات العبوة، بعيداً عن الحرارة المفرطة وأشعة الشمس المباشرة.',
		),
		array(
			'g' => 'الطلب',
			'q' => 'كيف أتمّم الطلب؟',
			'a' => 'اختاري التونر، حددي الكمية، ثم أضيفيه إلى السلة أو اضغطي اشتري الآن للانتقال مباشرة إلى إتمام الطلب.',
		),
		array(
			'g' => 'الطلب',
			'q' => 'هل يظهر السعر النهائي قبل التأكيد؟',
			'a' => 'نعم. السعر النهائي واضح في السلة وصفحة إتمام الطلب قبل تأكيد الطلب.',
		),
		array(
			'g' => 'الشحن',
			'q' => 'كيف تُحسب تكلفة الشحن؟',
			'a' => 'تظهر خيارات وتكلفة الشحن المناسبة تلقائياً حسب عنوان التسليم عند إتمام الطلب.',
		),
		array(
			'g' => 'الشحن',
			'q' => 'متى يصبح الشحن مجانياً؟',
			'a' => 'عند استيفاء حد الشحن المجاني المعتمد في المتجر. يظهر المتبقي داخل السلة إن وُجد هذا الخيار.',
		),
		array(
			'g' => 'الدفع',
			'q' => 'ما وسائل الدفع المتاحة؟',
			'a' => 'اختاري وسيلة الدفع المتاحة لك بأمان عند إتمام الطلب. تظهر الوسائل المفعّلة فقط.',
		),
		array(
			'g' => 'الاسترجاع',
			'q' => 'كيف أطلب استرجاعاً؟',
			'a' => 'تواصلي معنا عبر البريد support@eveliaskincare.com أو واتساب 0507952526 مع رقم الطلب. يُدار الاسترجاع وفق سياسة المتجر المعتمدة.',
		),
		array(
			'g' => 'الحساب',
			'q' => 'كيف أتابع طلباتي؟',
			'a' => 'من صفحة حسابي بعد تسجيل الدخول يمكنكِ رؤية الطلبات والعناوين وتفاصيل الحساب.',
		),
		array(
			'g' => 'التواصل',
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
		'product_display_name',
		'product_short_copy',
		'top_marquee',
		'top_marquee_separator',
		'top_marquee_speed',
		'formula_marquee',
		'formula_marquee_separator',
		'formula_marquee_speed',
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
		'top_marquee_motion',
		'formula_marquee_motion',
		'show_formula_marquee',
		'show_commerce_trust',
	);

	foreach ( $text_keys as $key ) {
		$value = isset( $input[ $key ] ) ? $input[ $key ] : ( $defaults[ $key ] ?? '' );
		if ( in_array( $key, array( 'why_intro', 'story_text', 'how_to_text', 'cta_text', 'footer_about', 'formula_extra', 'why_1_text', 'why_2_text', 'why_3_text', 'why_4_text', 'benefit_1_text', 'benefit_2_text', 'benefit_3_text', 'product_short_copy', 'top_marquee', 'formula_marquee' ), true ) ) {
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
	$clean['top_marquee_speed']     = isset( $input['top_marquee_speed'] ) ? max( 12, min( 60, absint( $input['top_marquee_speed'] ) ) ) : 28;
	$clean['formula_marquee_speed'] = isset( $input['formula_marquee_speed'] ) ? max( 12, min( 80, absint( $input['formula_marquee_speed'] ) ) ) : 36;
	$clean['_version'] = 210;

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
			$g = isset( $row['g'] ) ? sanitize_text_field( $row['g'] ) : '';
			if ( '' === $q && '' === $a ) {
				continue;
			}
			$faqs[] = array(
				'g' => $g,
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

/**
 * Homepage section order used by front-page and index.
 *
 * @return string[]
 */
function evelia_home_parts() {
	return array(
		'hero',
		'trust',
		'featured',
		'why',
		'benefits',
		'story',
		'formula',
		'formula-marquee',
		'how-to',
		'faq',
		'reviews',
		'commerce-trust',
		'cta',
	);
}

/**
 * True when the current page body has real text (not empty Gutenberg husk).
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function evelia_page_has_copy( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$raw     = get_post_field( 'post_content', $post_id );
	$text    = trim( wp_strip_all_tags( (string) $raw ) );
	return '' !== $text;
}
