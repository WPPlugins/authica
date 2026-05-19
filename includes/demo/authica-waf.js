(function () {
	'use strict';

	function ready(fn) {
		if (document.readyState !== 'loading') {
			fn();
			return;
		}
		document.addEventListener('DOMContentLoaded', fn);
	}

	ready(function () {
		var page = document.querySelector('.authica-saas-page--waf');
		if (!page) {
			return;
		}

		page.classList.remove('authica-dashboard-preload');
		page.classList.add('authica-dashboard-ready');
	});
}());
