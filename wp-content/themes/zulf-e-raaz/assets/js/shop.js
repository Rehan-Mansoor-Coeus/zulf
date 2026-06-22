/**
 * Zulf e Raaz - Shop Page JavaScript
 */
(function () {
	'use strict';

	const $$ = (sel) => [...document.querySelectorAll(sel)];

	// Shop page AJAX filters
	const filters = document.getElementById('zer-shop-filters');
	const products = document.querySelector('.products');

	if (filters && products) {
		filters.addEventListener('click', e => {
			const btn = e.target.closest('.zer-filter-btn');
			if (!btn) return;
			$$('.zer-filter-btn', filters).forEach(b => b.classList.remove('active'));
			btn.classList.add('active');

			products.style.opacity = '0.5';
			window.zerAjax('zer_filter_products', { category: btn.dataset.category }).then(res => {
				if (res.success) {
					products.innerHTML = res.data.html;
				}
				products.style.opacity = '1';
			});
		});
	}

})();
