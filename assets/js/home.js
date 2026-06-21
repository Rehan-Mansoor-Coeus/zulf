/**
 * Zulf e Raaz - Homepage JavaScript
 */
(function () {
	'use strict';

	const $ = (sel, ctx = document) => ctx.querySelector(sel);
	const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

	// Before/After slider
	const baRange = $('.zer-ba-range');
	const baAfter = $('.zer-ba-after');
	const baHandle = $('.zer-ba-handle');
	if (baRange && baAfter) {
		const update = (val) => {
			baAfter.style.clipPath = `inset(0 0 0 ${val}%)`;
			if (baHandle) baHandle.style.left = `${val}%`;
		};
		baRange.addEventListener('input', e => update(e.target.value));
		update(50);
	}

	// Product collection AJAX filter
	const filters = $('#zer-collection-filters');
	const grid = $('#zer-collection-grid');
	const loading = $('#zer-collection-loading');

	if (filters && grid) {
		filters.addEventListener('click', e => {
			const btn = e.target.closest('.zer-filter-btn');
			if (!btn) return;
			$$('.zer-filter-btn', filters).forEach(b => b.classList.remove('active'));
			btn.classList.add('active');

			if (loading) loading.removeAttribute('hidden');
			grid.style.opacity = '0.5';

			window.zerAjax('zer_filter_products', { category: btn.dataset.category }).then(res => {
				if (res.success) {
					grid.innerHTML = res.data.html;
				}
				if (loading) loading.setAttribute('hidden', '');
				grid.style.opacity = '1';
			}).catch(() => {
				if (loading) loading.setAttribute('hidden', '');
				grid.style.opacity = '1';
			});
		});
	}

	// Sticky bestseller CTA
	const bestseller = $('#zer-bestseller');
	const stickyBestseller = $('#zer-sticky-bestseller');
	if (bestseller && stickyBestseller) {
		const obs = new IntersectionObserver(([entry]) => {
			stickyBestseller.hidden = entry.isIntersecting;
			stickyBestseller.classList.toggle('is-visible', !entry.isIntersecting);
		}, { threshold: 0 });
		obs.observe(bestseller);
	}

	// Video carousel
	const videoCarousel = $('#zer-video-carousel');
	if (videoCarousel) {
		const track = $('.zer-video-track', videoCarousel);
		const prev = $('.zer-carousel-prev', videoCarousel);
		const next = $('.zer-carousel-next', videoCarousel);
		if (track && prev && next) {
			prev.addEventListener('click', () => track.scrollBy({ left: -300, behavior: 'smooth' }));
			next.addEventListener('click', () => track.scrollBy({ left: 300, behavior: 'smooth' }));
		}
	}

})();
