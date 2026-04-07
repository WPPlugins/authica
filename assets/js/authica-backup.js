(function () {
	'use strict';

	var rootSelector = '.wrap.authica-saas-admin.authica-ui-scope.authica-saas-page--backup';
	var restoreResetDelay = 5000;
	var deleteConfirmDelay = 5000;

	function getRoot() {
		return document.querySelector(rootSelector);
	}

	function getButtonLabel(button) {
		return button ? (button.querySelector('.authica-ui-btn__label') || button) : null;
	}

	function setButtonLabel(button, text) {
		var labelNode = getButtonLabel(button);

		if (labelNode) {
			labelNode.textContent = text;
		}
	}

	function resetButtonLabel(button, attrName) {
		var defaultLabel;

		if (!button) {
			return;
		}

		defaultLabel = button.getAttribute(attrName || 'data-label-default');

		if (defaultLabel) {
			setButtonLabel(button, defaultLabel);
		}
	}

	function clearButtonTimer(button, key) {
		var timerName = key || 'authicaResetTimer';
		var timerId;

		if (!button) {
			return;
		}

		timerId = button[timerName];

		if (timerId) {
			window.clearTimeout(timerId);
			button[timerName] = 0;
		}
	}

	function scheduleButtonReset(button, delay, key) {
		var timerName = key || 'authicaResetTimer';

		if (!button) {
			return;
		}

		clearButtonTimer(button, timerName);
		button[timerName] = window.setTimeout(function () {
			resetButtonLabel(button);
			button[timerName] = 0;
		}, delay);
	}

	function updateFileName(input) {
		var form;
		var display;
		var restoreButton;
		var emptyLabel;
		var fileName = '';

		if (!input) {
			return;
		}

		form = input.closest('.authica-backup-form--restore');
		if (!form) {
			return;
		}

		display = form.querySelector('.authica-backup-file-display');
		restoreButton = form.querySelector('[data-authica-backup-submit="restore"]');

		if (!display) {
			return;
		}

		emptyLabel = display.getAttribute('data-authica-empty-label') || 'No file selected.';

		if (input.files && input.files.length) {
			fileName = input.files[0].name || '';
		}

		display.textContent = fileName || emptyLabel;
		display.title = fileName || '';

		if (fileName && restoreButton) {
			clearButtonTimer(restoreButton, 'authicaRestoreResetTimer');
			resetButtonLabel(restoreButton, 'data-label-reset');
		}
	}

	function bindRestoreInput() {
		var root = getRoot();
		var input;

		if (!root) {
			return;
		}

		input = root.querySelector('.authica-backup-file-input');

		if (!input) {
			return;
		}

		updateFileName(input);
		input.addEventListener('change', function () {
			updateFileName(input);
		});
	}

	function bindBackupDownloadButton() {
		var root = getRoot();
		var form;
		var button;
		var busyLabel;

		if (!root) {
			return;
		}

		form = root.querySelector('.authica-backup-form--backup');
		if (!form) {
			return;
		}

		button = form.querySelector('button[type="submit"]');
		if (!button) {
			return;
		}

		busyLabel = button.getAttribute('data-label-busy');

		form.addEventListener('submit', function () {
			clearButtonTimer(button, 'authicaDownloadResetTimer');

			if (busyLabel) {
				setButtonLabel(button, busyLabel);
			}

			scheduleButtonReset(button, 2400, 'authicaDownloadResetTimer');
		});

		window.addEventListener('focus', function () {
			clearButtonTimer(button, 'authicaDownloadResetTimer');
			resetButtonLabel(button);
		});

		document.addEventListener('visibilitychange', function () {
			if (!document.hidden) {
				clearButtonTimer(button, 'authicaDownloadResetTimer');
				resetButtonLabel(button);
			}
		});
	}

	function bindRestoreForm() {
		var root = getRoot();
		var form;
		var input;
		var button;
		var busyLabel;
		var missingLabel;
		var successLabel;
		var currentLabelNode;

		if (!root) {
			return;
		}

		form = root.querySelector('.authica-backup-form--restore');
		if (!form) {
			return;
		}

		input = form.querySelector('.authica-backup-file-input');
		button = form.querySelector('[data-authica-backup-submit="restore"]');

		if (!input || !button) {
			return;
		}

		busyLabel = button.getAttribute('data-label-busy');
		missingLabel = button.getAttribute('data-label-missing') || 'Select file first';
		successLabel = button.getAttribute('data-label-success') || 'Restored';
		currentLabelNode = getButtonLabel(button);

		if (currentLabelNode && currentLabelNode.textContent === successLabel) {
			clearButtonTimer(button, 'authicaRestoreSuccessTimer');
			button.authicaRestoreSuccessTimer = window.setTimeout(function () {
				resetButtonLabel(button, 'data-label-reset');
				button.authicaRestoreSuccessTimer = 0;
			}, restoreResetDelay);
		}

		form.setAttribute('novalidate', 'novalidate');

		form.addEventListener('submit', function (event) {
			var hasFile = !!(input.files && input.files.length);

			if (!hasFile) {
				event.preventDefault();
				setButtonLabel(button, missingLabel);
				clearButtonTimer(button, 'authicaRestoreResetTimer');
				button.authicaRestoreResetTimer = window.setTimeout(function () {
					resetButtonLabel(button, 'data-label-reset');
					button.authicaRestoreResetTimer = 0;
				}, restoreResetDelay);
				return;
			}

			clearButtonTimer(button, 'authicaRestoreResetTimer');
			clearButtonTimer(button, 'authicaRestoreSuccessTimer');

			if (busyLabel) {
				setButtonLabel(button, busyLabel);
			}
		});
	}

	function bindDeleteForm() {
		var root = getRoot();
		var form;
		var button;
		var busyLabel;
		var confirmLabel;
		var successLabel;
		var currentLabelNode;

		if (!root) {
			return;
		}

		form = root.querySelector('.authica-backup-form--delete');
		if (!form) {
			return;
		}

		button = form.querySelector('[data-authica-backup-submit="delete"]');
		if (!button) {
			return;
		}

		busyLabel = button.getAttribute('data-label-busy');
		confirmLabel = button.getAttribute('data-label-confirm') || 'Click to confirm';
		successLabel = button.getAttribute('data-label-success') || 'Deleted';
		currentLabelNode = getButtonLabel(button);

		if (currentLabelNode && currentLabelNode.textContent === successLabel) {
			clearButtonTimer(button, 'authicaDeleteSuccessTimer');
			button.authicaDeleteSuccessTimer = window.setTimeout(function () {
				resetButtonLabel(button, 'data-label-reset');
				button.authicaDeleteSuccessTimer = 0;
			}, deleteConfirmDelay);
		}

		form.addEventListener('submit', function (event) {
			if (form.getAttribute('data-authica-delete-confirmed') !== '1') {
				event.preventDefault();
				clearButtonTimer(button, 'authicaDeleteConfirmTimer');
				clearButtonTimer(button, 'authicaDeleteSuccessTimer');
				form.setAttribute('data-authica-delete-confirmed', '1');
				setButtonLabel(button, confirmLabel);
				button.authicaDeleteConfirmTimer = window.setTimeout(function () {
					form.setAttribute('data-authica-delete-confirmed', '0');
					resetButtonLabel(button, 'data-label-reset');
					button.authicaDeleteConfirmTimer = 0;
				}, deleteConfirmDelay);
				return;
			}

			clearButtonTimer(button, 'authicaDeleteConfirmTimer');
			clearButtonTimer(button, 'authicaDeleteSuccessTimer');
			form.setAttribute('data-authica-delete-confirmed', '0');

			if (busyLabel) {
				setButtonLabel(button, busyLabel);
			}
		});
	}

	function clearStatusQuery() {
		var url;
		var changed = false;

		if (!window.history || !window.history.replaceState || !window.URL) {
			return;
		}

		url = new window.URL(window.location.href);

		['authica_msg', 'authica_msg_nonce'].forEach(function (key) {
			if (url.searchParams.has(key)) {
				url.searchParams.delete(key);
				changed = true;
			}
		});

		if (changed) {
			window.history.replaceState({}, document.title, url.toString());
		}
	}

	function init() {
		bindRestoreInput();
		bindBackupDownloadButton();
		bindRestoreForm();
		bindDeleteForm();
		clearStatusQuery();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
}());
