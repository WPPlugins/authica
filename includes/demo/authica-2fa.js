(function () {
	'use strict';

	var scopeSelector = '.wrap.authica-saas-admin.authica-saas-page--2fa.is-free';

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

	if ('loading' === document.readyState) {
		document.addEventListener('DOMContentLoaded', queueReady);
	} else {
		queueReady();
	}
})();
