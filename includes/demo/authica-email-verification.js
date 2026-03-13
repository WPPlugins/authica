(function () {
	'use strict';

	var scopeSelector = '.wrap.authica-saas-page--email-verification';
	var bound = false;

	function getWraps() {
		return Array.prototype.slice.call(document.querySelectorAll(scopeSelector + ' .authica-al-actions'));
	}

	function closeAll(exceptWrap) {
		getWraps().forEach(function (wrap) {
			if (exceptWrap && wrap === exceptWrap) {
				return;
			}
			wrap.classList.remove('is-open', 'is-left');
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

		wrap.classList.remove('is-left');

		var menuRect = menu.getBoundingClientRect();
		var toggleRect = toggle.getBoundingClientRect();
		var menuW = menuRect.width || menu.offsetWidth || 0;
		var viewportW = window.innerWidth || document.documentElement.clientWidth || 0;

		if ((toggleRect.right - menuW) < 12 || menuRect.right > (viewportW - 12)) {
			wrap.classList.add('is-left');
		}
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
	}

	function init() {
		if (bound) {
			return;
		}
		if (!document.querySelector(scopeSelector)) {
			return;
		}

		bound = true;
		document.addEventListener('click', onDocumentClick);
		document.addEventListener('keydown', onKeydown);
		window.addEventListener('resize', onViewportChange);
	}

	if ('loading' === document.readyState) {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
