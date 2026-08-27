(function ($) {
	'use strict';
	$(function () {
		$('.evelia-admin-tabs a').on('click', function (e) {
			e.preventDefault();
			var id = $(this).attr('href');
			$('.evelia-admin-tabs a').removeClass('nav-tab-active');
			$(this).addClass('nav-tab-active');
			$('.evelia-tab').removeClass('is-active');
			$(id).addClass('is-active');
		});

		$('#evelia-hero-upload').on('click', function (e) {
			e.preventDefault();
			var frame = wp.media({
				title: 'EVELIA',
				multiple: false
			});
			frame.on('select', function () {
				var att = frame.state().get('selection').first().toJSON();
				$('#hero_image_id').val(att.id);
				$('#evelia-hero-preview').attr('src', att.url).show();
			});
			frame.open();
		});

		$('#evelia-hero-remove').on('click', function (e) {
			e.preventDefault();
			$('#hero_image_id').val('0');
			$('#evelia-hero-preview').hide();
		});

		$('#evelia-faq-add').on('click', function (e) {
			e.preventDefault();
			var i = $('#evelia-faq-rows tr').length;
			var row = '<tr><td><input class="widefat" type="text" name="evelia_settings[faqs][' + i + '][g]"></td><td><input class="widefat" type="text" name="evelia_settings[faqs][' + i + '][q]"></td><td><textarea class="widefat" rows="3" name="evelia_settings[faqs][' + i + '][a]"></textarea></td><td><button type="button" class="button evelia-faq-remove">حذف</button></td></tr>';
			$('#evelia-faq-rows').append(row);
		});

		$(document).on('click', '.evelia-faq-remove', function (e) {
			e.preventDefault();
			$(this).closest('tr').remove();
		});
	});
})(jQuery);
