/**
 * Fast News Interactive Preview Controller.
 * Mirrors the exact :root token calculations from inc/customizer.php.
 */
(function () {
	'use strict';

	var PRESETS = {
		'editorial-newsprint': {
			canvas_bg: '#f9f8f5',
			surface_bg: '#ffffff',
			surface_subtle: '#f1eee8',
			accent: '#b91c1c',
			accent_hover: '#991b1b',
			heading: '#161615',
			body: '#2e2d2b',
			muted: '#66625b',
			glass_opacity: 100,
			glass_blur: 0,
			box_radius: 4,
			borderless: false,
			ambient_glow: false
		},
		'navy-dispatch': {
			canvas_bg: '#ffffff',
			surface_bg: '#ffffff',
			surface_subtle: '#f3f5f8',
			accent: '#1d3557',
			accent_hover: '#14263f',
			heading: '#161615',
			body: '#2e2d2b',
			muted: '#59606b',
			glass_opacity: 100,
			glass_blur: 0,
			box_radius: 4,
			borderless: false,
			ambient_glow: false
		},
		'liquid-glass': {
			canvas_bg: '#f5f8fc',
			surface_bg: '#ffffff',
			surface_subtle: '#eef3f8',
			accent: '#1d3557',
			accent_hover: '#14263f',
			heading: '#161615',
			body: '#2e2d2b',
			muted: '#59606b',
			glass_opacity: 22,
			glass_blur: 24,
			box_radius: 12,
			borderless: true,
			ambient_glow: true
		},
		'dark-edition': {
			canvas_bg: '#141413',
			surface_bg: '#1e1d1b',
			surface_subtle: '#262522',
			accent: '#ef6b6b',
			accent_hover: '#f58d8d',
			heading: '#f4f2ec',
			body: '#d6d2c9',
			muted: '#a39e93',
			glass_opacity: 100,
			glass_blur: 0,
			box_radius: 4,
			borderless: false,
			ambient_glow: false
		}
	};

	var state = Object.assign({ preset: 'editorial-newsprint', sidebar: 'right', view: 'home' }, PRESETS['editorial-newsprint']);

	function hexToRgb(hex) {
		var clean = String(hex || '#ffffff').replace('#', '');
		if (clean.length === 3) {
			clean = clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2];
		}
		var n = parseInt(clean, 16);
		return [(n >> 16) & 255, (n >> 8) & 255, n & 255];
	}

	function luminance(hex) {
		var rgb = hexToRgb(hex).map(function (c) {
			var v = c / 255;
			return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
		});
		return 0.2126 * rgb[0] + 0.7152 * rgb[1] + 0.0722 * rgb[2];
	}

	function darkenHex(hex, factor) {
		var rgb = hexToRgb(hex).map(function (c) {
			return Math.max(0, Math.min(255, Math.round(c * factor)));
		});
		return '#' + rgb.map(function (c) {
			return c.toString(16).padStart(2, '0');
		}).join('');
	}

	function applyTokens() {
		var root = document.documentElement;
		var isDark = luminance(state.canvas_bg) < 0.2;
		var isGlass = state.preset === 'liquid-glass' || Number(state.glass_blur) > 0 || Number(state.glass_opacity) < 100;
		var alpha = Math.max(0.05, Math.min(1, Number(state.glass_opacity) / 100));
		var alphaStrong = Math.min(1, alpha + (isDark ? 0.30 : 0.16));
		var alphaSubtle = Math.max(0.08, alpha * 0.65);
		var accentInk = luminance(state.accent) > 0.25 ? '#141413' : '#ffffff';
		var surfaceSubtle = state.surface_subtle || (isDark ? '#262522' : '#f1eee8');
		var radius = Number(state.box_radius);
		var radiusChip = radius <= 4 ? Math.min(2, radius) : Math.max(2, radius - 4);

		var borderColor, borderStrong, inputBg, codeBg, shadow;
		if (isDark) {
			borderColor = 'rgba(244, 242, 236, 0.14)';
			borderStrong = 'rgba(244, 242, 236, 0.34)';
			inputBg = '#1e1d1b';
			codeBg = 'rgba(244, 242, 236, 0.09)';
			shadow = isGlass ? '0 16px 38px -14px rgba(0, 0, 0, 0.60), inset 0 1px 0 rgba(255, 255, 255, 0.08)' : 'none';
		} else if (isGlass) {
			borderColor = 'rgba(255, 255, 255, 0.72)';
			borderStrong = 'rgba(22, 22, 21, 0.16)';
			inputBg = 'rgba(255, 255, 255, 0.56)';
			codeBg = 'rgba(22, 22, 21, 0.055)';
			shadow = '0 14px 36px -14px rgba(22, 22, 21, 0.12), 0 2px 8px -2px rgba(22, 22, 21, 0.05), inset 0 1.5px 0 rgba(255, 255, 255, 0.96), inset 1px 0 0 rgba(255, 255, 255, 0.68), inset 0 -1px 0 rgba(148, 163, 184, 0.20)';
		} else {
			borderColor = '#e3dfd6';
			borderStrong = '#161615';
			inputBg = surfaceSubtle;
			codeBg = surfaceSubtle;
			shadow = 'none';
		}

		root.style.setProperty('--fn-canvas', state.canvas_bg);
		root.style.setProperty('--fn-surface-hex', state.surface_bg);
		root.style.setProperty('--fn-surface-subtle', surfaceSubtle);
		root.style.setProperty('--fn-surface-rgb', hexToRgb(state.surface_bg).join(', '));
		root.style.setProperty('--fn-accent', state.accent);
		root.style.setProperty('--fn-accent-rgb', hexToRgb(state.accent).join(', '));
		root.style.setProperty('--fn-accent-hover', state.accent_hover);
		root.style.setProperty('--fn-accent-ink', accentInk);
		root.style.setProperty('--fn-heading', state.heading);
		root.style.setProperty('--fn-body', state.body);
		root.style.setProperty('--fn-muted', state.muted);
		root.style.setProperty('--fn-glass-alpha', alpha.toFixed(2));
		root.style.setProperty('--fn-glass-alpha-strong', alphaStrong.toFixed(2));
		root.style.setProperty('--fn-glass-alpha-subtle', alphaSubtle.toFixed(2));
		root.style.setProperty('--fn-glass-blur', state.glass_blur + 'px');
		root.style.setProperty('--fn-radius', radius + 'px');
		root.style.setProperty('--fn-radius-sm', radiusChip + 'px');
		root.style.setProperty('--fn-border', borderColor);
		root.style.setProperty('--fn-border-strong', borderStrong);
		root.style.setProperty('--fn-input-bg', inputBg);
		root.style.setProperty('--fn-code-bg', codeBg);
		root.style.setProperty('--fn-shadow', shadow);

		document.body.classList.remove(
			'fn-preset-editorial-newsprint',
			'fn-preset-navy-dispatch',
			'fn-preset-liquid-glass',
			'fn-preset-dark-edition',
			'fn-sidebar-right',
			'fn-sidebar-left',
			'fn-sidebar-none'
		);
		document.body.classList.add('fn-preset-' + state.preset, 'fn-sidebar-' + state.sidebar);
		document.body.classList.toggle('fn-glass-mode', isGlass);
		document.body.classList.toggle('fn-borderless', Boolean(state.borderless));
		document.body.classList.toggle('fn-ambient-on', Boolean(state.ambient_glow));
		document.body.classList.toggle('fn-dark', isDark);

		var ambient = document.querySelector('.fn-ambient-layer');
		if (ambient) {
			ambient.hidden = !state.ambient_glow;
		}
		var sidebar = document.getElementById('fn-sidebar');
		if (sidebar) {
			sidebar.hidden = state.sidebar === 'none' || state.view === '404';
		}

		document.querySelectorAll('[data-preset-btn]').forEach(function (btn) {
			btn.classList.toggle('is-active', btn.getAttribute('data-preset-btn') === state.preset);
		});
		document.querySelectorAll('[data-view-btn]').forEach(function (btn) {
			btn.classList.toggle('is-active', btn.getAttribute('data-view-btn') === state.view);
		});
		document.querySelectorAll('.fn-view-panel').forEach(function (panel) {
			panel.hidden = panel.getAttribute('data-view-panel') !== state.view;
		});

		var layout = document.getElementById('fn-preview-layout');
		if (layout) {
			layout.classList.toggle('fn-layout-centered', state.view === '404');
		}
		var moreStories = document.getElementById('fn-more-stories-band');
		if (moreStories) {
			moreStories.hidden = state.view !== 'single';
		}

		var radiusEl = document.getElementById('p-radius');
		var opacityEl = document.getElementById('p-opacity');
		var blurEl = document.getElementById('p-blur');
		var borderBtn = document.getElementById('p-borderless');
		var accentEl = document.getElementById('p-accent');
		var sidebarEl = document.getElementById('p-sidebar');
		if (radiusEl) radiusEl.value = state.box_radius;
		if (opacityEl) opacityEl.value = state.glass_opacity;
		if (blurEl) blurEl.value = state.glass_blur;
		if (borderBtn) borderBtn.classList.toggle('is-active', Boolean(state.borderless));
		if (accentEl) accentEl.value = state.accent;
		if (sidebarEl) sidebarEl.value = state.sidebar;
	}

	function setPreset(name) {
		if (!PRESETS[name]) return;
		state = Object.assign(state, PRESETS[name], { preset: name });
		applyTokens();
	}

	document.querySelectorAll('[data-preset-btn]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			setPreset(btn.getAttribute('data-preset-btn'));
		});
	});

	document.querySelectorAll('[data-view-btn]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			state.view = btn.getAttribute('data-view-btn');
			applyTokens();
		});
	});

	var sidebarSel = document.getElementById('p-sidebar');
	if (sidebarSel) {
		sidebarSel.addEventListener('change', function () {
			state.sidebar = sidebarSel.value;
			applyTokens();
		});
	}

	var borderBtn = document.getElementById('p-borderless');
	if (borderBtn) {
		borderBtn.addEventListener('click', function () {
			state.borderless = !state.borderless;
			applyTokens();
		});
	}

	var radiusEl = document.getElementById('p-radius');
	if (radiusEl) {
		radiusEl.addEventListener('input', function () {
			state.box_radius = Number(radiusEl.value);
			applyTokens();
		});
	}

	var opacityEl = document.getElementById('p-opacity');
	if (opacityEl) {
		opacityEl.addEventListener('input', function () {
			state.glass_opacity = Number(opacityEl.value);
			applyTokens();
		});
	}

	var blurEl = document.getElementById('p-blur');
	if (blurEl) {
		blurEl.addEventListener('input', function () {
			state.glass_blur = Number(blurEl.value);
			applyTokens();
		});
	}

	var accentEl = document.getElementById('p-accent');
	if (accentEl) {
		accentEl.addEventListener('input', function () {
			state.accent = accentEl.value;
			state.accent_hover = darkenHex(accentEl.value, 0.8);
			applyTokens();
		});
	}

	var params = new URLSearchParams(window.location.search);
	if (params.get('capture')) {
		document.body.classList.add('fn-capture-mode');
	}
	if (params.get('preset') && PRESETS[params.get('preset')]) {
		setPreset(params.get('preset'));
	}
	if (params.get('view')) {
		state.view = params.get('view');
	}
	if (params.get('sidebar')) {
		state.sidebar = params.get('sidebar');
	}

	window.fnPreviewSetView = function (view) {
		state.view = view;
		applyTokens();
	};

	applyTokens();
})();
