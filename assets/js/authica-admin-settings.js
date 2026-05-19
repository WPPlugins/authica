(function () {
	'use strict';

	function ready(fn) {
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', fn);
			return;
		}

		fn();
	}

	function clamp(value, min, max) {
		var parsed = parseInt(value, 10);

		if (!window.Number || !window.Number.isFinite || !window.Number.isFinite(parsed)) {
			parsed = min;
		}

		return Math.max(min, Math.min(max, parsed));
	}

	function normalizeHex(hex, fallback) {
		var value = String(hex || '').trim();
		var fallbackValue = String(fallback || '#000000').trim();

		if (/^#?[0-9a-f]{3}$/i.test(value)) {
			value = value.replace(/^#/, '');
			return '#' + value.charAt(0) + value.charAt(0) + value.charAt(1) + value.charAt(1) + value.charAt(2) + value.charAt(2);
		}

		if (/^#?[0-9a-f]{6}$/i.test(value)) {
			return '#' + value.replace(/^#/, '').toLowerCase();
		}

		return normalizeHex(fallbackValue, '#000000');
	}

	function hexToRgb(hex) {
		var value = normalizeHex(hex, '#000000').replace('#', '');

		return {
			r: parseInt(value.slice(0, 2), 16),
			g: parseInt(value.slice(2, 4), 16),
			b: parseInt(value.slice(4, 6), 16)
		};
	}

	function rgbToHex(rgb) {
		var parts = [rgb.r, rgb.g, rgb.b].map(function (channel) {
			var safe = clamp(channel, 0, 255).toString(16);
			return safe.length === 1 ? '0' + safe : safe;
		});

		return '#' + parts.join('');
	}

	function mixHex(baseHex, mixHexValue, ratio) {
		var base = hexToRgb(baseHex);
		var mix = hexToRgb(mixHexValue);
		var safeRatio = Math.max(0, Math.min(1, Number(ratio) || 0));

		return rgbToHex({
			r: Math.round((base.r * (1 - safeRatio)) + (mix.r * safeRatio)),
			g: Math.round((base.g * (1 - safeRatio)) + (mix.g * safeRatio)),
			b: Math.round((base.b * (1 - safeRatio)) + (mix.b * safeRatio))
		});
	}

	function luminance(hex) {
		var rgb = hexToRgb(hex);
		var channels = [rgb.r, rgb.g, rgb.b].map(function (channel) {
			var value = channel / 255;
			return value <= 0.03928 ? (value / 12.92) : Math.pow((value + 0.055) / 1.055, 2.4);
		});

		return (0.2126 * channels[0]) + (0.7152 * channels[1]) + (0.0722 * channels[2]);
	}

	function rgba(hex, opacity) {
		var rgb = hexToRgb(hex);
		var alpha = Math.max(0, Math.min(1, Number(opacity) || 0));

		return 'rgba(' + rgb.r + ', ' + rgb.g + ', ' + rgb.b + ', ' + alpha.toFixed(3).replace(/0+$/, '').replace(/\.$/, '') + ')';
	}

	function averageRadius(theme) {
		return Math.round((theme.radius_tl + theme.radius_tr + theme.radius_br + theme.radius_bl) / 4);
	}


	function escapeCssValue(value) {
		if (window.CSS && typeof window.CSS.escape === 'function') {
			return window.CSS.escape(value);
		}

		return String(value || '').replace(/[^a-zA-Z0-9_-]/g, '\\$&');
	}

	function computeThemeTokens(theme) {
		var primary = normalizeHex(theme.primary, '#ffffff');
		var secondary = normalizeHex(theme.secondary, '#0f172a');
		var accent = normalizeHex(theme.accent, '#2563eb');
		var isDark = theme.mode === 'dark';
		var pageBg = isDark
			? (luminance(primary) <= 0.05 ? mixHex(primary, '#ffffff', 0.20) : mixHex(primary, '#000000', 0.20))
			: mixHex(mixHex(primary, accent, 0.10), '#000000', 0.15);
		var elevated = isDark ? mixHex(primary, '#ffffff', 0.06) : mixHex(primary, '#ffffff', 0.24);
		var shade = isDark ? mixHex(primary, '#000000', 0.26) : mixHex(primary, '#000000', 0.08);
		var inputBg = isDark ? mixHex(primary, '#ffffff', 0.04) : mixHex(primary, '#ffffff', 0.54);
		var accentSoft = mixHex(accent, primary, 0.82);
		var accentContrast = luminance(accent) > 0.56 ? '#111827' : '#ffffff';
		var controlRadius = Math.max(0, Math.min(22, averageRadius(theme)));
		var primaryRgb = hexToRgb(primary);
		var secondaryRgb = hexToRgb(secondary);
		var accentRgb = hexToRgb(accent);

		return {
			primary: primary,
			primaryRgb: primaryRgb.r + ', ' + primaryRgb.g + ', ' + primaryRgb.b,
			primaryElevated: elevated,
			cardShade: shade,
			secondary: secondary,
			secondaryRgb: secondaryRgb.r + ', ' + secondaryRgb.g + ', ' + secondaryRgb.b,
			accent: accent,
			accentRgb: accentRgb.r + ', ' + accentRgb.g + ', ' + accentRgb.b,
			accentSoft: accentSoft,
			accentContrast: accentContrast,
			pageBg: pageBg,
			inputBg: inputBg,
			muted: rgba(secondary, isDark ? 0.74 : 0.68),
			border: rgba(secondary, isDark ? 0.18 : 0.12),
			borderStrong: rgba(accent, isDark ? 0.34 : 0.26),
			shadow: '0 2px 5px ' + rgba('#000000', isDark ? 0.26 : 0.10),
			controlShadow: '0 2px 4px ' + rgba('#000000', isDark ? 0.20 : 0.08),
			hairline: rgba('#ffffff', isDark ? 0.08 : 0.55),
			radiusTl: theme.radius_tl + 'px',
			radiusTr: theme.radius_tr + 'px',
			radiusBr: theme.radius_br + 'px',
			radiusBl: theme.radius_bl + 'px',
			controlRadius: controlRadius + 'px',
			colorScheme: isDark ? 'dark' : 'light'
		};
	}

	ready(function () {
		var root = document.querySelector('.wrap.authica-saas-page--admin-settings');
		var form;
		var presets = window.AuthicaAdminSettingsConfig && window.AuthicaAdminSettingsConfig.presets ? window.AuthicaAdminSettingsConfig.presets : {};
		var modeSelect;
		var presetSelect;
		var autoThemeInput;
		var colorInputs = {};
		var radiusInputs = {};
		var colorValueNodes = {};

		if (!root) {
			return;
		}

		form = root.querySelector('.authica-admin-settings-form');
		modeSelect = root.querySelector('[data-authica-theme-mode]');
		presetSelect = root.querySelector('[data-authica-theme-preset]');
		autoThemeInput = root.querySelector('[data-authica-theme-auto]');

		['primary', 'secondary', 'accent'].forEach(function (key) {
			colorInputs[key] = root.querySelector('[data-authica-theme-color="' + key + '"]');
			colorValueNodes[key] = root.querySelector('[data-authica-theme-value="' + key + '"]');
		});

		['radius_tl', 'radius_tr', 'radius_br', 'radius_bl'].forEach(function (key) {
			radiusInputs[key] = root.querySelector('[data-authica-theme-radius="' + key + '"]');
		});

		function getPresetPalette(mode, preset) {
			if (!presets[mode] || !presets[mode][preset]) {
				return null;
			}

			return presets[mode][preset];
		}

		function resolveAutoThemeMode() {
			var now = new Date();
			var hour = now.getHours();

			return (hour >= 7 && hour < 19) ? 'light' : 'dark';
		}

		function getSelectValue(select, fallback) {
			return select && select.value ? select.value : fallback;
		}

		function readThemeControls() {
			return {
				mode: getSelectValue(modeSelect, 'light') === 'dark' ? 'dark' : 'light',
				auto_daylight: autoThemeInput && autoThemeInput.checked ? 1 : 0,
				preset: getSelectValue(presetSelect, 'default'),
				primary: colorInputs.primary ? colorInputs.primary.value : '#ffffff',
				secondary: colorInputs.secondary ? colorInputs.secondary.value : '#0f172a',
				accent: colorInputs.accent ? colorInputs.accent.value : '#2563eb',
				radius_tl: radiusInputs.radius_tl ? clamp(radiusInputs.radius_tl.value, 0, 48) : 16,
				radius_tr: radiusInputs.radius_tr ? clamp(radiusInputs.radius_tr.value, 0, 48) : 16,
				radius_br: radiusInputs.radius_br ? clamp(radiusInputs.radius_br.value, 0, 48) : 16,
				radius_bl: radiusInputs.radius_bl ? clamp(radiusInputs.radius_bl.value, 0, 48) : 16
			};
		}

		function getEffectiveTheme(theme) {
			var effectiveMode = theme.auto_daylight ? resolveAutoThemeMode() : theme.mode;
			var effectiveTheme = {
				mode: effectiveMode,
				auto_daylight: theme.auto_daylight,
				preset: theme.preset,
				primary: normalizeHex(theme.primary, '#ffffff'),
				secondary: normalizeHex(theme.secondary, '#0f172a'),
				accent: normalizeHex(theme.accent, '#2563eb'),
				radius_tl: clamp(theme.radius_tl, 0, 48),
				radius_tr: clamp(theme.radius_tr, 0, 48),
				radius_br: clamp(theme.radius_br, 0, 48),
				radius_bl: clamp(theme.radius_bl, 0, 48)
			};
			var palette;

			if (theme.preset !== 'custom') {
				palette = getPresetPalette(effectiveMode, theme.preset);

				if (palette) {
					effectiveTheme.primary = normalizeHex(palette.primary, effectiveTheme.primary);
					effectiveTheme.secondary = normalizeHex(palette.secondary, effectiveTheme.secondary);
					effectiveTheme.accent = normalizeHex(palette.accent, effectiveTheme.accent);
				}
			}

			return effectiveTheme;
		}

		function syncSelectboxDisplay(select) {
			var dropdown;
			var option;
			var label;
			var valueNode;
			var trigger;

			if (!select) {
				return;
			}

			dropdown = select.closest('[data-authica-ui-dropdown]');

			if (!dropdown) {
				return;
			}

			option = dropdown.querySelector('.authica-ui-select-demo__option[data-value="' + escapeCssValue(select.value) + '"]');
			label = option ? String(option.textContent || '').trim() : select.value;
			valueNode = dropdown.querySelector('.authica-ui-selectbox__value');
			trigger = dropdown.querySelector('.authica-ui-selectbox');

			dropdown.querySelectorAll('.authica-ui-select-demo__option').forEach(function (item) {
				var isSelected = item === option;
				item.classList.toggle('authica-is-selected', isSelected);
				item.setAttribute('aria-selected', isSelected ? 'true' : 'false');
			});

			if (valueNode) {
				valueNode.textContent = label;
			}

			if (trigger) {
				trigger.setAttribute('aria-label', label);
			}
		}

		function setPresetValue(value) {
			if (!presetSelect) {
				return;
			}

			presetSelect.value = value;
			syncSelectboxDisplay(presetSelect);
		}

		function syncSwatches(theme) {
			['primary', 'secondary', 'accent'].forEach(function (key) {
				var input = colorInputs[key];
				var valueNode = colorValueNodes[key];
				var value = normalizeHex(theme[key], '#000000');
				var shell;

				if (input) {
					input.value = value;
					shell = input.closest('.authica-admin-settings-swatchshell');

					if (shell) {
						shell.style.setProperty('--authica-admin-settings-swatch-color', value);
					}
				}

				if (valueNode) {
					valueNode.textContent = value.toUpperCase();
				}
			});
		}

		function syncRadiusInputs(theme) {
			['radius_tl', 'radius_tr', 'radius_br', 'radius_bl'].forEach(function (key) {
				if (!radiusInputs[key]) {
					return;
				}

				radiusInputs[key].value = String(clamp(theme[key], 0, 48));
				radiusInputs[key].setAttribute('aria-valuenow', radiusInputs[key].value || '0');
			});
		}

		function applyThemePreview(theme) {
			var effectiveTheme = getEffectiveTheme(theme);
			var tokens = computeThemeTokens(effectiveTheme);
			var targets = [root];

			if (document.body && document.body.classList && document.body.classList.contains('authica-admin-ui-page')) {
				targets.push(document.body);
				document.body.classList.remove('authica-admin-ui-mode-light', 'authica-admin-ui-mode-dark');
				document.body.classList.add(tokens.colorScheme === 'dark' ? 'authica-admin-ui-mode-dark' : 'authica-admin-ui-mode-light');
			}

			root.classList.remove('authica-admin-ui-mode-light', 'authica-admin-ui-mode-dark');
			root.classList.add(tokens.colorScheme === 'dark' ? 'authica-admin-ui-mode-dark' : 'authica-admin-ui-mode-light');

			targets.forEach(function (target) {
				target.style.setProperty('--authica-admin-primary', tokens.primary);
				target.style.setProperty('--authica-admin-primary-rgb', tokens.primaryRgb);
				target.style.setProperty('--authica-admin-primary-elevated', tokens.primaryElevated);
				target.style.setProperty('--authica-admin-card-shade', tokens.cardShade);
				target.style.setProperty('--authica-admin-secondary', tokens.secondary);
				target.style.setProperty('--authica-admin-secondary-rgb', tokens.secondaryRgb);
				target.style.setProperty('--authica-admin-accent', tokens.accent);
				target.style.setProperty('--authica-admin-accent-rgb', tokens.accentRgb);
				target.style.setProperty('--authica-admin-accent-soft', tokens.accentSoft);
				target.style.setProperty('--authica-admin-accent-contrast', tokens.accentContrast);
				target.style.setProperty('--authica-admin-page-bg', tokens.pageBg);
				target.style.setProperty('--authica-admin-input-bg', tokens.inputBg);
				target.style.setProperty('--authica-admin-muted', tokens.muted);
				target.style.setProperty('--authica-admin-border', tokens.border);
				target.style.setProperty('--authica-admin-border-strong', tokens.borderStrong);
				target.style.setProperty('--authica-admin-shadow', tokens.shadow);
				target.style.setProperty('--authica-admin-control-shadow', tokens.controlShadow);
				target.style.setProperty('--authica-admin-hairline', tokens.hairline);
				target.style.setProperty('--authica-admin-radius-tl', tokens.radiusTl);
				target.style.setProperty('--authica-admin-radius-tr', tokens.radiusTr);
				target.style.setProperty('--authica-admin-radius-br', tokens.radiusBr);
				target.style.setProperty('--authica-admin-radius-bl', tokens.radiusBl);
				target.style.setProperty('--authica-admin-control-radius', tokens.controlRadius);
				target.style.colorScheme = tokens.colorScheme;
			});

			if (typeof window.CustomEvent === 'function') {
				document.dispatchEvent(new window.CustomEvent('authica:admin-settings-theme-preview', {
					detail: {
						tokens: tokens,
						theme: effectiveTheme,
						storedTheme: theme
					}
				}));
			}
		}

		function syncThemeFromControls(options) {
			var settings = options || {};
			var theme = readThemeControls();
			var effectiveTheme;

			if (settings.forceCustomPreset) {
				theme.preset = 'custom';
				setPresetValue('custom');
			}

			effectiveTheme = getEffectiveTheme(theme);
			syncSwatches(effectiveTheme);
			syncRadiusInputs(theme);
			applyThemePreview(theme);
		}

		if (modeSelect) {
			modeSelect.addEventListener('change', function () {
				syncThemeFromControls();
			});
		}

		if (presetSelect) {
			presetSelect.addEventListener('change', function () {
				syncThemeFromControls();
			});
		}

		if (autoThemeInput) {
			autoThemeInput.addEventListener('change', function () {
				syncThemeFromControls();
			});
		}

		Object.keys(colorInputs).forEach(function (key) {
			var input = colorInputs[key];

			if (!input) {
				return;
			}

			input.addEventListener('input', function () {
				syncThemeFromControls({ forceCustomPreset: true });
			});

			input.addEventListener('change', function () {
				syncThemeFromControls({ forceCustomPreset: true });
			});
		});

		Object.keys(radiusInputs).forEach(function (key) {
			var input = radiusInputs[key];

			if (!input) {
				return;
			}

			input.addEventListener('input', function () {
				input.value = String(clamp(input.value, 0, 48));
				syncThemeFromControls();
			});

			input.addEventListener('change', function () {
				input.value = String(clamp(input.value, 0, 48));
				syncThemeFromControls();
			});
		});

		if (form) {
			form.addEventListener('reset', function () {
				window.requestAnimationFrame(function () {
					syncThemeFromControls();
				});
			});
		}

		syncThemeFromControls();
		root.classList.remove('authica-dashboard-preload');
		root.classList.add('authica-dashboard-ready');
	});
}());
