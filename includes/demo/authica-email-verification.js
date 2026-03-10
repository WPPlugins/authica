document.addEventListener('DOMContentLoaded', function () {
	var wraps = Array.prototype.slice.call(document.querySelectorAll('.wrap.authica-saas-page--email-verification .authica-al-actions'));
	if (!wraps.length) {
		return;
	}

	function closeAll(exceptWrap) {
		wraps.forEach(function (wrap) {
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

		var menuRect   = menu.getBoundingClientRect();
		var toggleRect = toggle.getBoundingClientRect();
		var menuW      = menuRect.width || menu.offsetWidth || 0;
		var viewportW  = window.innerWidth || document.documentElement.clientWidth || 0;

		if ((toggleRect.right - menuW) < 12 || menuRect.right > (viewportW - 12)) {
			wrap.classList.add('is-left');
		}
	}

	wraps.forEach(function (wrap) {
		var toggle = wrap.querySelector('.authica-al-actions-toggle');
		if (!toggle) {
			return;
		}
		toggle.addEventListener('click', function (event) {
			event.preventDefault();
			event.stopPropagation();
			var isOpen = wrap.classList.contains('is-open');
			closeAll();
			if (!isOpen) {
				wrap.classList.add('is-open');
				toggle.setAttribute('aria-expanded', 'true');
				positionMenu(wrap);
			}
		});
	});

	document.addEventListener('click', function (event) {
		if (event.target.closest('.wrap.authica-saas-page--email-verification .authica-al-actions')) {
			return;
		}
		closeAll();
	});

	document.addEventListener('keydown', function (event) {
		if ('Escape' === event.key) {
			closeAll();
		}
	});

	window.addEventListener('resize', function () {
		wraps.forEach(function (wrap) {
			if (wrap.classList.contains('is-open')) {
				positionMenu(wrap);
			}
		});
	});
});
