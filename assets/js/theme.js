(function () {
	'use strict';

	function toggle(button, target) {
		if (!button || !target) return;
		button.addEventListener('click', function () {
			var open = target.classList.toggle('is-open');
			button.setAttribute('aria-expanded', String(open));
			var field = open && target.querySelector('input[type="search"]');
			if (field) field.focus();
		});
	}
	toggle(document.querySelector('.menu-toggle'), document.getElementById('site-navigation'));
	toggle(document.querySelector('.search-toggle'), document.getElementById('header-search'));

	// Theme-Gestaltung in die calcms-Kapseln (Shadow DOM) einhängen
	function styleCapsule(id, href) {
		var host = document.getElementById(id);
		if (!host || !host.shadowRoot) return;
		var link = document.createElement('link');
		link.rel = 'stylesheet';
		link.href = href;
		host.shadowRoot.append(link);
	}
	function styleCapsules() {
		if (!window.calcmsRadio) return;
		styleCapsule('calcms_list', window.calcmsRadio.listCss);
		['calcms_calendar', 'calcms_newest_comments', 'calcms_search', 'calcms_playlist', 'coming_shows'].forEach(function (id) {
			styleCapsule(id, window.calcmsRadio.widgetCss);
		});
	}

	// läuft nach dem DOMContentLoaded-Handler von calcms.cust.js
	document.addEventListener('DOMContentLoaded', function () {
		styleCapsules();
	});
})();
