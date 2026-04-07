(function () {
	'use strict';

	var scopeSelector = '.wrap.authica-saas-admin.authica-saas-page--hide-login';
	var copyButtonSelector = '.authica-hide-login-copy';

	function markReady() {
		var root = document.querySelector(scopeSelector);

		if (!root) {
			return;
		}

		root.classList.remove('authica-dashboard-preload');
		root.classList.add('authica-dashboard-ready');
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

	function copyText(text) {
		if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
			return navigator.clipboard.writeText(text);
		}

		return new Promise(function (resolve, reject) {
			var textarea = document.createElement('textarea');
			textarea.value = text;
			textarea.setAttribute('readonly', 'readonly');
			textarea.style.position = 'fixed';
			textarea.style.opacity = '0';
			document.body.appendChild(textarea);
			textarea.focus();
			textarea.select();

			try {
				if (document.execCommand('copy')) {
					resolve();
				} else {
					reject(new Error('Copy failed'));
				}
			} catch (error) {
				reject(error);
			} finally {
				document.body.removeChild(textarea);
			}
		});
	}

	function initCopyButtons() {
		var root = document.querySelector(scopeSelector);

		if (!root) {
			return;
		}

		root.querySelectorAll(copyButtonSelector).forEach(function (button) {
			var defaultText = button.getAttribute('data-label-default') || 'Copy';
			var copiedText = button.getAttribute('data-label-copied') || 'Copied';
			var timeoutId = null;

			button.addEventListener('click', function (event) {
				var targetSelector;
				var input;
				var value;

				event.preventDefault();

				if (button.disabled) {
					return;
				}

				targetSelector = button.getAttribute('data-copy-target');
				input = targetSelector ? root.querySelector(targetSelector) : null;
				value = input ? input.value || input.getAttribute('value') || '' : '';

				if (!value) {
					return;
				}

				copyText(value).then(function () {
					if (timeoutId) {
						window.clearTimeout(timeoutId);
					}

					button.classList.add('is-saved');
					setButtonText(button, copiedText);

					timeoutId = window.setTimeout(function () {
						button.classList.remove('is-saved');
						setButtonText(button, defaultText);
					}, 1800);
				}).catch(function () {
					setButtonText(button, defaultText);
				});
			});
		});
	}

	if ('loading' === document.readyState) {
		document.addEventListener('DOMContentLoaded', function () {
			queueReady();
			initCopyButtons();
		});
	} else {
		queueReady();
		initCopyButtons();
	}
})();
