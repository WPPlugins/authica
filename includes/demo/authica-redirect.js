document.addEventListener('DOMContentLoaded', function () {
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
});
