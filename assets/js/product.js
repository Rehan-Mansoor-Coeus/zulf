/**
 * Zulf e Raaz - Product Page JavaScript
 */
(function () {
	'use strict';

	const $ = (sel) => document.querySelector(sel);

	// Sticky add to cart
	const summary = $('.zer-product-summary');
	const stickyAtc = $('#zer-sticky-atc');
	if (summary && stickyAtc) {
		const obs = new IntersectionObserver(([entry]) => {
			stickyAtc.classList.toggle('is-visible', !entry.isIntersecting);
			stickyAtc.hidden = entry.isIntersecting;
		}, { threshold: 0 });
		obs.observe(summary);
	}

	// Sticky add button
	const stickyBtn = $('.zer-sticky-add-btn');
	if (stickyBtn) {
		stickyBtn.addEventListener('click', () => {
			const mainBtn = $('.single_add_to_cart_button');
			if (mainBtn) mainBtn.click();
		});
	}

	// Product gallery zoom enhancement
	const gallery = $('.woocommerce-product-gallery');
	if (gallery) {
		gallery.addEventListener('click', e => {
			const img = e.target.closest('.woocommerce-product-gallery__image img');
			if (img && !gallery.classList.contains('flex-active')) {
				img.style.cursor = 'zoom-in';
			}
		});
	}

})();
