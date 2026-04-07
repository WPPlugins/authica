(function () {
	'use strict';

	function markReady() {
		var root = document.querySelector('.wrap.authica-saas-admin.authica-saas-page--brute');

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

	if ('loading' === document.readyState) {
		document.addEventListener('DOMContentLoaded', function () {
			removeSkipPreloadParam();
			queueReady();
		});
	} else {
		removeSkipPreloadParam();
		queueReady();
	}
})();
