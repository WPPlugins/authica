(function () {
	'use strict';

	var scopeSelector = '.wrap.authica-saas-admin.authica-saas-page--login-methods';
	var bound = false;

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

	function initProviderPicker() {
		var picker = document.getElementById('authica-social-provider-picker');
		var rows;

		if (!picker) {
			return;
		}

		rows = Array.prototype.slice.call(document.querySelectorAll(scopeSelector + ' .authica-social-provider-row'));
		if (!rows.length) {
			return;
		}

		function applyFilter(value) {
			rows.forEach(function (row) {
				var key = String(row.getAttribute('data-provider-key') || '');
				row.style.display = ('all' === value || key === value) ? '' : 'none';
			});
		}

		picker.addEventListener('change', function () {
			applyFilter(String(picker.value || 'all'));
		});

		applyFilter(String(picker.value || 'all'));
	}

	function getWraps() {
		return Array.prototype.slice.call(document.querySelectorAll(scopeSelector + ' .authica-al-actions'));
	}

	function closeAll(exceptWrap) {
		getWraps().forEach(function (wrap) {
			if (exceptWrap && wrap === exceptWrap) {
				return;
			}
			wrap.classList.remove('is-open', 'is-up', 'is-left');
			var toggle = wrap.querySelector('.authica-al-actions-toggle');
			if (toggle) {
				toggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	function positionMenu(wrap) {
		var menu = wrap.querySelector('.authica-al-actions-menu');
		var toggle = wrap.querySelector('.authica-al-actions-toggle');
		if (!menu || !toggle) {
			return;
		}

		wrap.classList.remove('is-up', 'is-left');

		var menuRect = menu.getBoundingClientRect();
		var toggleRect = toggle.getBoundingClientRect();
		var menuH = menuRect.height || menu.offsetHeight || 0;
		var menuW = menuRect.width || menu.offsetWidth || 0;
		var viewportH = window.innerHeight || document.documentElement.clientHeight || 0;

		if ((viewportH - toggleRect.bottom) < (menuH + 12) && toggleRect.top > (menuH + 12)) {
			wrap.classList.add('is-up');
		}

		if ((toggleRect.right - menuW) < 12) {
			wrap.classList.add('is-left');
		}
	}

	function syncMagicLinksActionMenuAlignment() {
		var align = window.matchMedia('(max-width: 1400px)').matches ? 'left' : 'right';

		Array.prototype.slice.call(document.querySelectorAll(scopeSelector + ' .authica-login-methods-action-menu[data-authica-ui-dropdown]')).forEach(function (dropdown) {
			var trigger = dropdown.querySelector('.authica-ui-dropdown-trigger, .authica-ui-menu-btn');
			var menu = dropdown._authicaUiPortaledMenu || dropdown.querySelector('.authica-ui-select-demo__menu');
			var rect;
			var menuWidth;
			var left;

			dropdown.setAttribute('data-authica-ui-popup-align', align);

			if (!dropdown.classList.contains('authica-is-open') || !trigger || !menu) {
				return;
			}

			rect = trigger.getBoundingClientRect();
			menuWidth = Math.round(menu.offsetWidth || menu.getBoundingClientRect().width || 0);
			left = 'left' === align ? Math.round(rect.left) : Math.round(rect.right - menuWidth);

			menu.style.setProperty('right', 'auto', 'important');
			menu.style.setProperty('left', left + 'px', 'important');
			menu.style.setProperty('transform-origin', 'left' === align ? 'top left' : 'top right', 'important');
		});
	}

	function onDocumentClick(event) {
		var toggle = event.target.closest(scopeSelector + ' .authica-al-actions-toggle');
		if (toggle) {
			event.preventDefault();
			event.stopPropagation();

			var wrap = toggle.closest('.authica-al-actions');
			if (!wrap) {
				return;
			}

			var isOpen = wrap.classList.contains('is-open');
			closeAll();
			if (!isOpen) {
				wrap.classList.add('is-open');
				toggle.setAttribute('aria-expanded', 'true');
				positionMenu(wrap);
			}
			return;
		}

		if (!event.target.closest(scopeSelector + ' .authica-al-actions')) {
			closeAll();
		}
	}

	function onKeydown(event) {
		if ('Escape' === event.key) {
			closeAll();
		}
	}

	function onViewportChange() {
		getWraps().forEach(function (wrap) {
			if (wrap.classList.contains('is-open')) {
				positionMenu(wrap);
			}
		});
		syncMagicLinksActionMenuAlignment();
	}

	function init() {
		if (bound) {
			return;
		}
		if (!document.querySelector(scopeSelector)) {
			return;
		}

		bound = true;
		stabilizeViewportWidth();
		initTabsWidthLock();
		queueReady();
		removeSkipPreloadParam();
		initProviderPicker();
		syncMagicLinksActionMenuAlignment();
		document.addEventListener('click', onDocumentClick);
		document.addEventListener('keydown', onKeydown);
		window.addEventListener('resize', onViewportChange);
		window.addEventListener('scroll', onViewportChange, true);
	}

	if ('loading' === document.readyState) {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
