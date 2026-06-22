/**
 * Zulf e Raaz - Product Page JavaScript
 */
(function () {
	'use strict';

	const $ = (sel) => document.querySelector(sel);

	// Ensure gallery is visible even if WooCommerce JS is slow or blocked.
	const gallery = $('.woocommerce-product-gallery');
	if (gallery) {
		gallery.style.opacity = '1';
	}

	// Sticky add to cart bar
	const summary = $('.zer-product-summary');
	const stickyAtc = $('#zer-sticky-atc');
	if (summary && stickyAtc) {
		const obs = new IntersectionObserver(([entry]) => {
			stickyAtc.classList.toggle('is-visible', !entry.isIntersecting);
			stickyAtc.hidden = entry.isIntersecting;
		}, { threshold: 0 });
		obs.observe(summary);
	}

	const stickyBtn = $('.zer-sticky-add-btn');
	if (stickyBtn) {
		stickyBtn.addEventListener('click', () => {
			const mainBtn = $('.single_add_to_cart_button');
			if (mainBtn) mainBtn.click();
		});
	}
})();
