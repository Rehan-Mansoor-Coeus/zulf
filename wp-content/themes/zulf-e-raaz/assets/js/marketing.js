/**
 * Zulf e Raaz - Marketing JavaScript
 */
(function () {
	'use strict';

	if (typeof zerMarketing === 'undefined') return;

	const $ = (sel) => document.querySelector(sel);

	// Countdown timer
	if (zerMarketing.countdown && zerMarketing.countdownEnd) {
		const end = new Date(zerMarketing.countdownEnd).getTime();
		const bar = $('#zer-countdown-bar');
		if (bar) {
			const tick = () => {
				const now = Date.now();
				const diff = end - now;
				if (diff <= 0) {
					bar.style.display = 'none';
					return;
				}
				const d = Math.floor(diff / 86400000);
				const h = Math.floor((diff % 86400000) / 3600000);
				const m = Math.floor((diff % 3600000) / 60000);
				const s = Math.floor((diff % 60000) / 1000);
				const pad = n => String(n).padStart(2, '0');
				const days = $('#zer-cd-days');
				const hours = $('#zer-cd-hours');
				const mins = $('#zer-cd-mins');
				const secs = $('#zer-cd-secs');
				if (days) days.textContent = pad(d);
				if (hours) hours.textContent = pad(h);
				if (mins) mins.textContent = pad(m);
				if (secs) secs.textContent = pad(s);
			};
			tick();
			setInterval(tick, 1000);
		}
	}

	// Exit intent popup
	if (zerMarketing.exitPopup) {
		const popup = $('#zer-exit-popup');
		let shown = sessionStorage.getItem('zer_exit_shown');
		if (popup && !shown) {
			document.addEventListener('mouseout', e => {
				if (e.clientY <= 0 && !sessionStorage.getItem('zer_exit_shown')) {
					popup.removeAttribute('hidden');
					sessionStorage.setItem('zer_exit_shown', '1');
				}
			});
		}
	}

	// Email capture popup
	if (zerMarketing.emailPopup) {
		const popup = $('#zer-email-popup');
		const delay = (zerMarketing.emailDelay || 30) * 1000;
		if (popup && !sessionStorage.getItem('zer_email_shown')) {
			setTimeout(() => {
				if (!sessionStorage.getItem('zer_email_shown')) {
					popup.removeAttribute('hidden');
					sessionStorage.setItem('zer_email_shown', '1');
				}
			}, delay);
		}
	}

	// Email capture forms
	document.addEventListener('submit', e => {
		const form = e.target.closest('#zer-exit-form, #zer-email-form');
		if (!form) return;
		e.preventDefault();
		const email = form.querySelector('[name="email"]')?.value;
		if (!email) return;

		const source = form.id === 'zer-exit-form' ? 'exit' : 'email';
		window.zerAjax('zer_capture_email', { email, source }).then(res => {
			if (res.success) {
				form.innerHTML = `<p class="zer-success-msg">${res.data.message}</p>`;
				setTimeout(() => {
					form.closest('.zer-popup-overlay')?.setAttribute('hidden', '');
				}, 3000);
			}
		});
	});

})();
