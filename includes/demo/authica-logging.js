(function () {
	'use strict';

	function onReady(fn) {
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', fn);
		} else {
			fn();
		}
	}

	onReady(function () {
		var cfg = (typeof AuthicaLoggingUI !== 'undefined' && AuthicaLoggingUI) ? AuthicaLoggingUI : {};

		var selectId = cfg.limitSelectId || 'authica_log_limit';
		var formId   = cfg.limitFormId   || 'authica-log-limit-form';
		var pageName = cfg.pageInputName || 'authica_log_page';
		var resetVal = cfg.resetPageTo   || '1';

		var chartBars = document.querySelectorAll('.authica-logging-chart__bar[data-height]');
		var progressBars = document.querySelectorAll('.authica-logging-bar > span[data-width]');
		var barGroups = document.querySelectorAll('.authica-logging-bars');
		var prefersReducedMotion = false;

		var syncValueColumnWidths = function () {
			barGroups.forEach(function (group) {
				var maxWidth = 0;

				group.querySelectorAll('.authica-logging-bar__row > strong').forEach(function (valueNode) {
					var width = Math.ceil(valueNode.getBoundingClientRect().width);

					if (width > maxWidth) {
						maxWidth = width;
					}
				});

				if (maxWidth > 0) {
					group.style.setProperty('--authica-logging-value-width', maxWidth + 'px');
				} else {
					group.style.removeProperty('--authica-logging-value-width');
				}
			});
		};

		if (window.matchMedia) {
			try {
				prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			} catch (e) {
				prefersReducedMotion = false;
			}
		}

		var resetReportVisuals = function () {
			chartBars.forEach(function (bar) {
				bar.style.transition = 'none';
				bar.style.height = '6px';
				void bar.offsetHeight;
				bar.style.removeProperty('transition');
			});

			progressBars.forEach(function (bar) {
				bar.style.transition = 'none';
				bar.style.width = '0';
				void bar.offsetWidth;
				bar.style.removeProperty('transition');
			});
		};

		var applyReportVisuals = function () {
			chartBars.forEach(function (bar) {
				var raw = parseFloat(bar.getAttribute('data-height') || '0');
				if (!isFinite(raw) || raw < 0) {
					raw = 0;
				}
				bar.style.height = raw + 'px';
			});

			progressBars.forEach(function (bar) {
				var raw = parseFloat(bar.getAttribute('data-width') || '0');
				if (!isFinite(raw)) {
					raw = 0;
				}
				raw = Math.max(0, Math.min(100, raw));
				bar.style.width = raw + '%';
			});
		};

		syncValueColumnWidths();

		if (document.fonts && document.fonts.ready) {
			document.fonts.ready.then(function () {
				syncValueColumnWidths();
			});
		}

		window.addEventListener('resize', syncValueColumnWidths);

		if (prefersReducedMotion) {
			applyReportVisuals();
		} else if (chartBars.length || progressBars.length) {
			resetReportVisuals();
			window.setTimeout(function () {
				window.requestAnimationFrame(function () {
					applyReportVisuals();
					syncValueColumnWidths();
				});
			}, 80);
		}

		var select = document.getElementById(selectId);
		var form   = document.getElementById(formId);

		if (!select || !form) return;

		select.addEventListener('change', function () {
			// When changing limit, always go back to page 1.
			var pageInput = form.querySelector('input[name="' + pageName + '"]');
			if (pageInput) {
				pageInput.value = resetVal;
			}

			form.submit();
		});
	});
})();
