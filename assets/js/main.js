/**
 * Fast News accessible front-end interactions (deferred zero-jQuery vanilla JS).
 *
 * Implements Twenty Twenty–compliant keyboard focus traps for both the mobile
 * navigation drawer and search popover, Escape focus restore, focusin outside
 * auto-close, desktop submenu .is-focused support, resize handling, and an
 * accessible Featured Articles slideshow with inert off-screen slides.
 */
(function () {
	'use strict';

	var header = document.getElementById('fn-header');
	var searchToggle = document.getElementById('fn-search-toggle');
	var searchPopover = document.getElementById('fn-search-popover');
	var menuToggle = document.getElementById('fn-menu-toggle');
	var primaryNav = document.getElementById('fn-primary-nav');
	var focusableSelector = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

	function isVisible(el) {
		return !!(el && (el.offsetWidth || el.offsetHeight || el.getClientRects().length));
	}

	function getFocusable(container) {
		if (!container) {
			return [];
		}
		return Array.prototype.slice.call(container.querySelectorAll(focusableSelector)).filter(isVisible);
	}

	function trapCycle(event, closeBtn, container) {
		var items = getFocusable(container);
		if (!items.length) {
			event.preventDefault();
			closeBtn.focus();
			return;
		}
		var firstItem = items[0];
		var lastItem = items[items.length - 1];
		var active = document.activeElement;

		if (event.shiftKey) {
			if (active === firstItem) {
				event.preventDefault();
				closeBtn.focus();
			} else if (active === closeBtn || !container.contains(active)) {
				event.preventDefault();
				lastItem.focus();
			}
		} else {
			if (active === lastItem) {
				event.preventDefault();
				closeBtn.focus();
			} else if (active === closeBtn || !container.contains(active)) {
				event.preventDefault();
				firstItem.focus();
			}
		}
	}

	function isSearchOpen() {
		return Boolean(searchPopover && !searchPopover.hidden);
	}

	function isNavOpen() {
		return Boolean(primaryNav && primaryNav.classList.contains('is-open'));
	}

	function closeSearch(restoreFocus) {
		if (!searchPopover || !searchToggle || searchPopover.hidden) {
			return;
		}
		searchPopover.hidden = true;
		searchToggle.setAttribute('aria-expanded', 'false');
		if (restoreFocus) {
			searchToggle.focus();
		}
	}

	function openSearch() {
		if (!searchPopover || !searchToggle) {
			return;
		}
		closeNav(false);
		searchPopover.hidden = false;
		searchToggle.setAttribute('aria-expanded', 'true');
		var input = searchPopover.querySelector('input[type="search"]');
		if (input) {
			input.focus();
		}
	}

	function closeNav(restoreFocus) {
		if (!primaryNav || !menuToggle || !primaryNav.classList.contains('is-open')) {
			return;
		}
		primaryNav.classList.remove('is-open');
		menuToggle.setAttribute('aria-expanded', 'false');
		if (restoreFocus) {
			menuToggle.focus();
		}
	}

	function openNav() {
		if (!primaryNav || !menuToggle) {
			return;
		}
		closeSearch(false);
		primaryNav.classList.add('is-open');
		menuToggle.setAttribute('aria-expanded', 'true');
		var focusables = getFocusable(primaryNav);
		if (focusables.length > 0) {
			focusables[0].focus();
		}
	}

	if (searchToggle && searchPopover) {
		searchToggle.addEventListener('click', function () {
			if (isSearchOpen()) {
				closeSearch(false);
			} else {
				openSearch();
			}
		});
	}

	if (menuToggle && primaryNav) {
		menuToggle.addEventListener('click', function () {
			if (isNavOpen()) {
				closeNav(false);
			} else {
				openNav();
			}
		});

		// Desktop keyboard submenu support (.is-focused on ancestor <li>).
		primaryNav.addEventListener('focusin', function (event) {
			var item = event.target.closest ? event.target.closest('li') : null;
			while (item && primaryNav.contains(item)) {
				item.classList.add('is-focused');
				item = item.parentElement && item.parentElement.closest ? item.parentElement.closest('li') : null;
			}
		});

		primaryNav.addEventListener('focusout', function (event) {
			var next = event.relatedTarget;
			Array.prototype.forEach.call(primaryNav.querySelectorAll('li.is-focused'), function (li) {
				if (!next || !li.contains(next)) {
					li.classList.remove('is-focused');
				}
			});
		});
	}

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Tab' || event.keyCode === 9) {
			if (isNavOpen() && menuToggle && primaryNav && isVisible(menuToggle)) {
				trapCycle(event, menuToggle, primaryNav);
				return;
			}
			if (isSearchOpen() && searchToggle && searchPopover && isVisible(searchToggle)) {
				trapCycle(event, searchToggle, searchPopover);
				return;
			}
		}

		if (event.key !== 'Escape') {
			return;
		}
		if (isSearchOpen()) {
			event.preventDefault();
			closeSearch(true);
			return;
		}
		if (isNavOpen()) {
			event.preventDefault();
			closeNav(true);
		}
	});

	// Auto-close drawers when focus leaves via non-Tab navigation.
	document.addEventListener('focusin', function (event) {
		var target = event.target;
		if (isNavOpen() && menuToggle && primaryNav && isVisible(menuToggle)) {
			if (target !== menuToggle && !menuToggle.contains(target) && !primaryNav.contains(target)) {
				closeNav(false);
			}
		}
		if (isSearchOpen() && searchToggle && searchPopover && isVisible(searchToggle)) {
			if (target !== searchToggle && !searchToggle.contains(target) && !searchPopover.contains(target)) {
				closeSearch(false);
			}
		}
	});

	document.addEventListener('click', function (event) {
		var target = event.target;
		if (header && !header.contains(target)) {
			closeSearch(false);
			closeNav(false);
			return;
		}
		if (isSearchOpen() && !searchPopover.contains(target) && !searchToggle.contains(target)) {
			closeSearch(false);
		}
		if (isNavOpen() && !primaryNav.contains(target) && !menuToggle.contains(target)) {
			closeNav(false);
		}
	});

	window.addEventListener('resize', function () {
		if (menuToggle && !isVisible(menuToggle) && isNavOpen()) {
			closeNav(false);
		}
		if (searchToggle && !isVisible(searchToggle) && isSearchOpen()) {
			closeSearch(false);
		}
	});

	/* Featured Articles Slideshow (Autoplay, Hover/Focus Pause, Inert Off-Screen Slides, Keyboard & Swipe) */
	var sliders = document.querySelectorAll('[data-fn-slider]');
	var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function setSlideInert(slide, isInactive) {
		slide.setAttribute('aria-hidden', isInactive ? 'true' : 'false');
		if ('inert' in slide) {
			slide.inert = isInactive;
		}
		var links = slide.querySelectorAll('a[href], button, input, select, textarea');
		Array.prototype.forEach.call(links, function (el) {
			if (isInactive) {
				if (!el.hasAttribute('data-fn-orig-tabindex')) {
					el.setAttribute('data-fn-orig-tabindex', el.hasAttribute('tabindex') ? el.getAttribute('tabindex') : '');
				}
				el.setAttribute('tabindex', '-1');
			} else if (el.hasAttribute('data-fn-orig-tabindex')) {
				var orig = el.getAttribute('data-fn-orig-tabindex');
				if (orig === '') {
					el.removeAttribute('tabindex');
				} else {
					el.setAttribute('tabindex', orig);
				}
				el.removeAttribute('data-fn-orig-tabindex');
			}
		});
	}

	Array.prototype.forEach.call(sliders, function (slider) {
		var track = slider.querySelector('[data-fn-track]');
		var slides = slider.querySelectorAll('[data-fn-slide]');
		var dots = slider.querySelectorAll('[data-fn-dot]');
		var prevBtn = slider.querySelector('[data-fn-prev]');
		var nextBtn = slider.querySelector('[data-fn-next]');
		var progressBar = slider.querySelector('[data-fn-progress]');

		if (!track || slides.length < 2) {
			return;
		}

		var index = 0;
		var total = slides.length;
		var intervalMs = Math.max(2500, parseInt(slider.getAttribute('data-autoplay'), 10) || 5500);
		var hoverOrFocus = false;
		var timerId = null;

		function restartProgress() {
			if (!progressBar) {
				return;
			}
			progressBar.style.transition = 'none';
			progressBar.style.width = '0%';
			if (prefersReducedMotion || hoverOrFocus) {
				return;
			}
			void progressBar.offsetWidth;
			progressBar.style.transition = 'width ' + intervalMs + 'ms linear';
			progressBar.style.width = '100%';
		}

		function goTo(nextIdx) {
			index = (nextIdx + total) % total;
			track.style.transform = 'translateX(-' + (index * 100) + '%)';

			Array.prototype.forEach.call(dots, function (dot, i) {
				var active = i === index;
				dot.classList.toggle('is-active', active);
				dot.setAttribute('aria-current', active ? 'true' : 'false');
			});

			Array.prototype.forEach.call(slides, function (slide, i) {
				setSlideInert(slide, i !== index);
			});

			restartProgress();
		}

		function stopAutoplay() {
			if (timerId) {
				clearInterval(timerId);
				timerId = null;
			}
			if (progressBar) {
				progressBar.style.transition = 'none';
				progressBar.style.width = '0%';
			}
		}

		function startAutoplay() {
			stopAutoplay();
			if (prefersReducedMotion || hoverOrFocus || document.hidden) {
				return;
			}
			restartProgress();
			timerId = setInterval(function () {
				goTo(index + 1);
			}, intervalMs);
		}

		if (prevBtn) {
			prevBtn.addEventListener('click', function () {
				goTo(index - 1);
				startAutoplay();
			});
		}

		if (nextBtn) {
			nextBtn.addEventListener('click', function () {
				goTo(index + 1);
				startAutoplay();
			});
		}

		Array.prototype.forEach.call(dots, function (dot) {
			dot.addEventListener('click', function () {
				var targetIdx = parseInt(dot.getAttribute('data-fn-dot'), 10);
				if (!isNaN(targetIdx)) {
					goTo(targetIdx);
					startAutoplay();
				}
			});
		});

		slider.addEventListener('mouseenter', function () {
			hoverOrFocus = true;
			stopAutoplay();
		});
		slider.addEventListener('mouseleave', function () {
			hoverOrFocus = false;
			startAutoplay();
		});
		slider.addEventListener('focusin', function () {
			hoverOrFocus = true;
			stopAutoplay();
		});
		slider.addEventListener('focusout', function (event) {
			if (!slider.contains(event.relatedTarget)) {
				hoverOrFocus = false;
				startAutoplay();
			}
		});

		slider.addEventListener('keydown', function (event) {
			if (event.key === 'ArrowLeft') {
				event.preventDefault();
				goTo(index - 1);
			} else if (event.key === 'ArrowRight') {
				event.preventDefault();
				goTo(index + 1);
			}
		});

		var touchStartX = 0;
		slider.addEventListener('touchstart', function (event) {
			if (event.touches && event.touches.length === 1) {
				touchStartX = event.touches[0].clientX;
			}
		}, { passive: true });
		slider.addEventListener('touchend', function (event) {
			if (!event.changedTouches || event.changedTouches.length === 0) {
				return;
			}
			var deltaX = event.changedTouches[0].clientX - touchStartX;
			if (Math.abs(deltaX) > 42) {
				goTo(deltaX < 0 ? index + 1 : index - 1);
				startAutoplay();
			}
		}, { passive: true });

		document.addEventListener('visibilitychange', function () {
			if (document.hidden) {
				stopAutoplay();
			} else {
				startAutoplay();
			}
		});

		goTo(0);
		startAutoplay();
	});
})();
