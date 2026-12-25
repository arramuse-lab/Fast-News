/**
 * Fast News Customizer preset synchronizer.
 *
 * Updates layout and color controls automatically when the user picks
 * a 1-click preset inside Appearance -> Customize -> Fast News Options.
 */
(function (api) {
	'use strict';

	if (!api || typeof window.fastNewsPresets !== 'object') {
		return;
	}

	var presets = window.fastNewsPresets;
	var syncedKeys = [
		'borderless',
		'ambient_glow',
		'box_radius',
		'glass_opacity',
		'glass_blur',
		'canvas_bg',
		'surface_bg',
		'accent',
		'accent_hover',
		'heading',
		'body',
		'muted'
	];

	api('fast_news_preset', function (setting) {
		setting.bind(function (slug) {
			var preset = presets[slug];
			if (!preset) {
				return;
			}
			syncedKeys.forEach(function (key) {
				var target = api('fast_news_' + key);
				if (target && typeof preset[key] !== 'undefined') {
					target.set(preset[key]);
				}
			});
		});
	});
})(window.wp && window.wp.customize);
