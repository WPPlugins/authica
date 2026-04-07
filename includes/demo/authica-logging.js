(function () {
	'use strict';

	var scopeSelector = '.wrap.authica-saas-admin.authica-saas-page--logging';
	var saveButtonSelector = '[data-authica-ui-submit-feedback-button="1"]';

	function onReady(fn) {
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', fn);
		} else {
			fn();
		}
	}

	function markReady() {
		var root = document.querySelector(scopeSelector);

		if (!root) {
			return;
		}

		root.classList.remove('authica-dashboard-preload');
		root.classList.add('authica-dashboard-ready');
	}

	function removeSkipPreloadParam() {
		var url;

		if (!window.history || typeof window.history.replaceState !== 'function') {
			return;
		}

		try {
			url = new window.URL(window.location.href);
		} catch (error) {
			return;
		}

		if (url.searchParams.get('authica_skip_preload') !== '1') {
			return;
		}

		url.searchParams.delete('authica_skip_preload');
		window.history.replaceState({}, document.title, url.toString());
	}

	function queueReady() {
		window.requestAnimationFrame(function () {
			window.requestAnimationFrame(markReady);
		});
	}

	function getButtonLabel(button) {
		if (!button) {
			return null;
		}

		return button.querySelector('.authica-ui-btn__label') || button;
	}

	function setButtonText(button, text) {
		var label = getButtonLabel(button);

		if (label) {
			label.textContent = text;
		}
	}

	function initSaveButtonBehavior() {
		var root = document.querySelector(scopeSelector);

		if (!root) {
			return;
		}

		root.querySelectorAll(saveButtonSelector).forEach(function (saveButton) {
			var form = saveButton.closest('form');
			var defaultText;
			var savingText;
			var savedText;
			var savedTimeout = null;

			if (!form || form.dataset.authicaLoggingSaveBound === '1') {
				return;
			}

			form.dataset.authicaLoggingSaveBound = '1';
			defaultText = saveButton.getAttribute('data-label-default') || 'Save Changes';
			savingText = saveButton.getAttribute('data-label-saving') || 'Saving...';
			savedText = saveButton.getAttribute('data-label-saved') || 'Saved';

			form.addEventListener('submit', function (event) {
				var formAction;
				var formData;

				if (!saveButton || saveButton.disabled || !form.contains(saveButton)) {
					return;
				}

				event.preventDefault();

				if (savedTimeout) {
					window.clearTimeout(savedTimeout);
					savedTimeout = null;
				}

				formAction = form.getAttribute('action') || window.location.href;
				formData = new window.FormData(form);

				saveButton.classList.remove('is-saved');
				saveButton.classList.add('is-saving');
				setButtonText(saveButton, savingText);

				window.fetch(formAction, {
					method: 'POST',
					body: formData,
					credentials: 'same-origin'
				}).then(function (response) {
					if (!response.ok) {
						throw new Error('Save failed');
					}

					return response.text();
				}).then(function () {
					saveButton.classList.remove('is-saving');
					saveButton.classList.add('is-saved');
					setButtonText(saveButton, savedText);

					savedTimeout = window.setTimeout(function () {
						saveButton.classList.remove('is-saved');
						setButtonText(saveButton, defaultText);
					}, 3000);
				}).catch(function () {
					saveButton.classList.remove('is-saving');
					saveButton.classList.remove('is-saved');
					setButtonText(saveButton, defaultText);
				});
			});
		});
	}

	onReady(function () {
		var cfg = (typeof AuthicaLoggingUI !== 'undefined' && AuthicaLoggingUI) ? AuthicaLoggingUI : {};
		var selectId = cfg.limitSelectId || 'authica_log_limit';
		var formId = cfg.limitFormId || 'authica-log-limit-form';
		var pageName = cfg.pageInputName || 'authica_log_page';
		var resetVal = cfg.resetPageTo || '1';
		var chartBars = document.querySelectorAll('.authica-logging-chart__bar[data-height]');
		var progressBars = document.querySelectorAll('.authica-logging-bar > span[data-width]');
		var barGroups = document.querySelectorAll('.authica-logging-bars');
		var prefersReducedMotion = false;
		var select;
		var form;

		removeSkipPreloadParam();
		queueReady();
		initSaveButtonBehavior();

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

		select = document.getElementById(selectId);
		form = document.getElementById(formId);

		if (!form) {
			return;
		}

		if (!select) {
			select = form.querySelector('select[name= + selectId + ]');
		}

		if (!select) {
			return;
		}

		select.addEventListener('change', function () {
			var pageInput = form.querySelector('input[name="' + pageName + '"]');
			if (pageInput) {
				pageInput.value = resetVal;
			}

			form.submit();
		});
	});
})();
