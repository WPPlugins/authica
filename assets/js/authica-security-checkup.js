(function () {
	'use strict';

	function animateScore(valueEl) {
		var target = parseInt(valueEl.getAttribute('data-authica-score-target') || '0', 10);
		target = Math.max(0, Math.min(100, isNaN(target) ? 0 : target));

		var start = null;
		var duration = 700;

		function step(timestamp) {
			if (start === null) {
				start = timestamp;
			}

			var progress = Math.min(1, (timestamp - start) / duration);
			var eased = 1 - Math.pow(1 - progress, 3);
			var current = Math.round(target * eased);
			valueEl.textContent = String(current);

			if (progress < 1) {
				window.requestAnimationFrame(step);
			} else {
				valueEl.textContent = String(target);
			}
		}

		valueEl.textContent = '0';
		window.requestAnimationFrame(step);
	}

	function animateBar(barEl) {
		var target = parseInt(barEl.getAttribute('data-authica-score-target') || '0', 10);
		target = Math.max(0, Math.min(100, isNaN(target) ? 0 : target));

		barEl.style.setProperty('--authica-checkup-progress', '0%');

		window.requestAnimationFrame(function () {
			window.requestAnimationFrame(function () {
				barEl.style.setProperty('--authica-checkup-progress', target + '%');
			});
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('[data-authica-checkup-score-value]').forEach(animateScore);
		document.querySelectorAll('[data-authica-checkup-score-bar]').forEach(animateBar);
	});
}());
