(function () {
	'use strict';

	var scopeSelector = '.wrap.authica-saas-admin.authica-saas-page--email-verification';
	var saveButtonSelector = '.authica-email-verification-save-button';
	var formSelector = '.authica-email-verification-form';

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


	function syncActionMenuAlignment() {
		var root = document.querySelector(scopeSelector);
		var align = window.matchMedia('(max-width: 782px)').matches ? 'left' : 'right';
		var didChange = false;

		if (!root) {
			return;
		}

		root.querySelectorAll('.authica-email-verification-menu[data-authica-ui-dropdown]').forEach(function (dropdown) {
			if (dropdown.getAttribute('data-authica-ui-popup-align') !== align) {
				dropdown.setAttribute('data-authica-ui-popup-align', align);
				didChange = true;
			}
		});

		if (didChange) {
			window.dispatchEvent(new window.Event('resize'));
		}
	}

	function initActionMenuAlignment() {
		syncActionMenuAlignment();
		window.addEventListener('resize', syncActionMenuAlignment);
	}

	function initSaveButtonBehavior() {
		var root = document.querySelector(scopeSelector);
		var form;
		var saveButton;
		var defaultText;
		var savingText;
		var savedText;
		var savedTimeout = null;

		if (!root) {
			return;
		}

		form = root.querySelector(formSelector);
		saveButton = root.querySelector(saveButtonSelector);

		if (!form || !saveButton) {
			return;
		}

		defaultText = saveButton.getAttribute('data-label-default') || 'Save Changes';
		savingText = saveButton.getAttribute('data-label-saving') || 'Saving...';
		savedText = saveButton.getAttribute('data-label-saved') || 'Saved';

		form.addEventListener('submit', function (event) {
			var formAction;
			var formData;

			event.preventDefault();

			if (saveButton.disabled) {
				return;
			}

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
	}

	if ('loading' === document.readyState) {
		document.addEventListener('DOMContentLoaded', function () {
			queueReady();
			initActionMenuAlignment();
			initSaveButtonBehavior();
		});
	} else {
		queueReady();
		initActionMenuAlignment();
		initSaveButtonBehavior();
	}
})();
