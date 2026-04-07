(function () {
	'use strict';


	function isDesktopLinuxPlatform() {
		var ua = window.navigator.userAgent || '';
		var platform = (window.navigator.userAgentData && window.navigator.userAgentData.platform) || window.navigator.platform || '';
		var maxTouchPoints = typeof window.navigator.maxTouchPoints === 'number' ? window.navigator.maxTouchPoints : 0;
		var isLinux = /Linux|X11/i.test(ua) || /Linux/i.test(platform);

		/* Guard against iPadOS/macOS odd platform reporting; these classes are only for desktop Linux. */
		if (/Mac|iPhone|iPad|iPod/i.test(platform) || (/Macintosh/i.test(ua) && maxTouchPoints > 1)) {
			return false;
		}

		return isLinux;
	}

	function isLinuxFirefox() {
		var ua = window.navigator.userAgent || '';
		var isFirefox = /Firefox\//.test(ua) && !/Seamonkey\//i.test(ua);

		return isDesktopLinuxPlatform() && isFirefox;
	}

	function isDesktopWindowsPlatform() {
		var ua = window.navigator.userAgent || '';
		var platform = (window.navigator.userAgentData && window.navigator.userAgentData.platform) || window.navigator.platform || '';

		return /Win/i.test(platform) || /Windows/i.test(ua);
	}

	function isWindowsFirefox() {
		var ua = window.navigator.userAgent || '';
		var isFirefox = /Firefox\//.test(ua) && !/Seamonkey\//i.test(ua);

		return isDesktopWindowsPlatform() && isFirefox;
	}

	function isLinuxChromium() {
		return isDesktopLinuxPlatform() && isChromiumBrowser();
	}

	function applyPlatformClasses() {
		var pages = document.querySelectorAll('.wrap.authica-saas-admin.authica-ui-scope');

		if (!pages.length) {
			return;
		}

		pages.forEach(function (page) {
			page.classList.toggle('authica-ui-firefox-linux', isLinuxFirefox());
			page.classList.toggle('authica-ui-firefox-windows', isWindowsFirefox());
			page.classList.toggle('authica-ui-chromium-linux', isLinuxChromium());
		});
	}

	function markScopedPagesReady() {
		document.querySelectorAll('.wrap.authica-saas-admin.authica-ui-scope.authica-dashboard-preload').forEach(function (page) {
			page.classList.remove('authica-dashboard-preload');
			page.classList.add('authica-dashboard-ready');
		});
	}

	function queueScopedPagesReady() {
		window.requestAnimationFrame(function () {
			window.requestAnimationFrame(markScopedPagesReady);
		});
	}

	applyPlatformClasses();

	function getSubmitFeedbackButton(form) {
		return form ? form.querySelector('[data-authica-ui-submit-feedback-button]') : null;
	}

	function getButtonLabelNode(button) {
		return button ? (button.querySelector('.authica-ui-btn__label') || button) : null;
	}

	function setButtonLabelText(button, text) {
		var labelNode = getButtonLabelNode(button);

		if (labelNode) {
			labelNode.textContent = text;
		}
	}

	function bindSubmitFeedbackForm(form) {
		var button;
		var defaultText;
		var savingText;
		var savedText;
		var savedTimeout = null;

		if (!form || form.getAttribute('data-authica-ui-submit-feedback-bound') === '1') {
			return;
		}

		button = getSubmitFeedbackButton(form);

		if (!button) {
			return;
		}

		form.setAttribute('data-authica-ui-submit-feedback-bound', '1');

		defaultText = button.getAttribute('data-label-default') || 'Save Changes';
		savingText = button.getAttribute('data-label-saving') || 'Saving...';
		savedText = button.getAttribute('data-label-saved') || 'Saved';

		form.addEventListener('submit', function (event) {
			var formAction;
			var formData;
			var submitter;

			if (!window.fetch || !window.FormData || button.disabled) {
				return;
			}

			event.preventDefault();

			if (savedTimeout) {
				window.clearTimeout(savedTimeout);
				savedTimeout = null;
			}

			formAction = form.getAttribute('action') || window.location.href;
			formData = new window.FormData(form);
			submitter = event.submitter || document.activeElement || null;

			if (submitter && submitter.form === form && submitter.name && !formData.has(submitter.name)) {
				formData.append(submitter.name, submitter.value || '1');
			}

			button.classList.remove('is-saved');
			button.classList.add('is-saving');
			setButtonLabelText(button, savingText);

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
				button.classList.remove('is-saving');
				button.classList.add('is-saved');
				setButtonLabelText(button, savedText);

				savedTimeout = window.setTimeout(function () {
					button.classList.remove('is-saved');
					setButtonLabelText(button, defaultText);
				}, 3000);
			}).catch(function () {
				button.classList.remove('is-saving');
				button.classList.remove('is-saved');
				setButtonLabelText(button, defaultText);
			});
		});
	}

	function initSubmitFeedbackForms() {
		document.querySelectorAll('form[data-authica-ui-submit-feedback]').forEach(bindSubmitFeedbackForm);
	}


	function getTrigger(dropdown) {
		return dropdown ? dropdown.querySelector('.authica-ui-dropdown-trigger, .authica-ui-selectbox, .authica-ui-menu-btn') : null;
	}

	function getMenu(dropdown) {
		if (!dropdown) {
			return null;
		}

		return dropdown._authicaUiPortaledMenu || dropdown.querySelector('.authica-ui-select-demo__menu');
	}

	function getDropdownPortalRoot(dropdown) {
		var scopeRoot;
		var popupRoot;

		if (!dropdown || !dropdown.closest) {
			return document.body;
		}

		scopeRoot = dropdown.closest('.wrap.authica-saas-admin.authica-ui-scope');

		if (!scopeRoot) {
			return document.body;
		}

		popupRoot = scopeRoot.querySelector('.authica-ui-popup-root');

		if (!popupRoot) {
			popupRoot = document.createElement('div');
			popupRoot.className = 'authica-ui-popup-root';
			scopeRoot.appendChild(popupRoot);
		}

		return popupRoot;
	}

	function ensureDropdownMenuPortal(dropdown) {
		var menu;
		var menuRoot;

		if (!dropdown || !shouldUseFixedDropdownMenu(dropdown)) {
			return getMenu(dropdown);
		}

		if (dropdown._authicaUiPortaledMenu) {
			return dropdown._authicaUiPortaledMenu;
		}

		menu = dropdown.querySelector('.authica-ui-select-demo__menu');

		if (!menu) {
			return null;
		}

		menuRoot = getDropdownPortalRoot(dropdown);
		dropdown._authicaUiPortaledMenu = menu;
		menu.dataset.authicaUiPortaled = '1';
		menuRoot.appendChild(menu);

		return menu;
	}

	function getOptions(dropdown) {
		var menu;

		if (!dropdown) {
			return [];
		}

		menu = getMenu(dropdown);

		if (menu) {
			return Array.prototype.slice.call(menu.querySelectorAll('.authica-ui-select-demo__option'));
		}

		return Array.prototype.slice.call(dropdown.querySelectorAll('.authica-ui-select-demo__option'));
	}

	function isMenuPopup(dropdown) {
		return !!(dropdown && dropdown.hasAttribute('data-authica-ui-menu-popup'));
	}

	function shouldUseFixedDropdownMenu(dropdown) {
		return !!(dropdown && dropdown.hasAttribute('data-authica-ui-dropdown-fixed'));
	}

	function getPopupAlignment(dropdown) {
		var align;

		if (!dropdown) {
			return 'right';
		}

		align = (dropdown.getAttribute('data-authica-ui-popup-align') || '').toLowerCase();

		if (align === 'left') {
			return 'left';
		}

		return 'right';
	}

	function clearMenuPositionStyles(menu) {
		if (!menu) {
			return;
		}

		['position', 'top', 'left', 'right', 'bottom', 'width', 'min-width', 'max-width', 'z-index', 'display'].forEach(function (propertyName) {
			menu.style.removeProperty(propertyName);
		});
	}

	function positionFixedDropdownMenu(dropdown) {
		var trigger;
		var menu;
		var rect;
		var top;
		var left;
		var width;
		var menuWidth;

		if (!dropdown || !dropdown.classList.contains('authica-is-open')) {
			return;
		}

		trigger = getTrigger(dropdown);
		menu = getMenu(dropdown);

		if (!trigger || !menu) {
			return;
		}

		rect = trigger.getBoundingClientRect();
		top = Math.round(rect.bottom + 2);

		menu.style.setProperty('position', 'fixed', 'important');
		menu.style.setProperty('top', top + 'px', 'important');
		menu.style.setProperty('right', 'auto', 'important');
		menu.style.setProperty('bottom', 'auto', 'important');
		menu.style.setProperty('z-index', '10000', 'important');

		if (isMenuPopup(dropdown)) {
			menu.style.setProperty('width', 'max-content', 'important');
			menu.style.setProperty('min-width', 'max-content', 'important');
			menu.style.setProperty('max-width', 'none', 'important');
			menuWidth = Math.round(menu.offsetWidth);

			if (getPopupAlignment(dropdown) === 'left') {
				left = Math.round(rect.left);
			} else {
				left = Math.round(rect.right - menuWidth);
			}

			menu.style.setProperty('left', left + 'px', 'important');
			return;
		}

		left = Math.round(rect.left);
		width = Math.round(rect.width);
		menu.style.setProperty('left', left + 'px', 'important');
		menu.style.setProperty('width', width + 'px', 'important');
		menu.style.setProperty('min-width', width + 'px', 'important');
		menu.style.setProperty('max-width', width + 'px', 'important');
	}

	
