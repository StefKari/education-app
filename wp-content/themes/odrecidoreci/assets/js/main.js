/**
 * Front-end behaviour: sticky header state, mobile menu, scroll reveal.
 * No dependencies.
 */
(function () {
	'use strict';

	var root = document.documentElement;

	// Header shadow once the page is scrolled.
	var header = document.querySelector('[data-header]');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 10);
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	// Mobile menu.
	var openBtn = document.querySelector('[data-menu-open]');
	var panel = document.getElementById('glavni-meni');
	if (openBtn && panel) {
		var setOpen = function (open) {
			root.classList.toggle('menu-open', open);
			openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) {
				var first = panel.querySelector('button, a');
				if (first) first.focus();
			} else {
				openBtn.focus();
			}
		};
		openBtn.addEventListener('click', function () { setOpen(true); });
		document.querySelectorAll('[data-menu-close]').forEach(function (el) {
			el.addEventListener('click', function () { setOpen(false); });
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && root.classList.contains('menu-open')) setOpen(false);
		});
		// Close the panel when a link inside it is followed.
		panel.querySelectorAll('a').forEach(function (a) {
			a.addEventListener('click', function () { root.classList.remove('menu-open'); });
		});
	}

	// Analytics: a successfully sent Contact Form 7 submission becomes a "create_lead" event.
	// Pushed to the dataLayer for Google Tag Manager and, when GA4 runs through gtag, sent directly.
	// Only non-personal data is attached (form id and chosen package).
	document.addEventListener('wpcf7mailsent', function (e) {
		var detail = e.detail || {};
		var paket = '';
		(detail.inputs || []).forEach(function (input) {
			if (input.name === 'paket') paket = input.value;
		});
		var params = { form_id: String(detail.contactFormId || ''), paket: paket, page_path: location.pathname };
		window.dataLayer = window.dataLayer || [];
		window.dataLayer.push(Object.assign({ event: 'create_lead' }, params));
		if (typeof window.gtag === 'function') {
			window.gtag('event', 'create_lead', params);
		}
	});

	// Scroll reveal.
	var items = document.querySelectorAll('.reveal');
	if (!('IntersectionObserver' in window)) {
		items.forEach(function (el) { el.classList.add('is-visible'); });
		return;
	}
	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				entry.target.classList.add('is-visible');
				io.unobserve(entry.target);
			}
		});
	}, { threshold: 0.12 });
	items.forEach(function (el) { io.observe(el); });
})();
