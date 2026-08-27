<?php
/**
 * Appearance → EVELIA Settings
 *
 * @package Evelia
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the settings page.
 */
function evelia_register_settings_page() {
	add_theme_page(
		__( 'إعدادات EVELIA', 'evelia' ),
		__( 'EVELIA Settings', 'evelia' ),
		'edit_theme_options',
		'evelia-settings',
		'evelia_render_settings_page'
	);
}
add_action( 'admin_menu', 'evelia_register_settings_page' );

/**
 * Register the option.
 */
function evelia_register_setting() {
	register_setting(
		'evelia_settings_group',
		'evelia_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'evelia_sanitize_settings',
			'default'           => evelia_default_settings(),
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 'evelia_register_setting' );

/**
 * Field helper.
 *
 * @param string $key   Key.
 * @param string $label Label.
 * @param string $type  text|textarea|checkbox|email.
 * @param string $help  Help.
 */
function evelia_settings_field( $key, $label, $type = 'text', $help = '' ) {
	$value = evelia_get_option( $key );
	$name  = 'evelia_settings[' . $key . ']';
	echo '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
	if ( 'textarea' === $type ) {
		printf(
			'<textarea class="large-text" rows="4" id="%1$s" name="%2$s">%3$s</textarea>',
			esc_attr( $key ),
			esc_attr( $name ),
			esc_textarea( (string) $value )
		);
	} elseif ( 'checkbox' === $type ) {
		printf(
			'<label><input type="hidden" name="%1$s" value="0"><input type="checkbox" id="%2$s" name="%1$s" value="1" %3$s> %4$s</label>',
			esc_attr( $name ),
			esc_attr( $key ),
			checked( '1', (string) $value, false ),
			esc_html( $help ? $help : $label )
		);
		$help = '';
	} else {
		$input_type = 'email' === $type ? 'email' : 'text';
		printf(
			'<input class="regular-text" type="%1$s" id="%2$s" name="%3$s" value="%4$s">',
			esc_attr( $input_type ),
			esc_attr( $key ),
			esc_attr( $name ),
			esc_attr( (string) $value )
		);
	}
	if ( $help && 'checkbox' !== $type ) {
		echo '<p class="description">' . esc_html( $help ) . '</p>';
	}
	echo '</td></tr>';
}

/**
 * Render the settings screen.
 */
function evelia_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$products = array();
	if ( function_exists( 'wc_get_products' ) ) {
		$products = wc_get_products(
			array(
				'limit'  => 50,
				'status' => 'publish',
			)
		);
	}

	$faqs     = evelia_get_option( 'faqs' );
	$hero_id  = absint( evelia_get_option( 'hero_image_id' ) );
	$hero_src = $hero_id ? wp_get_attachment_image_url( $hero_id, 'medium' ) : '';
	?>
	<div class="wrap evelia-admin">
		<h1><?php esc_html_e( 'إعدادات EVELIA', 'evelia' ); ?></h1>
		<p><?php esc_html_e( 'السعر والمخزون والشحن والدفع تُدار من WooCommerce فقط. هذه اللوحة للنصوص والعرض.', 'evelia' ); ?></p>

		<form method="post" action="options.php">
			<?php settings_fields( 'evelia_settings_group' ); ?>

			<h2 class="nav-tab-wrapper evelia-admin-tabs">
				<a href="#evelia-tab-brand" class="nav-tab nav-tab-active"><?php esc_html_e( 'الهوية والتواصل', 'evelia' ); ?></a>
				<a href="#evelia-tab-marquees" class="nav-tab"><?php esc_html_e( 'الأشرطة', 'evelia' ); ?></a>
				<a href="#evelia-tab-home" class="nav-tab"><?php esc_html_e( 'الصفحة الرئيسية', 'evelia' ); ?></a>
				<a href="#evelia-tab-faq" class="nav-tab"><?php esc_html_e( 'الأسئلة', 'evelia' ); ?></a>
				<a href="#evelia-tab-sections" class="nav-tab"><?php esc_html_e( 'إظهار الأقسام', 'evelia' ); ?></a>
			</h2>

			<div id="evelia-tab-brand" class="evelia-tab is-active">
				<table class="form-table" role="presentation">
					<?php
					evelia_settings_field( 'email', __( 'البريد', 'evelia' ), 'email' );
					evelia_settings_field( 'whatsapp', __( 'واتساب', 'evelia' ), 'text', '0507952526' );
					evelia_settings_field( 'instagram', __( 'Instagram', 'evelia' ), 'text', '@eveliaskincare' );
					evelia_settings_field( 'tiktok', __( 'TikTok', 'evelia' ), 'text', '@eveliaskincare' );
					evelia_settings_field( 'snapchat', __( 'Snapchat', 'evelia' ), 'text', 'eveliaskin' );
					evelia_settings_field( 'location', __( 'الموقع', 'evelia' ) );
					evelia_settings_field( 'footer_about', __( 'نبذة التذييل', 'evelia' ), 'textarea' );
					evelia_settings_field( 'product_display_name', __( 'اسم المنتج المعروض', 'evelia' ), 'text', __( 'EVELIA FACIAL TONER', 'evelia' ) );
					evelia_settings_field( 'product_short_copy', __( 'وصف قصير آمن للواجهة', 'evelia' ), 'textarea' );
					?>
					<tr>
						<th><?php esc_html_e( 'المنتج الرئيسي', 'evelia' ); ?></th>
						<td>
							<select name="evelia_settings[product_id]">
								<option value="0"><?php esc_html_e( 'أول منتج منشور تلقائياً', 'evelia' ); ?></option>
								<?php foreach ( $products as $product ) : ?>
									<option value="<?php echo esc_attr( (string) $product->get_id() ); ?>" <?php selected( absint( evelia_get_option( 'product_id' ) ), $product->get_id() ); ?>>
										<?php echo esc_html( $product->get_name() ); ?>
									</option>
								<?php endforeach; ?>
							</select>
							<p class="description"><?php esc_html_e( 'الاسم والسعر والمخزون والصور من WooCommerce.', 'evelia' ); ?></p>
						</td>
					</tr>
				</table>
			</div>

			<div id="evelia-tab-marquees" class="evelia-tab">
				<table class="form-table" role="presentation">
					<?php
					evelia_settings_field( 'top_marquee_motion', __( 'حركة الشريط العلوي', 'evelia' ), 'checkbox', __( 'تشغيل الحركة المستمرة (يُوقف تلقائياً عند تقليل الحركة في النظام)', 'evelia' ) );
					evelia_settings_field( 'top_marquee_speed', __( 'سرعة الشريط العلوي (ثانية للدورة)', 'evelia' ), 'text', __( 'بين 12 و60. الافتراضي 28.', 'evelia' ) );
					evelia_settings_field( 'top_marquee_separator', __( 'فاصل الشريط العلوي', 'evelia' ) );
					evelia_settings_field( 'top_marquee', __( 'نصوص الشريط العلوي (سطر لكل عنصر)', 'evelia' ), 'textarea', __( 'الرموز {free_shipping} و {payments} تُستبدل من إعدادات المتجر الفعلية.', 'evelia' ) );
					evelia_settings_field( 'formula_marquee_motion', __( 'حركة شريط التركيبة', 'evelia' ), 'checkbox', __( 'تشغيل الحركة المستمرة', 'evelia' ) );
					evelia_settings_field( 'formula_marquee_speed', __( 'سرعة شريط التركيبة (ثانية)', 'evelia' ), 'text', __( 'بين 12 و80. الافتراضي 36.', 'evelia' ) );
					evelia_settings_field( 'formula_marquee_separator', __( 'فاصل شريط التركيبة', 'evelia' ), 'text', '✿' );
					evelia_settings_field( 'formula_marquee', __( 'نصوص شريط التركيبة (سطر لكل عنصر)', 'evelia' ), 'textarea' );
					?>
				</table>
			</div>

			<div id="evelia-tab-home" class="evelia-tab">
				<table class="form-table" role="presentation">
					<?php
					evelia_settings_field( 'hero_kicker', __( 'سطر الهوية أعلى البطل', 'evelia' ) );
					evelia_settings_field( 'hero_headline', __( 'عنوان البطل', 'evelia' ) );
					evelia_settings_field( 'hero_subheadline', __( 'وصف البطل', 'evelia' ), 'textarea' );
					evelia_settings_field( 'hero_primary_cta', __( 'زر البطل الرئيسي', 'evelia' ) );
					evelia_settings_field( 'hero_secondary_cta', __( 'زر البطل الثانوي', 'evelia' ) );
					evelia_settings_field( 'product_descriptor', __( 'وصف المنتج المختصر', 'evelia' ) );
					evelia_settings_field( 'product_size_label', __( 'الحجم', 'evelia' ) );
					evelia_settings_field( 'formula_niacinamide', __( 'المكوّن المؤكد', 'evelia' ) );
					evelia_settings_field( 'formula_extra', __( 'بيانات تركيبة إضافية (اختياري)', 'evelia' ), 'textarea', __( 'لا تضيفي ادعاءات غير مؤكدة.', 'evelia' ) );
					evelia_settings_field( 'origin_label', __( 'الأصل', 'evelia' ) );
					evelia_settings_field( 'why_headline', __( 'عنوان لماذا EVELIA', 'evelia' ) );
					evelia_settings_field( 'why_intro', __( 'مقدمة لماذا EVELIA', 'evelia' ), 'textarea' );
					evelia_settings_field( 'why_1_title', __( 'لماذا ١ — عنوان', 'evelia' ) );
					evelia_settings_field( 'why_1_text', __( 'لماذا ١ — نص', 'evelia' ), 'textarea' );
					evelia_settings_field( 'why_2_title', __( 'لماذا ٢ — عنوان', 'evelia' ) );
					evelia_settings_field( 'why_2_text', __( 'لماذا ٢ — نص', 'evelia' ), 'textarea' );
					evelia_settings_field( 'why_3_title', __( 'لماذا ٣ — عنوان', 'evelia' ) );
					evelia_settings_field( 'why_3_text', __( 'لماذا ٣ — نص', 'evelia' ), 'textarea' );
					evelia_settings_field( 'why_4_title', __( 'لماذا ٤ — عنوان', 'evelia' ) );
					evelia_settings_field( 'why_4_text', __( 'لماذا ٤ — نص', 'evelia' ), 'textarea' );
					evelia_settings_field( 'benefits_headline', __( 'عنوان الفوائد', 'evelia' ) );
					evelia_settings_field( 'benefit_1_title', __( 'فائدة ١ — عنوان', 'evelia' ) );
					evelia_settings_field( 'benefit_1_text', __( 'فائدة ١ — نص', 'evelia' ), 'textarea' );
					evelia_settings_field( 'benefit_2_title', __( 'فائدة ٢ — عنوان', 'evelia' ) );
					evelia_settings_field( 'benefit_2_text', __( 'فائدة ٢ — نص', 'evelia' ), 'textarea' );
					evelia_settings_field( 'benefit_3_title', __( 'فائدة ٣ — عنوان', 'evelia' ) );
					evelia_settings_field( 'benefit_3_text', __( 'فائدة ٣ — نص', 'evelia' ), 'textarea' );
					evelia_settings_field( 'story_headline', __( 'عنوان القصة', 'evelia' ) );
					evelia_settings_field( 'story_text', __( 'نص القصة', 'evelia' ), 'textarea' );
					evelia_settings_field( 'how_to_headline', __( 'عنوان طريقة الاستخدام', 'evelia' ) );
					evelia_settings_field( 'how_to_text', __( 'طريقة الاستخدام', 'evelia' ), 'textarea' );
					evelia_settings_field( 'cta_headline', __( 'عنوان الدعوة النهائية', 'evelia' ) );
					evelia_settings_field( 'cta_text', __( 'نص الدعوة النهائية', 'evelia' ), 'textarea' );
					?>
					<tr>
						<th><?php esc_html_e( 'صورة البطل', 'evelia' ); ?></th>
						<td>
							<input type="hidden" id="hero_image_id" name="evelia_settings[hero_image_id]" value="<?php echo esc_attr( (string) $hero_id ); ?>">
							<p>
								<button type="button" class="button" id="evelia-hero-upload"><?php esc_html_e( 'اختيار صورة', 'evelia' ); ?></button>
								<button type="button" class="button" id="evelia-hero-remove"><?php esc_html_e( 'إزالة', 'evelia' ); ?></button>
							</p>
							<p class="description"><?php esc_html_e( 'إن تُركت فارغة تُستخدم صورة منتج WooCommerce.', 'evelia' ); ?></p>
							<p><img id="evelia-hero-preview" src="<?php echo esc_url( $hero_src ); ?>" alt="" style="max-width:240px;<?php echo $hero_src ? '' : 'display:none;'; ?>"></p>
						</td>
					</tr>
					<?php
					for ( $i = 1; $i <= 5; $i++ ) {
						evelia_settings_field( 'trust_' . $i . '_title', sprintf( __( 'شريط الثقة %d — عنوان', 'evelia' ), $i ) );
						evelia_settings_field( 'trust_' . $i . '_text', sprintf( __( 'شريط الثقة %d — نص', 'evelia' ), $i ) );
					}
					?>
				</table>
			</div>

			<div id="evelia-tab-faq" class="evelia-tab">
				<table class="form-table" role="presentation">
					<?php evelia_settings_field( 'faq_headline', __( 'عنوان الأسئلة', 'evelia' ) ); ?>
				</table>
				<table class="widefat evelia-faq-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'المجموعة', 'evelia' ); ?></th>
							<th><?php esc_html_e( 'السؤال', 'evelia' ); ?></th>
							<th><?php esc_html_e( 'الجواب', 'evelia' ); ?></th>
							<th></th>
						</tr>
					</thead>
					<tbody id="evelia-faq-rows">
						<?php foreach ( $faqs as $i => $faq ) : ?>
							<tr>
								<td><input class="widefat" type="text" name="evelia_settings[faqs][<?php echo esc_attr( (string) $i ); ?>][g]" value="<?php echo esc_attr( isset( $faq['g'] ) ? $faq['g'] : '' ); ?>"></td>
								<td><input class="widefat" type="text" name="evelia_settings[faqs][<?php echo esc_attr( (string) $i ); ?>][q]" value="<?php echo esc_attr( $faq['q'] ); ?>"></td>
								<td><textarea class="widefat" rows="3" name="evelia_settings[faqs][<?php echo esc_attr( (string) $i ); ?>][a]"><?php echo esc_textarea( $faq['a'] ); ?></textarea></td>
								<td><button type="button" class="button evelia-faq-remove"><?php esc_html_e( 'حذف', 'evelia' ); ?></button></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<p><button type="button" class="button" id="evelia-faq-add"><?php esc_html_e( 'إضافة سؤال', 'evelia' ); ?></button></p>
			</div>

			<div id="evelia-tab-sections" class="evelia-tab">
				<table class="form-table" role="presentation">
					<?php
					$sections = array(
						'show_hero'             => __( 'البطل', 'evelia' ),
						'show_trust'            => __( 'شريط الثقة', 'evelia' ),
						'show_featured'         => __( 'المنتج المميز', 'evelia' ),
						'show_why'              => __( 'لماذا EVELIA', 'evelia' ),
						'show_benefits'         => __( 'الفوائد', 'evelia' ),
						'show_story'            => __( 'القصة', 'evelia' ),
						'show_formula'          => __( 'التركيبة', 'evelia' ),
						'show_howto'            => __( 'طريقة الاستخدام', 'evelia' ),
						'show_faq'              => __( 'الأسئلة', 'evelia' ),
						'show_reviews'          => __( 'التقييمات الحقيقية', 'evelia' ),
						'show_commerce_trust'   => __( 'ثقة الشحن والدفع', 'evelia' ),
						'show_cta'              => __( 'الدعوة النهائية', 'evelia' ),
						'show_whatsapp'         => __( 'زر واتساب', 'evelia' ),
						'show_sticky_cta'       => __( 'شريط الشراء في الجوال (الرئيسية والمنتج فقط)', 'evelia' ),
					);
					foreach ( $sections as $key => $label ) {
						evelia_settings_field( $key, $label, 'checkbox', $label );
					}
					?>
				</table>
			</div>

			<?php submit_button( __( 'حفظ الإعدادات', 'evelia' ) ); ?>
		</form>
	</div>
	<?php
}
