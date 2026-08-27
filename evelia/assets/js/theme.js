/**
 * EVELIA front-end behaviour.
 * Mini-cart and mobile menu NEVER auto-open.
 */
(function () {
	'use strict';

	function qs(sel, ctx) {
		return (ctx || document).querySelector(sel);
	}
	function qsa(sel, ctx) {
		return Array.prototype.slice.call((ctx || document).querySelectorAll(sel));
	}

	function lock(on) {
		document.body.classList.toggle('evelia-lock', !!on);
	}

	function initDisclosure(rootSel, openSel, closeSel) {
		var root = qs(rootSel);
		if (!root) {
			return;
		}
		function close() {
			root.hidden = true;
			lock(false);
			qsa(openSel).forEach(function (btn) {
				btn.setAttribute('aria-expanded', 'false');
			});
		}
		function open(e) {
			if (e) {
				e.preventDefault();
			}
			root.hidden = false;
			lock(true);
			qsa(openSel).forEach(function (btn) {
				btn.setAttribute('aria-expanded', 'true');
			});
		}
		close();
		qsa(openSel).forEach(function (btn) {
			btn.addEventListener('click', open);
		});
		qsa(closeSel, root).forEach(function (btn) {
			btn.addEventListener('click', close);
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') {
				close();
			}
		});
		return { open: open, close: close };
	}

	function initGallery() {
		qsa('[data-evelia-gallery]').forEach(function (gallery) {
			var main = qs('img', qs('.evelia-featured__stage', gallery) || gallery);
			qsa('[data-evelia-thumb]', gallery).forEach(function (btn) {
				btn.addEventListener('click', function () {
					var src = btn.getAttribute('data-evelia-thumb');
					if (main && src) {
						main.src = src;
						main.removeAttribute('srcset');
					}
					qsa('[data-evelia-thumb]', gallery).forEach(function (b) {
						b.classList.toggle('is-active', b === btn);
					});
				});
			});
		});
	}

	function initQuantity() {
		qsa('.quantity').forEach(function (wrap) {
			if (wrap.dataset.eveliaStepped) {
				return;
			}
			var input = qs('input.qty', wrap);
			if (!input) {
				return;
			}
			wrap.dataset.eveliaStepped = '1';
			var minus = document.createElement('button');
			minus.type = 'button';
			minus.className = 'evelia-qty-btn';
			minus.setAttribute('aria-label', 'تقليل');
			minus.textContent = '−';
			var plus = document.createElement('button');
			plus.type = 'button';
			plus.className = 'evelia-qty-btn';
			plus.setAttribute('aria-label', 'زيادة');
			plus.textContent = '+';
			wrap.insertBefore(minus, input);
			wrap.appendChild(plus);
			function step(dir) {
				var min = parseFloat(input.min) || 1;
				var max = input.max ? parseFloat(input.max) : Infinity;
				var val = parseFloat(input.value) || min;
				val = Math.min(max, Math.max(min, val + dir));
				input.value = String(val);
				input.dispatchEvent(new Event('change', { bubbles: true }));
			}
			minus.addEventListener('click', function () { step(-1); });
			plus.addEventListener('click', function () { step(1); });
		});
	}

	initDisclosure('[data-evelia-mobile-nav]', '[data-evelia-open-menu]', '[data-evelia-close-menu]');
	initDisclosure('[data-evelia-mini-cart]', '[data-evelia-mini-cart-open]', '[data-evelia-mini-cart-close]');
	initGallery();
	initQuantity();

	window.addEventListener('pageshow', function () {
		qsa('[data-evelia-mini-cart], [data-evelia-mobile-nav]').forEach(function (el) {
			el.hidden = true;
		});
		lock(false);
	});

	if (window.jQuery) {
		window.jQuery(document.body).on('updated_wc_div wc_fragments_refreshed', initQuantity);
	}
})();