function isAuthicaUiDisabled(element) {
		if (!element) {
			return false;
		}

		return !!(
			element.disabled ||
			element.getAttribute('aria-disabled') === 'true' ||
			element.classList.contains('authica-is-disabled')
		);
	}

	function clearHoveredOption(dropdown) {
		getOptions(dropdown).forEach(function (item) {
			item.classList.remove('authica-is-hover');
		});
	}

	function setHoveredOption(dropdown, targetOption) {
		getOptions(dropdown).forEach(function (item) {
			item.classList.toggle('authica-is-hover', item === targetOption);
		});
	}

	function clearSelectboxPostSelectionOffset(dropdown) {
		var valueNode;
		var arrowNode;

		if (!dropdown) {
			return;
		}

		valueNode = dropdown.querySelector('.authica-ui-selectbox__value');
		arrowNode = dropdown.querySelector('.authica-ui-selectbox__arrow');

		if (valueNode) {
			valueNode.style.removeProperty('top');
		}

		if (arrowNode) {
			arrowNode.style.removeProperty('top');
		}
	}


	function closeDropdown(dropdown) {
		var trigger;
		var menu;

		if (!dropdown) {
			return;
		}

		dropdown.classList.remove('authica-is-open');
		clearHoveredOption(dropdown);

		trigger = getTrigger(dropdown);
		menu = getMenu(dropdown);

		if (trigger) {
			trigger.setAttribute('aria-expanded', 'false');
		}

		if (menu) {
			menu.hidden = true;
			clearMenuPositionStyles(menu);
		}

		/* Keep a stable closed resting state until the dropdown is opened again. */
			}

	function focusElementWithoutScroll(element) {
		if (!element || typeof element.focus !== 'function') {
			return;
		}

		try {
			element.focus({ preventScroll: true });
		} catch (error) {
			element.focus();
		}
	}

	function focusInitialOption(dropdown, direction) {
		var options = getOptions(dropdown);
		var selected;
		var target;

		if (!options.length) {
			return;
		}

		if (isMenuPopup(dropdown)) {
			target = direction < 0 ? options[options.length - 1] : options[0];
		} else {
			selected = options.find(function (item) {
				return item.classList.contains('authica-is-selected');
			});
			target = selected || options[0];
		}

		if (target) {
			focusElementWithoutScroll(target);
		}
	}


	function positionMenuPopup(dropdown) {
		var trigger;
		var menu;
		var left;

		if (!dropdown || !dropdown.classList.contains('authica-is-open')) {
			return;
		}

		if (shouldUseFixedDropdownMenu(dropdown)) {
			positionFixedDropdownMenu(dropdown);
			return;
		}

		if (!isMenuPopup(dropdown)) {
			return;
		}

		trigger = getTrigger(dropdown);
		menu = getMenu(dropdown);

		if (!trigger || !menu) {
			return;
		}

		clearMenuPositionStyles(menu);
		menu.style.right = 'auto';

		if (getPopupAlignment(dropdown) === 'left') {
			left = 0;
		} else {
			left = trigger.offsetWidth - menu.offsetWidth;
		}

		menu.style.left = left + 'px';
	}

	function openDropdown(dropdown, direction) {
		var trigger;
		var menu;

		if (!dropdown || dropdown.classList.contains('authica-is-disabled')) {
			return;
		}

		closeOpenDropdowns(dropdown);

				dropdown.classList.add('authica-is-open');
		trigger = getTrigger(dropdown);
		menu = getMenu(dropdown);

		if (trigger) {
			trigger.setAttribute('aria-expanded', 'true');
		}

		if (menu) {
			menu.hidden = false;
			menu.style.setProperty('display', 'block', 'important');
		}

		window.requestAnimationFrame(function () {
			positionMenuPopup(dropdown);
		});

		focusInitialOption(dropdown, direction || 1);
	}

	function selectOption(dropdown, option, restoreFocus) {
		var value;
		var valueNode;
		var trigger;
		var previousValue;
		var nativeSelect;
		var nativeChanged;
		var changeEvent;

		if (!dropdown || !option) {
			return;
		}

		trigger = getTrigger(dropdown);

		if (isMenuPopup(dropdown)) {
			closeDropdown(dropdown);
			if (trigger && restoreFocus) {
				focusElementWithoutScroll(trigger);
			}
			return;
		}

		value = option.getAttribute('data-value');
		if (typeof value !== 'string' || value === '') {
			value = String(option.textContent || '').trim();
		}

		valueNode = dropdown.querySelector('.authica-ui-selectbox__value');
		previousValue = valueNode ? valueNode.textContent || '' : '';

		getOptions(dropdown).forEach(function (item) {
			item.classList.remove('authica-is-selected');
			item.setAttribute('aria-selected', 'false');
		});

		option.classList.add('authica-is-selected');
		option.setAttribute('aria-selected', 'true');

		if (valueNode) {
			valueNode.textContent = String(option.textContent || '').trim() || value;
		}

		if (trigger) {
			trigger.setAttribute('aria-label', String(option.textContent || '').trim() || value);
		}

		nativeSelect = dropdown.querySelector('.authica-ui-select-native');
		nativeChanged = false;

		if (nativeSelect && !nativeSelect.disabled && nativeSelect.value !== value) {
			nativeSelect.value = value;
			nativeChanged = true;
		}

		if (nativeChanged) {
			try {
				changeEvent = new Event('change', { bubbles: true });
			} catch (error) {
				changeEvent = document.createEvent('Event');
				changeEvent.initEvent('change', true, true);
			}

			nativeSelect.dispatchEvent(changeEvent);
		}

		closeDropdown(dropdown);

		if (trigger && restoreFocus) {
			focusElementWithoutScroll(trigger);
		}
	}

	function moveFocus(dropdown, direction) {
		var options = getOptions(dropdown);
		var currentIndex;
		var nextIndex;

		if (!options.length) {
			return;
		}

		currentIndex = options.indexOf(document.activeElement);
		if (currentIndex === -1) {
			currentIndex = options.findIndex(function (item) {
				return item.classList.contains('authica-is-selected');
			});
		}
		if (currentIndex === -1) {
			currentIndex = direction < 0 ? options.length : -1;
		}

		nextIndex = currentIndex + direction;
		if (nextIndex < 0) {
			nextIndex = options.length - 1;
		}
		if (nextIndex >= options.length) {
			nextIndex = 0;
		}

		focusElementWithoutScroll(options[nextIndex]);
	}

	function bindMenuHover(menu, dropdown) {
		if (!menu) {
			return;
		}

		menu.addEventListener('pointermove', function (event) {
			var option = event.target && event.target.closest ? event.target.closest('.authica-ui-select-demo__option') : null;
			if (option && menu.contains(option)) {
				setHoveredOption(dropdown, option);
			}
		});

		menu.addEventListener('mousemove', function (event) {
			var option = event.target && event.target.closest ? event.target.closest('.authica-ui-select-demo__option') : null;
			if (option && menu.contains(option)) {
				setHoveredOption(dropdown, option);
			}
		});

		getOptions(dropdown).forEach(function (option) {
			option.addEventListener('mouseenter', function () {
				setHoveredOption(dropdown, option);
			});

			option.addEventListener('mouseleave', function (event) {
				var related = event.relatedTarget && event.relatedTarget.closest ? event.relatedTarget.closest('.authica-ui-select-demo__option') : null;
				if (related && menu.contains(related)) {
					setHoveredOption(dropdown, related);
				} else {
					clearHoveredOption(dropdown);
				}
			});
		});

		menu.addEventListener('mouseleave', function () {
			clearHoveredOption(dropdown);
		});

		menu.addEventListener('pointerleave', function () {
			clearHoveredOption(dropdown);
		});
	}

	function bindDropdown(dropdown) {
		var trigger = getTrigger(dropdown);
		var menu = getMenu(dropdown);

		if (!trigger || isAuthicaUiDisabled(trigger) || dropdown.classList.contains('authica-is-disabled') || dropdown.dataset.authicaUiBound === '1') {
			return;
		}

		menu = ensureDropdownMenuPortal(dropdown) || menu;

		dropdown.dataset.authicaUiBound = '1';
		if (menu) {
			menu.hidden = true;
		}

		bindMenuHover(menu, dropdown);

		trigger.addEventListener('click', function (event) {
			event.preventDefault();
			event.stopPropagation();

			if (dropdown.classList.contains('authica-is-open')) {
				closeDropdown(dropdown);
				focusElementWithoutScroll(trigger);
			} else {
				openDropdown(dropdown, 1);
			}
		});

		trigger.addEventListener('keydown', function (event) {
			if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
				event.preventDefault();
				openDropdown(dropdown, event.key === 'ArrowDown' ? 1 : -1);
				return;
			}
			if (event.key === 'Enter' || event.key === ' ') {
				event.preventDefault();
				if (dropdown.classList.contains('authica-is-open')) {
					closeDropdown(dropdown);
				} else {
					openDropdown(dropdown, 1);
				}
				return;
			}
			if (event.key === 'Escape') {
				event.preventDefault();
				closeDropdown(dropdown);
			}
		});




		dropdown.addEventListener('click', function (event) {
			var option = event.target.closest('.authica-ui-select-demo__option');

			if (!option || !dropdown.contains(option)) {
				return;
			}

			if (isMenuPopup(dropdown)) {
				closeDropdown(dropdown);
				return;
			}

			event.preventDefault();
			event.stopPropagation();
			selectOption(dropdown, option, false);
		});

		dropdown.addEventListener('keydown', function (event) {
			var option = event.target.closest('.authica-ui-select-demo__option');
			if (!option) {
				return;
			}

			if (event.key === 'ArrowDown') {
				event.preventDefault();
				moveFocus(dropdown, 1);
				return;
			}
			if (event.key === 'ArrowUp') {
				event.preventDefault();
				moveFocus(dropdown, -1);
				return;
			}
			if (event.key === 'Enter' || event.key === ' ') {
				if (isMenuPopup(dropdown)) {
					event.preventDefault();
					option.click();
					return;
				}

				event.preventDefault();
				selectOption(dropdown, option, true);
				return;
			}
			if (event.key === 'Escape') {
				event.preventDefault();
				closeDropdown(dropdown);
				focusElementWithoutScroll(trigger);
			}
		});

		if (shouldUseFixedDropdownMenu(dropdown) && menu && menu.dataset.authicaUiMenuBound !== '1') {
			menu.dataset.authicaUiMenuBound = '1';

			menu.addEventListener('click', function (event) {
				var option = event.target.closest('.authica-ui-select-demo__option');

				if (!option || !menu.contains(option)) {
					return;
				}

				if (isMenuPopup(dropdown)) {
					closeDropdown(dropdown);
					return;
				}

				event.preventDefault();
				event.stopPropagation();
				selectOption(dropdown, option, false);
			});

			menu.addEventListener('keydown', function (event) {
				var option = event.target.closest('.authica-ui-select-demo__option');

				if (!option) {
					return;
				}

				if (event.key === 'ArrowDown') {
					event.preventDefault();
					moveFocus(dropdown, 1);
					return;
				}

				if (event.key === 'ArrowUp') {
					event.preventDefault();
					moveFocus(dropdown, -1);
					return;
				}

				if (event.key === 'Enter' || event.key === ' ') {
					if (isMenuPopup(dropdown)) {
						event.preventDefault();
						option.click();
						return;
					}

					event.preventDefault();
					selectOption(dropdown, option, true);
					return;
				}

				if (event.key === 'Escape') {
					event.preventDefault();
					closeDropdown(dropdown);
					focusElementWithoutScroll(trigger);
				}
			});
		}
	}

	function initDropdowns() {
		document.querySelectorAll('[data-authica-ui-dropdown]').forEach(bindDropdown);
	}

	function closeOpenDropdowns(exceptDropdown) {
		document.querySelectorAll('[data-authica-ui-dropdown].authica-is-open').forEach(function (dropdown) {
			if (dropdown !== exceptDropdown) {
				closeDropdown(dropdown);
			}
		});
	}

	function repositionOpenDropdowns() {
		document.querySelectorAll('[data-authica-ui-dropdown].authica-is-open').forEach(function (dropdown) {
			positionMenuPopup(dropdown);
		});
	}

	function isWithinDropdownInteractiveArea(dropdown, target) {
		var trigger;
		var menu;

		if (!dropdown || !target) {
			return false;
		}

		trigger = getTrigger(dropdown);
		menu = getMenu(dropdown);

		return !!(
			(trigger && trigger.contains(target)) ||
			(menu && menu.contains(target))
		);
	}

	function closeDropdownsForInteractionTarget(target, scopeRoot) {
		var selector = '[data-authica-ui-dropdown].authica-is-open';
		var root = scopeRoot && typeof scopeRoot.querySelectorAll === 'function' ? scopeRoot : document;

		root.querySelectorAll(selector).forEach(function (dropdown) {
			if (!isWithinDropdownInteractiveArea(dropdown, target)) {
				closeDropdown(dropdown);
			}
		});
	}

	function handleOutsideDropdownInteraction(event) {
		var target = event && event.target ? event.target : null;
		closeDropdownsForInteractionTarget(target);
	}

	function bindDropdownCloseRegions() {
		document.querySelectorAll('.authica-ui-elements-card').forEach(function (card) {
			if (!card || card.dataset.authicaUiCloseRegionBound === '1') {
				return;
			}

			card.dataset.authicaUiCloseRegionBound = '1';

			card.addEventListener('pointerdown', function (event) {
				closeDropdownsForInteractionTarget(event && event.target ? event.target : null, card);
			}, true);

			card.addEventListener('click', function (event) {
				closeDropdownsForInteractionTarget(event && event.target ? event.target : null, card);
			});
		});
	}


	function isChromiumBrowser() {
		var ua = window.navigator && window.navigator.userAgent ? window.navigator.userAgent : '';
		var vendor = window.navigator && window.navigator.vendor ? window.navigator.vendor : '';
		var isFirefox = ua.indexOf('Firefox') !== -1;
		var isEdge = ua.indexOf('Edg/') !== -1;
		var isOpera = ua.indexOf('OPR/') !== -1 || ua.indexOf('Opera') !== -1;
		var isBrave = !!(window.navigator && window.navigator.brave);
		var isChromiumBrand = vendor.indexOf('Google') !== -1 || vendor.indexOf('Brave') !== -1 || isBrave || isEdge || isOpera;

		return !isFirefox && isChromiumBrand;
	}

	/* Shell owns the visible border/fill. Chromium inputs stay borderless inside it. */
	function neutralizeChromiumFieldInput(input) {
		if (!input || input.dataset.authicaUiChromiumNeutralized === '1') {
			return;
		}

		input.dataset.authicaUiChromiumNeutralized = '1';
		[
			['outline', 'none'],
			['outline-offset', '0'],
			['box-shadow', 'none'],
			['-webkit-box-shadow', 'none'],
			['border', '0'],
			['border-color', 'transparent'],
			['background', 'transparent'],
			['background-color', 'transparent'],
			['background-image', 'none'],
			['-webkit-appearance', 'none'],
			['appearance', 'none']
		].forEach(function (pair) {
			input.style.setProperty(pair[0], pair[1], 'important');
		});

		['focus', 'blur', 'mousedown', 'mouseup', 'pointerdown', 'pointerup'].forEach(function (eventName) {
			input.addEventListener(eventName, function () {
				input.style.setProperty('outline', 'none', 'important');
				input.style.setProperty('outline-offset', '0', 'important');
				input.style.setProperty('box-shadow', 'none', 'important');
				input.style.setProperty('-webkit-box-shadow', 'none', 'important');
				input.style.setProperty('border', '0', 'important');
				input.style.setProperty('border-color', 'transparent', 'important');
			});
		});
	}


	function formatUiDateValue(value) {
		var parts;
		if (!value || !/^\d{4}-\d{2}-\d{2}$/.test(value)) {
			return value || '';
		}
		parts = value.split('-');
		return parts[1] + ' / ' + parts[2] + ' / ' + parts[0];
	}

	function syncDateboxDisplay(shell, input) {
		var display;
		var placeholder;
		var formattedValue;

		if (!shell || !input) {
			return;
		}

		display = shell.querySelector('.authica-ui-datebox-display:not(.authica-is-disabled)');
		if (!display) {
			return;
		}

		placeholder = display.getAttribute('data-authica-ui-placeholder') || input.getAttribute('placeholder') || 'mm / dd / yyyy';
		formattedValue = formatUiDateValue(input.value);
		display.textContent = formattedValue || placeholder;
	}


	function openDateboxPicker(input) {
		if (!input || input.disabled) {
			return;
		}

		try {
			if (typeof input.focus === 'function') {
				input.focus({ preventScroll: true });
			}
		} catch (err) {
			try {
				input.focus();
			} catch (focusErr) {
				// Ignore focus failures.
			}
		}

		if (typeof input.showPicker === 'function') {
			try {
				input.showPicker();
			} catch (err) {
				// Ignore browsers that block programmatic picker opening.
			}
		}
	}

	function bindFieldShell(shellSelector, inputSelector) {
		document.querySelectorAll(shellSelector).forEach(function (shell) {
			var input;

			if (!shell || shell.dataset.authicaUiTextboxBound === '1' || shell.classList.contains('authica-is-disabled')) {
				return;
			}

			input = shell.querySelector(inputSelector);
			if (!input || input.disabled) {
				return;
			}

			if (isChromiumBrowser()) {
				neutralizeChromiumFieldInput(input);
				document.documentElement.classList.add('authica-ui-browser-chromium');
			}

			if (shell.classList.contains('authica-ui-datebox-shell')) {
				var icon = shell.querySelector('.authica-ui-datebox-icon');

				syncDateboxDisplay(shell, input);

				shell.addEventListener('pointerdown', function (event) {
					if (shell.classList.contains('authica-is-disabled') || isAuthicaUiDisabled(input)) {
						return;
					}
					if (event.button !== undefined && event.button !== 0) {
						return;
					}
					event.preventDefault();
					openDateboxPicker(input);
				});

				if (icon) {
					icon.addEventListener('pointerdown', function (event) {
						if (shell.classList.contains('authica-is-disabled') || isAuthicaUiDisabled(input)) {
							return;
						}
						if (event.button !== undefined && event.button !== 0) {
							return;
						}
						event.preventDefault();
						event.stopPropagation();
						openDateboxPicker(input);
					});

					icon.addEventListener('click', function (event) {
						event.preventDefault();
						event.stopPropagation();
						openDateboxPicker(input);
					});
				}

				input.addEventListener('keydown', function (event) {
					if (event.key === 'Enter' || event.key === ' ') {
						event.preventDefault();
						openDateboxPicker(input);
					}
				});
			}

			shell.dataset.authicaUiTextboxBound = '1';

			shell.addEventListener('mouseenter', function () {
				shell.classList.add('authica-is-hover');
			});

			shell.addEventListener('mouseleave', function () {
				shell.classList.remove('authica-is-hover');
				shell.classList.remove('authica-is-active');
			});


			input.addEventListener('input', function () {
				if (shell.classList.contains('authica-ui-datebox-shell')) {
					syncDateboxDisplay(shell, input);
				}
			});

			input.addEventListener('change', function () {
				if (shell.classList.contains('authica-ui-datebox-shell')) {
					syncDateboxDisplay(shell, input);
				}
			});

			input.addEventListener('focus', function () {
				shell.classList.add('is-focus');
			});

			input.addEventListener('blur', function () {
				shell.classList.remove('is-focus');
				shell.classList.remove('authica-is-active');
			});

			input.addEventListener('mousedown', function () {
				shell.classList.add('authica-is-active');
			});

			input.addEventListener('mouseup', function () {
				shell.classList.remove('authica-is-active');
			});

			input.addEventListener('pointerdown', function () {
				shell.classList.add('authica-is-active');
			});

			input.addEventListener('pointerup', function () {
				shell.classList.remove('authica-is-active');
			});
		});
	}

	function initTextboxShells() {
		bindFieldShell('.authica-ui-textbox-shell', '.authica-ui-textbox');
		bindFieldShell('.authica-ui-numberbox-shell', '.authica-ui-numberbox');
		bindFieldShell('.authica-ui-datebox-shell', '.authica-ui-datebox');
	}



	function syncTabsetWidth(tabset) {
		var lockedWidth;

		if (!tabset) {
			return;
		}

		lockedWidth = tabset.getAttribute('data-authica-ui-tabs-lock-width');

		if (lockedWidth) {
			tabset.style.setProperty('--authica-ui-tabs-item-min-width', lockedWidth + 'px');
			return;
		}

		tabset.style.removeProperty('--authica-ui-tabs-item-min-width');

		var maxWidth = 0;

		tabset.querySelectorAll('.authica-ui-tabs__item').forEach(function (item) {
			var label = item.querySelector('.authica-ui-tabs__label') || item;
			var itemRect = item.getBoundingClientRect();
			var labelRect = label.getBoundingClientRect();
			var chromeWidth = Math.max(0, itemRect.width - labelRect.width);
			var nextWidth = Math.ceil(label.scrollWidth + chromeWidth);

			if (nextWidth > maxWidth) {
				maxWidth = nextWidth;
			}
		});

		if (maxWidth > 0) {
			tabset.style.setProperty('--authica-ui-tabs-item-min-width', maxWidth + 'px');
		}
	}

	function triggerButtonTouch(button, clientX, clientY) {
		var rect;
		var pulse;
		var diameter;
		var x;
		var y;

		if (!button || isAuthicaUiDisabled(button)) {
			return;
		}

		rect = button.getBoundingClientRect();
		x = typeof clientX === 'number' ? (clientX - rect.left) : (rect.width / 2);
		y = typeof clientY === 'number' ? (clientY - rect.top) : (rect.height / 2);
		diameter = Math.max(72, rect.height * 2.2);

		button.querySelectorAll('.authica-ui-btn__touch').forEach(function (node) {
			node.remove();
		});

		pulse = document.createElement('span');
		pulse.className = 'authica-ui-btn__touch';
		pulse.style.width = diameter + 'px';
		pulse.style.height = diameter + 'px';
		pulse.style.left = x + 'px';
		pulse.style.top = y + 'px';

		pulse.addEventListener('animationend', function () {
			pulse.remove();
		});

		button.appendChild(pulse);
	}

	function bindButtonTouchEffects() {
		document.querySelectorAll('.authica-saas-page--ui-elements button.authica-ui-btn').forEach(function (button) {
			if (!button || button.dataset.authicaUiButtonTouchBound === '1') {
				return;
			}

			button.dataset.authicaUiButtonTouchBound = '1';

			button.addEventListener('pointerdown', function (event) {
				if (isAuthicaUiDisabled(button)) {
					return;
				}

				if (event.button !== undefined && event.button !== 0) {
					return;
				}

				triggerButtonTouch(button, event.clientX, event.clientY);
			});

			button.addEventListener('click', function () {
				var targetUrl = button.getAttribute('data-authica-ui-nav-url');

				if (!targetUrl || isAuthicaUiDisabled(button)) {
					return;
				}

				window.location.href = targetUrl;
			});

			button.addEventListener('keydown', function (event) {
				if (isAuthicaUiDisabled(button)) {
					return;
				}

				if (event.key === 'Enter' || event.key === ' ') {
					triggerButtonTouch(button);
				}
			});
		});
	}


	function initTabs() {
		var tabsets = document.querySelectorAll('[data-authica-ui-tabs]');

		tabsets.forEach(function (tabset) {
			syncTabsetWidth(tabset);

			if (tabset.dataset.authicaUiTabsBound === '1') {
				return;
			}

			tabset.dataset.authicaUiTabsBound = '1';

			tabset.querySelectorAll('.authica-ui-tabs__item').forEach(function (tab) {
				tab.addEventListener('click', function () {
					if (tabset.classList.contains('authica-is-disabled') || tabset.dataset.authicaUiTabsDisabled === '1' || isAuthicaUiDisabled(tab)) {
						return;
					}

					tabset.querySelectorAll('.authica-ui-tabs__item').forEach(function (item) {
						item.classList.remove('authica-is-active');
						item.setAttribute('aria-pressed', 'false');
					});

					tab.classList.add('authica-is-active');
					tab.setAttribute('aria-pressed', 'true');
					syncTabsetWidth(tabset);
				});
			});
		});

		if (window.__authicaUiTabsResizeBound === true) {
			return;
		}

		window.__authicaUiTabsResizeBound = true;

		window.addEventListener('resize', function () {
			document.querySelectorAll('[data-authica-ui-tabs]').forEach(function (tabset) {
				syncTabsetWidth(tabset);
			});
		});
	}

	function initResizableTextareas() {
		document.querySelectorAll('[data-authica-ui-resizable-textarea]').forEach(function (shell) {
			var textarea = shell.querySelector('textarea.authica-ui-textarea');
			var handle = shell.querySelector('.authica-ui-textarea-resize-handle');
			var startX;
			var startY;
			var startWidth;
			var startHeight;

			if (!textarea || !handle || shell.dataset.authicaUiResizeBound === '1' || textarea.disabled) {
				return;
			}

			shell.dataset.authicaUiResizeBound = '1';

			handle.addEventListener('pointerdown', function (event) {
				var widthLimitSource;
				var heightLimitSource;
				var widthLimit;
				var heightLimit;

				if (textarea.disabled) {
					return;
				}

				startX = event.clientX;
				startY = event.clientY;
				startWidth = shell.offsetWidth;
				startHeight = shell.offsetHeight;
				widthLimitSource = shell.closest('.authica-ui-spec') || shell.parentElement;
				heightLimitSource = shell.closest('.authica-ui-preview') || shell.closest('.authica-ui-elements-card__body') || shell.parentElement;
				widthLimit = widthLimitSource ? Math.max(220, Math.floor(widthLimitSource.clientWidth)) : startWidth;
				heightLimit = heightLimitSource ? Math.max(70, Math.floor(heightLimitSource.scrollHeight)) : startHeight;

				event.preventDefault();
				event.stopPropagation();

				shell.classList.add('authica-is-resizing');
				handle.setPointerCapture(event.pointerId);

				function onPointerMove(moveEvent) {
					var nextWidth = Math.max(220, Math.round(startWidth + (moveEvent.clientX - startX)));
					var nextHeight = Math.max(70, Math.round(startHeight + (moveEvent.clientY - startY)));

					nextWidth = Math.min(nextWidth, widthLimit);
					nextHeight = Math.min(nextHeight, heightLimit);

					shell.style.width = nextWidth + 'px';
					shell.style.height = nextHeight + 'px';
					textarea.style.height = nextHeight + 'px';
				}

				function stopResize(endEvent) {
					shell.classList.remove('authica-is-resizing');
					handle.removeEventListener('pointermove', onPointerMove);
					handle.removeEventListener('pointerup', stopResize);
					handle.removeEventListener('pointercancel', stopResize);
					if (endEvent && typeof handle.releasePointerCapture === 'function') {
						try {
							handle.releasePointerCapture(endEvent.pointerId);
						} catch (error) {
							/* no-op */
						}
					}
				}

				handle.addEventListener('pointermove', onPointerMove);
				handle.addEventListener('pointerup', stopResize);
				handle.addEventListener('pointercancel', stopResize);
			});
		});
	}

	function initNumberboxSteppers() {
		document.querySelectorAll('.authica-ui-numberbox-shell').forEach(function (shell) {
			var input = shell.querySelector('.authica-ui-numberbox');
			var stepper = shell.querySelector('.authica-ui-numberbox-stepper');

			if (!input) {
				return;
			}

			var sanitizeNumberboxValue = function (value) {
				var cleaned = String(value || '').replace(/[^0-9-]/g, '');
				if (cleaned.indexOf('-') > 0) {
					cleaned = cleaned.replace(/-/g, '');
				}
				if ((cleaned.match(/-/g) || []).length > 1) {
					cleaned = '-' + cleaned.replace(/-/g, '');
				}
				return cleaned;
			};

			var getStepValue = function () {
				var parsed = parseInt(input.getAttribute('step') || '1', 10);
				return Number.isFinite(parsed) && parsed > 0 ? parsed : 1;
			};

			var getMinValue = function () {
				var raw = input.getAttribute('min');
				var parsed = parseInt(raw, 10);
				return Number.isFinite(parsed) ? parsed : null;
			};

			var getMaxValue = function () {
				var raw = input.getAttribute('max');
				var parsed = parseInt(raw, 10);
				return Number.isFinite(parsed) ? parsed : null;
			};

			var clampNumberboxValue = function (value) {
				var nextValue = Number.isFinite(value) ? value : 0;
				var minValue = getMinValue();
				var maxValue = getMaxValue();
				if (minValue !== null) {
					nextValue = Math.max(minValue, nextValue);
				}
				if (maxValue !== null) {
					nextValue = Math.min(maxValue, nextValue);
				}
				return nextValue;
			};

			var getNumericValue = function () {
				var parsed = parseInt(sanitizeNumberboxValue(input.value), 10);
				return clampNumberboxValue(Number.isFinite(parsed) ? parsed : 0);
			};

			var setNumericValue = function (value) {
				var nextValue = clampNumberboxValue(value);
				input.value = String(nextValue);
				input.setAttribute('aria-valuenow', input.value || '0');
			};

			var syncNumberboxValue = function () {
				setNumericValue(parseInt(sanitizeNumberboxValue(input.value), 10));
			};

			if (input.dataset.authicaUiValueBound !== '1') {
				input.dataset.authicaUiValueBound = '1';
				syncNumberboxValue();
				input.addEventListener('input', syncNumberboxValue);
				input.addEventListener('change', syncNumberboxValue);
			}

			if (shell.dataset.authicaUiNumberShellBound !== '1') {
				shell.dataset.authicaUiNumberShellBound = '1';
				shell.addEventListener('pointerdown', function (event) {
					var target = event.target;
					if (input.disabled) {
						return;
					}
					if (target === input || (stepper && stepper.contains(target))) {
						return;
					}
					if (event.button !== undefined && event.button !== 0) {
						return;
					}
					event.preventDefault();
					input.focus({ preventScroll: true });
					var len = input.value.length;
					if (typeof input.setSelectionRange === 'function') {
						try {
							input.setSelectionRange(len, len);
						} catch (error) {
							/* no-op */
						}
					}
				});
			}

			var applyStepDelta = function (delta, dispatchEvents) {
				if (input.disabled) {
					return;
				}
				setNumericValue(getNumericValue() + delta);
				if (dispatchEvents) {
					input.dispatchEvent(new Event('input', { bubbles: true }));
					input.dispatchEvent(new Event('change', { bubbles: true }));
				}
				input.focus({ preventScroll: true });
				shell.classList.add('is-focus');
				shell.classList.remove('authica-is-active');
			};

			if (input.dataset.authicaUiKeyBound !== '1') {
				input.dataset.authicaUiKeyBound = '1';
				input.addEventListener('keydown', function (event) {
					var handled = false;
					var stepValue = getStepValue();

					if (event.key === 'ArrowUp') {
						applyStepDelta(stepValue, true);
						handled = true;
					} else if (event.key === 'ArrowDown') {
						applyStepDelta(-stepValue, true);
						handled = true;
					} else if (event.key === 'PageUp') {
						applyStepDelta(stepValue * 10, true);
						handled = true;
					} else if (event.key === 'PageDown') {
						applyStepDelta(stepValue * -10, true);
						handled = true;
					} else if (event.key === 'Home') {
						var minValue = getMinValue();
						if (minValue !== null) {
							setNumericValue(minValue);
							input.dispatchEvent(new Event('input', { bubbles: true }));
							input.dispatchEvent(new Event('change', { bubbles: true }));
							handled = true;
						}
					} else if (event.key === 'End') {
						var maxValue = getMaxValue();
						if (maxValue !== null) {
							setNumericValue(maxValue);
							input.dispatchEvent(new Event('input', { bubbles: true }));
							input.dispatchEvent(new Event('change', { bubbles: true }));
							handled = true;
						}
					}

					if (handled) {
						event.preventDefault();
						event.stopPropagation();
					}
				});
			}


			shell.querySelectorAll('.authica-ui-numberbox-step').forEach(function (stepButton) {
				if (stepButton.dataset.authicaUiBound === '1') {
					return;
				}

				stepButton.dataset.authicaUiBound = '1';

				var runStep = function (event) {
					if (event) {
						event.preventDefault();
						event.stopPropagation();
					}
					if (input.disabled) {
						return;
					}

					applyStepDelta(stepButton.classList.contains('authica-ui-numberbox-step--up') ? getStepValue() : -getStepValue(), true);
				};

				stepButton.addEventListener('pointerdown', function (event) {
					shell.classList.add('authica-is-active');
					runStep(event);
				});

				stepButton.addEventListener('mousedown', function (event) {
					event.preventDefault();
				});

				stepButton.addEventListener('pointerup', function () {
					shell.classList.remove('authica-is-active');
				});

				stepButton.addEventListener('mouseup', function () {
					shell.classList.remove('authica-is-active');
				});

				stepButton.addEventListener('mouseleave', function () {
					shell.classList.remove('authica-is-active');
				});
			});
		});
	}

	function updateSliderShell(shell) {
		var input;
		var valueNode;
		var valueSuffix;
		var min;
		var max;
		var value;
		var range;
		var progress;

		if (!shell) {
			return;
		}

		input = shell.querySelector('input[data-authica-ui-slider-input]');
		valueNode = shell.querySelector('[data-authica-ui-slider-value]');
		valueSuffix = valueNode ? String(valueNode.getAttribute('data-authica-ui-slider-suffix') || '%') : '%';

		if (!input) {
			return;
		}

		min = parseFloat(input.min);
		max = parseFloat(input.max);
		value = parseFloat(input.value);

		if (!isFinite(min)) {
			min = 0;
		}

		if (!isFinite(max) || max <= min) {
			max = min + 100;
		}

		if (!isFinite(value)) {
			value = min;
		}

		range = max - min;
		progress = range > 0 ? ((value - min) / range) * 100 : 0;
		progress = Math.max(0, Math.min(100, progress));

		shell.style.setProperty('--authica-ui-slider-progress', progress + '%');

		if (valueNode) {
			valueNode.textContent = Math.round(value) + valueSuffix;
		}
	}

	function bindSliderShell(shell) {
		var input;

		if (!shell || shell.dataset.authicaUiSliderBound === '1') {
			return;
		}

		input = shell.querySelector('input[data-authica-ui-slider-input]');
		if (!input) {
			return;
		}

		shell.dataset.authicaUiSliderBound = '1';
		updateSliderShell(shell);

		input.addEventListener('input', function () {
			updateSliderShell(shell);
		});

		input.addEventListener('change', function () {
			updateSliderShell(shell);
		});
	}

	function initSliders() {
		document.querySelectorAll('[data-authica-ui-slider]').forEach(bindSliderShell);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			applyPlatformClasses();
			initDropdowns();
			bindDropdownCloseRegions();
			initTextboxShells();
			initNumberboxSteppers();
		initSliders();
			initSliders();
			initResizableTextareas();
			initTabs();
			bindButtonTouchEffects();
			initSubmitFeedbackForms();
			queueScopedPagesReady();
		});
	} else {
		applyPlatformClasses();
		initDropdowns();
		bindDropdownCloseRegions();
		initTextboxShells();
		initNumberboxSteppers();
		initResizableTextareas();
		initTabs();
		bindButtonTouchEffects();
		initSubmitFeedbackForms();
		queueScopedPagesReady();
	}

	document.addEventListener('pointerdown', handleOutsideDropdownInteraction, true);
	document.addEventListener('focusin', handleOutsideDropdownInteraction);
	window.addEventListener('resize', repositionOpenDropdowns);
	window.addEventListener('scroll', repositionOpenDropdowns, true);
	document.addEventListener('click', handleOutsideDropdownInteraction);

	document.addEventListener('keydown', function (event) {
		if (event.key !== 'Escape') {
			return;
		}

		document.querySelectorAll('[data-authica-ui-dropdown].authica-is-open').forEach(closeDropdown);
	});

	window.addEventListener('resize', function () {
		document.querySelectorAll('[data-authica-ui-dropdown].authica-is-open').forEach(function (dropdown) {
			positionMenuPopup(dropdown);
		});
	});
})();
