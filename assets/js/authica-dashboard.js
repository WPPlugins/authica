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
		var number = parseInt(value, 10);

		if (window.Number.isNaN(number)) {
			number = min;
		}

		if (number < min) {
			return min;
		}

		if (number > max) {
			return max;
		}

		return number;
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
		var ua = window.navigator && window.navigator.userAgent ? window.navigator.userAgent : '';
		var platform = (window.navigator.userAgentData && window.navigator.userAgentData.platform) || window.navigator.platform || '';
		var maxTouchPoints = typeof window.navigator.maxTouchPoints === 'number' ? window.navigator.maxTouchPoints : 0;
		var isChromium = /Chrome\/|Chromium\/|Edg\//.test(ua) && !/Firefox\//.test(ua);
		var isLinux = /Linux|X11/i.test(ua) || /Linux/i.test(platform);
		var isLinuxDesktop = isLinux && !/Mac|iPhone|iPad|iPod/i.test(platform) && !(/Macintosh/i.test(ua) && maxTouchPoints > 1);
		var isFirefox = /Firefox\//.test(ua) && !/Seamonkey\//i.test(ua);
		var isWindows = /Win/i.test(platform) || /Windows/i.test(ua);

		if (isChromium) {
			document.documentElement.classList.add('authica-ui-browser-chromium');
		}

		document.querySelectorAll('.wrap.authica-saas-admin.authica-ui-scope').forEach(function (page) {
			page.classList.toggle('authica-ui-firefox-linux', isLinuxDesktop && isFirefox);
			page.classList.toggle('authica-ui-firefox-windows', isWindows && isFirefox);
			page.classList.toggle('authica-ui-chromium-linux', isLinuxDesktop && isChromium);
		});

		function revealDashboardShell(shell) {
			if (!shell || !shell.classList) {
				return;
			}

			shell.classList.remove('authica-dashboard-preload');
			shell.classList.add('authica-dashboard-ready');
		}

		var fallbackShell = document.querySelector('.wrap.authica-saas-admin.authica-ui-scope.authica-dashboard-preload, .wrap.authica-saas-admin.authica-ui-scope.authica-dashboard-ready');
		var form = document.querySelector('[data-authica-notes-form="1"]');
		if (!form) {
			revealDashboardShell(fallbackShell);
			return;
		}

		var root = form.closest('.authica-saas-admin');
		var editor = form.querySelector('#authica-agency-site-notes');
		var infoBox = form.querySelector('[data-authica-notes-info]');
		var settingsBox = form.querySelector('[data-authica-notes-settings]');
		var notesBox = form.querySelector('[data-authica-notes-box]');
		var hasInfoTab = !!infoBox;
		var activeInput = form.querySelector('.authica-saas-side__notes-active');
		var payloadInput = form.querySelector('.authica-saas-side__notes-payload');
		var tabButtons = form.querySelectorAll('.authica-saas-side__tab');
		var saveButton = form.querySelector('.authica-saas-side__save');
		var saveButtonLabel = saveButton ? saveButton.querySelector('.authica-ui-btn__label') : null;
		var statusNode = form.querySelector('.authica-saas-side__notes-status');
		var maxLength = parseInt(form.getAttribute('data-max-length'), 10) || 2000;
		var defaultActive = hasInfoTab ? 'i' : '1';
		var initialActive = activeInput.getAttribute('data-initial-active') || activeInput.value || defaultActive;
		var slotInputs = {};
		var slotState = {};
		var presets = window.AuthicaDashboardConfig && window.AuthicaDashboardConfig.presets ? window.AuthicaDashboardConfig.presets : {};
		var modeSelect = form.querySelector('[data-authica-theme-mode]');
		var presetSelect = form.querySelector('[data-authica-theme-preset]');
		var autoThemeInput = form.querySelector('[data-authica-theme-auto]');
		var colorInputs = {};
		var radiusInputs = {};
		var colorValueNodes = {};
		var savedTimeout = null;
		var initialTheme = {};
		var themeState = {};
		var themeDrafts = {
			light: null,
			dark: null
		};
		var dashboardReadyFired = false;
		var dashboardPreviewBridges = root ? Array.prototype.slice.call(root.querySelectorAll('[data-authica-dashboard-preview-bridge]')) : [];

		function syncDashboardPreviewMode(mode) {
			var safeMode = mode === 'dark' ? 'dark' : 'light';
			var modeClass = safeMode === 'dark' ? 'authica-admin-ui-mode-dark' : 'authica-admin-ui-mode-light';
			var targets = [];

			if (root) {
				targets.push(root);
			}

			dashboardPreviewBridges.forEach(function (bridge) {
				targets.push(bridge);
			});

			targets.forEach(function (target) {
				if (!target || !target.classList) {
					return;
				}

				target.classList.remove('authica-admin-ui-mode-light', 'authica-admin-ui-mode-dark');
				target.classList.add(modeClass);
			});
		}

		function bindDashboardSelectboxSync() {
			form.querySelectorAll('[data-authica-notes-settings] [data-authica-ui-dropdown]').forEach(function (dropdown) {
				if (dropdown.dataset.authicaDashboardSelectBound === '1') {
					return;
				}

				dropdown.dataset.authicaDashboardSelectBound = '1';

				dropdown.addEventListener('click', function (event) {
					var option = event.target.closest('.authica-ui-select-demo__option');
					var select = dropdown.querySelector('.authica-ui-select-native');
					var optionValue = option ? (option.getAttribute('data-value') || '') : '';
					var changed = false;

					if (!option || !dropdown.contains(option) || !select) {
						return;
					}

					if (select.value !== optionValue) {
						select.value = optionValue;
						changed = true;
					}

					Array.prototype.forEach.call(select.options || [], function (selectOption) {
						selectOption.selected = selectOption.value === optionValue;
					});

					syncDashboardTokenControls();

					if (changed) {
						select.dispatchEvent(new Event('change', { bubbles: true }));
					}
				});
			});
		}


		function syncDashboardSelectValueLabels() {
			form.querySelectorAll('[data-authica-notes-settings] [data-authica-ui-dropdown]').forEach(function (dropdown) {
				var select = dropdown.querySelector('.authica-ui-select-native');
				var valueNode = dropdown.querySelector('.authica-ui-selectbox__value');
				var selectedOption;

				if (!select || !valueNode) {
					return;
				}

				selectedOption = select.options && select.selectedIndex >= 0 ? select.options[select.selectedIndex] : null;
				if (!selectedOption && select.options && select.options.length) {
					selectedOption = select.options[0];
				}

				if (selectedOption) {
					valueNode.textContent = (selectedOption.textContent || '').trim();
				}
			});
		}

		function syncDashboardColorSwatches() {
			Object.keys(colorInputs).forEach(function (key) {
				var input = colorInputs[key];
				var shell = input ? input.closest('.authica-saas-side__swatchcontrol') : null;

				if (!input || !shell) {
					return;
				}

				shell.style.setProperty('--authica-dashboard-swatch-color', normalizeHex(input.value, '#000000'));
			});
		}

		function syncDashboardTokenControls() {
			syncDashboardSelectValueLabels();
			syncDashboardColorSwatches();
			syncDashboardPreviewMode(getEffectiveTheme(getCurrentThemeState()).mode);
		}

		['primary', 'secondary', 'accent'].forEach(function (key) {
			colorInputs[key] = form.querySelector('[data-authica-theme-color="' + key + '"]');
			colorValueNodes[key] = form.querySelector('[data-authica-theme-value="' + key + '"]');
		});

		['radius_tl', 'radius_tr', 'radius_br', 'radius_bl'].forEach(function (key) {
			radiusInputs[key] = form.querySelector('[data-authica-theme-radius="' + key + '"]');
		});

		function parseInitialTheme() {
			try {
				return JSON.parse(form.getAttribute('data-initial-theme') || '{}') || {};
			} catch (error) {
				return {};
			}
		}

		function getPresetPalette(mode, preset) {
			if (!presets[mode] || !presets[mode][preset]) {
				return null;
			}

			return presets[mode][preset];
		}

		function readThemeControls() {
			return {
				mode: modeSelect ? modeSelect.value : 'light',
				auto_daylight: autoThemeInput && autoThemeInput.checked ? 1 : 0,
				preset: presetSelect ? presetSelect.value : 'default',
				primary: colorInputs.primary ? colorInputs.primary.value : '#ffffff',
				secondary: colorInputs.secondary ? colorInputs.secondary.value : '#0f172a',
				accent: colorInputs.accent ? colorInputs.accent.value : '#2563eb',
				radius_tl: radiusInputs.radius_tl ? clamp(radiusInputs.radius_tl.value, 0, 48) : 16,
				radius_tr: radiusInputs.radius_tr ? clamp(radiusInputs.radius_tr.value, 0, 48) : 16,
				radius_br: radiusInputs.radius_br ? clamp(radiusInputs.radius_br.value, 0, 48) : 16,
				radius_bl: radiusInputs.radius_bl ? clamp(radiusInputs.radius_bl.value, 0, 48) : 16
			};
		}

		function normalizeTheme(theme) {
			var raw = theme || {};
			var mode = raw.mode === 'dark' ? 'dark' : 'light';
			var preset = typeof raw.preset === 'string' && raw.preset ? raw.preset : 'default';
			var palette = preset !== 'custom' ? getPresetPalette(mode, preset) : null;

			return {
				mode: mode,
				auto_daylight: !!raw.auto_daylight,
				preset: preset,
				primary: normalizeHex(palette ? palette.primary : raw.primary, '#ffffff'),
				secondary: normalizeHex(palette ? palette.secondary : raw.secondary, '#0f172a'),
				accent: normalizeHex(palette ? palette.accent : raw.accent, '#2563eb'),
				radius_tl: clamp(raw.radius_tl != null ? raw.radius_tl : 16, 0, 48),
				radius_tr: clamp(raw.radius_tr != null ? raw.radius_tr : 16, 0, 48),
				radius_br: clamp(raw.radius_br != null ? raw.radius_br : 16, 0, 48),
				radius_bl: clamp(raw.radius_bl != null ? raw.radius_bl : 16, 0, 48)
			};
		}

		function themeMatchesPreset(theme, preset) {
			var palette = getPresetPalette(theme.mode, preset);
			if (!palette) {
				return false;
			}

			return normalizeHex(theme.primary, palette.primary) === normalizeHex(palette.primary, palette.primary)
				&& normalizeHex(theme.secondary, palette.secondary) === normalizeHex(palette.secondary, palette.secondary)
				&& normalizeHex(theme.accent, palette.accent) === normalizeHex(palette.accent, palette.accent);
		}

		function resolveAutoThemeMode() {
			var now = new Date();
			var hour = now.getHours();

			return (hour >= 7 && hour < 19) ? 'light' : 'dark';
		}

		function getEffectiveTheme(theme) {
			var normalizedTheme = normalizeTheme(theme);
			var effectiveMode = normalizedTheme.auto_daylight ? resolveAutoThemeMode() : normalizedTheme.mode;
			var effectiveTheme = {
				mode: effectiveMode,
				auto_daylight: normalizedTheme.auto_daylight,
				preset: normalizedTheme.preset,
				primary: normalizedTheme.primary,
				secondary: normalizedTheme.secondary,
				accent: normalizedTheme.accent,
				radius_tl: normalizedTheme.radius_tl,
				radius_tr: normalizedTheme.radius_tr,
				radius_br: normalizedTheme.radius_br,
				radius_bl: normalizedTheme.radius_bl
			};

			if (normalizedTheme.preset !== 'custom') {
				var palette = getPresetPalette(effectiveMode, normalizedTheme.preset);

				if (palette) {
					effectiveTheme.primary = normalizeHex(palette.primary, normalizedTheme.primary);
					effectiveTheme.secondary = normalizeHex(palette.secondary, normalizedTheme.secondary);
					effectiveTheme.accent = normalizeHex(palette.accent, normalizedTheme.accent);
				}
			}

			return effectiveTheme;
		}

		function writeThemeControls(theme) {
			var displayTheme = getEffectiveTheme(theme);

			if (modeSelect) {
				modeSelect.value = theme.mode;
			}

			if (autoThemeInput) {
				autoThemeInput.checked = !!theme.auto_daylight;
			}

			if (presetSelect) {
				presetSelect.value = theme.preset;
			}

			Object.keys(colorInputs).forEach(function (key) {
				if (colorInputs[key]) {
					colorInputs[key].value = displayTheme[key];
				}
				if (colorValueNodes[key]) {
					colorValueNodes[key].textContent = normalizeHex(displayTheme[key], '#000000').toUpperCase();
				}
			});

			Object.keys(radiusInputs).forEach(function (key) {
				if (radiusInputs[key]) {
					radiusInputs[key].value = theme[key];
				}
			});

			syncDashboardTokenControls();
		}

		function markDashboardReady() {
			if (!root || dashboardReadyFired) {
				return;
			}

			dashboardReadyFired = true;
			root.classList.remove('authica-dashboard-preload');
			root.classList.add('authica-dashboard-ready');

			if (document.body && document.body.classList) {
				document.body.classList.add('authica-dashboard-ready');
			}

			if (typeof window.CustomEvent === 'function') {
				document.dispatchEvent(new window.CustomEvent('authica:dashboard-ready'));
			}
		}

		function queueDashboardReady() {
			window.requestAnimationFrame(function () {
				window.requestAnimationFrame(markDashboardReady);
			});
		}

		function applyThemePreview(theme) {
			if (!root) {
				return;
			}

			var normalizedTheme = normalizeTheme(theme);
			var effectiveTheme = getEffectiveTheme(normalizedTheme);
			var tokens = computeThemeTokens(effectiveTheme);
			var targets = [root];

			syncDashboardPreviewMode(effectiveTheme.mode);

			dashboardPreviewBridges.forEach(function (bridge) {
				targets.push(bridge);
			});

			if (document.body && document.body.classList.contains('authica-admin-ui-page')) {
				targets.push(document.body);
			}

			if (document.body && document.body.classList) {
				document.body.classList.remove('authica-admin-ui-mode-light', 'authica-admin-ui-mode-dark');
				document.body.classList.add(tokens.colorScheme === 'dark' ? 'authica-admin-ui-mode-dark' : 'authica-admin-ui-mode-light');
			}

			if (root && root.classList) {
				root.classList.remove('authica-admin-ui-mode-light', 'authica-admin-ui-mode-dark');
				root.classList.add(tokens.colorScheme === 'dark' ? 'authica-admin-ui-mode-dark' : 'authica-admin-ui-mode-light');
			}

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
				document.dispatchEvent(new window.CustomEvent('authica:dashboard-theme-preview', {
					detail: {
						tokens: tokens,
						theme: effectiveTheme,
						storedTheme: normalizedTheme
					}
				}));
			}
		}

		function captureThemeDraft(theme) {
			var normalizedTheme = normalizeTheme(theme);
			themeDrafts[normalizedTheme.mode] = normalizedTheme;
			return normalizedTheme;
		}

		function initializeThemeDrafts(theme) {
			var normalizedTheme = normalizeTheme(theme);
			var lightTheme = {
				mode: 'light',
				auto_daylight: normalizedTheme.auto_daylight,
				preset: normalizedTheme.preset,
				radius_tl: normalizedTheme.radius_tl,
				radius_tr: normalizedTheme.radius_tr,
				radius_br: normalizedTheme.radius_br,
				radius_bl: normalizedTheme.radius_bl
			};
			var darkTheme = {
				mode: 'dark',
				auto_daylight: normalizedTheme.auto_daylight,
				preset: normalizedTheme.preset,
				radius_tl: normalizedTheme.radius_tl,
				radius_tr: normalizedTheme.radius_tr,
				radius_br: normalizedTheme.radius_br,
				radius_bl: normalizedTheme.radius_bl
			};

			if (normalizedTheme.preset === 'custom') {
				lightTheme.preset = 'custom';
				darkTheme.preset = 'custom';
				lightTheme.primary = normalizedTheme.mode === 'light' ? normalizedTheme.primary : (getPresetPalette('light', 'default') || {}).primary;
				lightTheme.secondary = normalizedTheme.mode === 'light' ? normalizedTheme.secondary : (getPresetPalette('light', 'default') || {}).secondary;
				lightTheme.accent = normalizedTheme.mode === 'light' ? normalizedTheme.accent : (getPresetPalette('light', 'default') || {}).accent;
				darkTheme.primary = normalizedTheme.mode === 'dark' ? normalizedTheme.primary : (getPresetPalette('dark', 'default') || {}).primary;
				darkTheme.secondary = normalizedTheme.mode === 'dark' ? normalizedTheme.secondary : (getPresetPalette('dark', 'default') || {}).secondary;
				darkTheme.accent = normalizedTheme.mode === 'dark' ? normalizedTheme.accent : (getPresetPalette('dark', 'default') || {}).accent;
			}

			themeDrafts.light = normalizeTheme(lightTheme);
			themeDrafts.dark = normalizeTheme(darkTheme);
			captureThemeDraft(normalizedTheme);
		}

		function getCurrentThemeState() {
			if (themeState && typeof themeState === 'object' && themeState.mode) {
				return normalizeTheme(themeState);
			}

			return normalizeTheme(readThemeControls());
		}

		function syncThemeStateFromControls(shouldPreview) {
			if (typeof shouldPreview === 'undefined') {
				shouldPreview = true;
			}

			themeState = captureThemeDraft(readThemeControls());
			writeThemeControls(themeState);

			if (shouldPreview) {
				applyThemePreview(themeState);
			}
		}

		function applyPresetToTheme(preset, mode) {
			var currentTheme = getCurrentThemeState();
			var safeMode = mode === 'dark' ? 'dark' : 'light';
			var safePreset = preset || currentTheme.preset || (presetSelect ? presetSelect.value : 'default');
			var modeDraft = themeDrafts[safeMode] ? normalizeTheme(themeDrafts[safeMode]) : null;
			var baseTheme = {
				mode: safeMode,
				auto_daylight: currentTheme.auto_daylight,
				preset: safePreset,
				primary: modeDraft ? modeDraft.primary : currentTheme.primary,
				secondary: modeDraft ? modeDraft.secondary : currentTheme.secondary,
				accent: modeDraft ? modeDraft.accent : currentTheme.accent,
				radius_tl: currentTheme.radius_tl,
				radius_tr: currentTheme.radius_tr,
				radius_br: currentTheme.radius_br,
				radius_bl: currentTheme.radius_bl
			};

			if (safePreset !== 'custom') {
				var palette = getPresetPalette(safeMode, safePreset) || getPresetPalette(currentTheme.mode, safePreset) || getPresetPalette(safeMode, 'default');

				if (palette) {
					baseTheme.primary = palette.primary;
					baseTheme.secondary = palette.secondary;
					baseTheme.accent = palette.accent;
				}
			} else if (modeDraft) {
				baseTheme.primary = modeDraft.primary;
				baseTheme.secondary = modeDraft.secondary;
				baseTheme.accent = modeDraft.accent;
			}

			themeState = captureThemeDraft(baseTheme);
			writeThemeControls(themeState);
			applyThemePreview(themeState);
		}

		function applyModeToTheme(mode) {
			var safeMode = mode === 'dark' ? 'dark' : 'light';
			var currentTheme = getCurrentThemeState();
			captureThemeDraft(currentTheme);
			applyPresetToTheme(currentTheme.preset || (presetSelect ? presetSelect.value : 'default'), safeMode);
		}

		function hydrateFromDom() {
			slotInputs = {};
			slotState = {};

			form.querySelectorAll('.authica-saas-side__notes-slot').forEach(function (input) {
				var slot = input.getAttribute('data-slot');
				var initialValue = input.getAttribute('data-initial-value') || input.defaultValue || '';
				slotInputs[slot] = input;
				slotState[slot] = initialValue;
				input.value = initialValue;
			});

			initialActive = activeInput.getAttribute('data-initial-active') || activeInput.value || defaultActive;
			if (initialActive !== 'i' && initialActive !== 's' && !slotInputs[initialActive]) {
				initialActive = defaultActive;
			}
			if (!hasInfoTab && initialActive === 'i') {
				initialActive = '1';
			}
		}

		function updatePayload() {
			if (!payloadInput) {
				return;
			}

			payloadInput.value = window.JSON.stringify({
				slots: slotState,
				active: activeInput.value || initialActive || defaultActive
			});
		}

		function getLength(value) {
			return Array.from(String(value || '')).length;
		}

		function getOversizedSlots() {
			return Object.keys(slotState).filter(function (slot) {
				return getLength(slotState[slot]) > maxLength;
			});
		}

		function setSaveButtonText(text) {
			if (!saveButton) {
				return;
			}

			if (saveButtonLabel) {
				saveButtonLabel.textContent = text;
				return;
			}

			saveButton.textContent = text;
		}

		function getSaveButtonText(fallback) {
			if (!saveButton) {
				return fallback || '';
			}

			if (saveButtonLabel) {
				return saveButtonLabel.textContent || fallback || '';
			}

			return saveButton.textContent || fallback || '';
		}

		function updateStatus() {
			if (!statusNode) {
				return;
			}

			var activeSlot = activeInput.value;
			var oversizedSlots = getOversizedSlots();
			var activeTooLong = oversizedSlots.indexOf(activeSlot) !== -1;
			var hasAnyTooLong = oversizedSlots.length > 0;

			statusNode.classList.toggle('is-too-long', hasAnyTooLong);

			if (activeSlot === 'i') {
				statusNode.textContent = '';
				return;
			}

			if (activeTooLong) {
				statusNode.textContent = 'This note is too long.';
				return;
			}

			if (hasAnyTooLong) {
				statusNode.textContent = 'Another note tab is too long.';
				return;
			}

			statusNode.textContent = '';
		}

		function setSaveEnabled(enabled) {
			if (!saveButton) {
				return;
			}

			var isTooLong = getOversizedSlots().length > 0;

			saveButton.disabled = !enabled || isTooLong;
			saveButton.classList.toggle('is-too-long', isTooLong);

			if (enabled && !isTooLong) {
				saveButton.removeAttribute('aria-disabled');
				setSaveButtonText(saveButton.getAttribute('data-label-default') || getSaveButtonText(''));
			} else {
				saveButton.setAttribute('aria-disabled', 'true');
				saveButton.classList.remove('is-saving');
				saveButton.classList.remove('is-saved');
				setSaveButtonText(isTooLong ? (saveButton.getAttribute('data-label-too-long') || 'Too Long') : (saveButton.getAttribute('data-label-default') || getSaveButtonText('')));
			}

			updateStatus();
		}

		function renderActive(slot) {
			var isInfo = hasInfoTab && slot === 'i';
			var isSettings = slot === 's';

			activeInput.value = slot;

			if (infoBox) {
				infoBox.hidden = !isInfo;
				infoBox.classList.toggle('is-active', isInfo);
				infoBox.classList.toggle('authica-is-active', isInfo);
			}

			if (settingsBox) {
				settingsBox.hidden = !isSettings;
				settingsBox.classList.toggle('is-active', isSettings);
				settingsBox.classList.toggle('authica-is-active', isSettings);
			}

			if (notesBox) {
				notesBox.hidden = isInfo || isSettings;
				notesBox.classList.toggle('is-active', !isInfo && !isSettings);
				notesBox.classList.toggle('authica-is-active', !isInfo && !isSettings);
			}

			if (editor) {
				editor.classList.toggle('is-hidden', isInfo || isSettings);
				editor.disabled = isInfo || isSettings;
				if (!isInfo && !isSettings && slotInputs[slot]) {
					editor.value = slotState[slot] || '';
					editor.defaultValue = slotState[slot] || '';
				} else {
					editor.value = '';
					editor.defaultValue = '';
				}
			}

			setSaveEnabled(true);
			updatePayload();
			updateStatus();

			tabButtons.forEach(function (button) {
				var isActive = button.getAttribute('data-slot') === slot;
				button.classList.toggle('authica-is-active', isActive);
				button.setAttribute('aria-selected', isActive ? 'true' : 'false');
				button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
			});
		}

		function syncCurrentEditor() {
			var slot = activeInput.value;
			if (slotInputs[slot] && editor && !editor.disabled) {
				slotState[slot] = editor.value;
				slotInputs[slot].value = editor.value;
			}
			updatePayload();
			updateStatus();
		}

		function resetToServerState() {
			form.reset();
			hydrateFromDom();
			initializeThemeDrafts(initialTheme);
			themeState = captureThemeDraft(initialTheme);
			writeThemeControls(themeState);
			applyThemePreview(themeState);
			renderActive(initialActive);
		}

		initialTheme = normalizeTheme(parseInitialTheme());
		initializeThemeDrafts(initialTheme);
		writeThemeControls(initialTheme);
		applyThemePreview(initialTheme);
		themeState = captureThemeDraft(initialTheme);
		hydrateFromDom();
		renderActive(initialActive);
		bindDashboardSelectboxSync();
		syncDashboardTokenControls();

		(function initDashboardRevealGate() {
			var analyticsWidget = root ? root.querySelector('#authica-turnstile-analytics') : null;
			var readyTimeout = null;

			function finishDashboardReveal() {
				if (readyTimeout) {
					window.clearTimeout(readyTimeout);
					readyTimeout = null;
				}

				queueDashboardReady();
			}

			if (!analyticsWidget) {
				if (document.readyState === 'complete') {
					queueDashboardReady();
				} else {
					window.addEventListener('load', queueDashboardReady, { once: true });
				}
				return;
			}

			document.addEventListener('authica:dashboard-analytics-primed', finishDashboardReveal, { once: true });

			function armRevealFallback() {
				readyTimeout = window.setTimeout(finishDashboardReveal, 1800);
			}

			if (document.readyState === 'complete') {
				armRevealFallback();
			} else {
				window.addEventListener('load', armRevealFallback, { once: true });
			}
		})();

		if (editor) {
			editor.addEventListener('input', syncCurrentEditor);
		}




		window.requestAnimationFrame(resetToServerState);
		window.setTimeout(resetToServerState, 0);
		window.addEventListener('pageshow', function () {
			window.setTimeout(resetToServerState, 0);
		});

		tabButtons.forEach(function (button) {
			button.addEventListener('click', function () {
				syncCurrentEditor();
				renderActive(button.getAttribute('data-slot'));
			});
		});

		if (modeSelect) {
			modeSelect.addEventListener('change', function () {
				applyModeToTheme(modeSelect.value);
			});
		}

		if (presetSelect) {
			presetSelect.addEventListener('change', function () {
				applyPresetToTheme(presetSelect.value, modeSelect ? modeSelect.value : getCurrentThemeState().mode);
			});
		}

		if (autoThemeInput) {
			autoThemeInput.addEventListener('change', function () {
				syncThemeStateFromControls();
			});
		}

		Object.keys(colorInputs).forEach(function (key) {
			var input = colorInputs[key];
			if (!input) {
				return;
			}

			input.addEventListener('input', function () {
				if (presetSelect && presetSelect.value !== 'custom') {
					presetSelect.value = 'custom';
				}
				syncThemeStateFromControls();
			});
		});

		Object.keys(radiusInputs).forEach(function (key) {
			var input = radiusInputs[key];
			if (!input) {
				return;
			}

			input.addEventListener('input', function () {
				input.value = clamp(input.value, 0, 48);
				syncThemeStateFromControls();
			});
		});

		var defaultButtonText = saveButton ? (saveButton.getAttribute('data-label-default') || getSaveButtonText('')) : '';
		var savingButtonText = saveButton ? (saveButton.getAttribute('data-label-saving') || 'Saving...') : 'Saving...';
		var savedButtonText = saveButton ? (saveButton.getAttribute('data-label-saved') || 'Saved') : 'Saved';

		form.addEventListener('submit', function (event) {
			event.preventDefault();
			syncCurrentEditor();
			syncThemeStateFromControls(false);

			if (!saveButton || saveButton.disabled) {
				return;
			}

			if (savedTimeout) {
				window.clearTimeout(savedTimeout);
				savedTimeout = null;
			}

			saveButton.classList.remove('is-saved');
			saveButton.classList.add('is-saving');
			setSaveButtonText(savingButtonText);

			window.fetch(window.location.href, {
				method: 'POST',
				body: new window.FormData(form),
				credentials: 'same-origin'
			}).then(function (response) {
				if (!response.ok) {
					throw new Error('Save failed');
				}
				return response.text();
			}).then(function () {
				Object.keys(slotInputs).forEach(function (slot) {
					var value = slotState[slot] || '';
					slotInputs[slot].value = value;
					slotInputs[slot].setAttribute('data-initial-value', value);
				});

				activeInput.setAttribute('data-initial-active', activeInput.value);
				initialActive = activeInput.value;
				initialTheme = normalizeTheme(themeState);
				initializeThemeDrafts(initialTheme);
				form.setAttribute('data-initial-theme', JSON.stringify(initialTheme));
				writeThemeControls(initialTheme);
				saveButton.classList.remove('is-saving');
				saveButton.classList.add('is-saved');
				setSaveButtonText(savedButtonText);
				savedTimeout = window.setTimeout(function () {
					saveButton.classList.remove('is-saved');
					setSaveButtonText(defaultButtonText);
				}, 3000);
			}).catch(function () {
				saveButton.classList.remove('is-saving');
				saveButton.classList.remove('is-saved');
				setSaveButtonText(defaultButtonText);
			});
		});
	});
})();
