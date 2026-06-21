/**
 * Zulf e Raaz - Main JavaScript
 */
(function () {
	'use strict';

	const $ = (sel, ctx = document) => ctx.querySelector(sel);
	const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

	function zerResetBlockingUI() {
		document.body.style.overflow = '';
		document.body.style.pointerEvents = '';
		const nav = $('#zer-nav');
		if (nav) {
			nav.classList.remove('is-open');
		}
		const toggle = $('#zer-mobile-toggle');
		if (toggle) {
			toggle.setAttribute('aria-expanded', 'false');
		}
		$$('.zer-popup-overlay').forEach(overlay => {
			overlay.hidden = true;
			overlay.classList.remove('is-active');
		});
	}

	zerResetBlockingUI();
	document.addEventListener('DOMContentLoaded', zerResetBlockingUI);
	window.addEventListener('pageshow', zerResetBlockingUI);
	window.addEventListener('resize', () => {
		if (window.innerWidth >= 768) {
			zerResetBlockingUI();
		}
	});

	// Sticky header
	const header = $('#zer-header');
	if (header) {
		window.addEventListener('scroll', () => {
			header.classList.toggle('scrolled', window.scrollY > 50);
		}, { passive: true });
	}

	// Mobile menu — mobile only
	const mobileToggle = $('#zer-mobile-toggle');
	const nav = $('#zer-nav');
	if (mobileToggle && nav) {
		nav.classList.remove('is-open');
		document.body.style.overflow = '';

		mobileToggle.addEventListener('click', () => {
			const open = nav.classList.toggle('is-open');
			mobileToggle.setAttribute('aria-expanded', open);
			document.body.style.overflow = open ? 'hidden' : '';
		});
		nav.querySelectorAll('a').forEach(link => {
			link.addEventListener('click', () => {
				nav.classList.remove('is-open');
				mobileToggle.setAttribute('aria-expanded', 'false');
				document.body.style.overflow = '';
			});
		});
	}

	// Search toggle
	const searchToggle = $('.zer-search-toggle');
	const searchBar = $('#zer-search-bar');
	if (searchToggle && searchBar) {
		searchToggle.addEventListener('click', () => {
			const hidden = searchBar.hasAttribute('hidden');
			if (hidden) {
				searchBar.removeAttribute('hidden');
				searchBar.querySelector('input')?.focus();
			} else {
				searchBar.setAttribute('hidden', '');
			}
		});
	}

	// FAQ accordion
	$$('.zer-faq-question').forEach(btn => {
		btn.addEventListener('click', () => {
			const expanded = btn.getAttribute('aria-expanded') === 'true';
			const answer = btn.nextElementSibling;
			btn.setAttribute('aria-expanded', !expanded);
			if (answer) {
				answer.hidden = expanded;
			}
		});
	});

	function zerOpenModal(modal) {
		if (modal) {
			modal.removeAttribute('hidden');
			modal.classList.add('is-active');
			document.body.style.overflow = 'hidden';
		}
	}

	function zerCloseModal(modal) {
		if (modal) {
			modal.setAttribute('hidden', '');
			modal.classList.remove('is-active');
			document.body.style.overflow = '';
		}
	}

	window.zerOpenModal = zerOpenModal;
	window.zerCloseModal = zerCloseModal;

	// AJAX helper
	window.zerAjax = function (action, data = {}) {
		const formData = new FormData();
		formData.append('action', action);
		formData.append('nonce', zerData.nonce);
		Object.entries(data).forEach(([k, v]) => formData.append(k, v));
		return fetch(zerData.ajaxUrl, { method: 'POST', body: formData }).then(r => r.json());
	};

	// Wishlist
	document.addEventListener('click', e => {
		const btn = e.target.closest('.zer-wishlist-btn');
		if (!btn) return;
		e.preventDefault();
		const id = btn.dataset.productId;
		if (!id) return;

		zerAjax('zer_wishlist_toggle', { product_id: id }).then(res => {
			if (res.success) {
				btn.classList.toggle('is-active', res.data.action === 'added');
				const countEl = $('.zer-wishlist-count');
				if (countEl) countEl.textContent = res.data.count;
				if (res.data.cookie) {
					document.cookie = `zer_wishlist=${encodeURIComponent(res.data.cookie)};path=/;max-age=31536000`;
				}
			}
		});
	});

	// Compare
	document.addEventListener('click', e => {
		const btn = e.target.closest('.zer-compare-btn');
		if (!btn) return;
		e.preventDefault();
		zerAjax('zer_compare_toggle', { product_id: btn.dataset.productId }).then(res => {
			if (res.success && res.data.cookie) {
				document.cookie = `zer_compare=${encodeURIComponent(res.data.cookie)};path=/;max-age=86400`;
				btn.classList.toggle('is-active', res.data.action === 'added');
			}
		});
	});

	// Quick view
	document.addEventListener('click', e => {
		const btn = e.target.closest('.zer-quick-view-btn');
		if (!btn) return;
		e.preventDefault();
		const modal = $('#zer-quick-view-modal');
		const content = $('#zer-quick-view-content');
		if (!modal || !content) return;

		zerAjax('zer_quick_view', { product_id: btn.dataset.productId }).then(res => {
			if (res.success) {
				content.innerHTML = res.data.html;
				zerOpenModal(modal);
			}
		});
	});

	// Buy now
	document.addEventListener('click', e => {
		const btn = e.target.closest('.zer-buy-now');
		if (!btn) return;
		e.preventDefault();
		btn.disabled = true;
		zerAjax('zer_buy_now', {
			product_id: btn.dataset.productId,
			quantity: 1
		}).then(res => {
			if (res.success && res.data.redirect) {
				window.location.href = res.data.redirect;
			} else {
				btn.disabled = false;
			}
		});
	});

	// Popup close
	document.addEventListener('click', e => {
		if (e.target.closest('.zer-popup-close') || e.target.classList.contains('zer-popup-overlay')) {
			const overlay = e.target.closest('.zer-popup-overlay') || e.target.closest('.zer-popup-close')?.closest('.zer-popup-overlay');
			if (overlay) zerCloseModal(overlay);
		}
	});

	// Ingredient modal — inject modal on demand
	document.addEventListener('click', e => {
		const card = e.target.closest('.zer-ingredient-card');
		if (!card) return;
		let modal = $('#zer-ingredient-modal');
		if (!modal) {
			modal = document.createElement('div');
			modal.id = 'zer-ingredient-modal';
			modal.className = 'zer-popup-overlay';
			modal.hidden = true;
			modal.innerHTML = '<div class="zer-popup zer-popup-ingredient" role="dialog" aria-modal="true"><button class="zer-popup-close" aria-label="Close">×</button><div id="zer-ingredient-modal-content"></div></div>';
			document.body.appendChild(modal);
			modal.querySelector('.zer-popup-close').addEventListener('click', () => zerCloseModal(modal));
		}
		const data = JSON.parse(card.dataset.ingredient);
		const content = $('#zer-ingredient-modal-content', modal);
		if (!content) return;
		content.innerHTML = `
			<div class="zer-ingredient-modal-inner">
				<span class="zer-ingredient-icon" style="font-size:64px">${data.icon || '🌿'}</span>
				<h3>${data.name}</h3>
				<p>${data.desc}</p>
			</div>`;
		zerOpenModal(modal);
	});

	// Intersection observer for animations
	const observer = new IntersectionObserver(entries => {
		entries.forEach(entry => {
			if (entry.isIntersecting) {
				entry.target.classList.add('is-visible');
			}
		});
	}, { threshold: 0.2 });

	$$('.zer-step, .zer-benefit-card').forEach(el => observer.observe(el));

})();
