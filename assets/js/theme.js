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

	// Live-Knöpfe: spielen den Stream in der Seite, immer nur einen; ohne JavaScript bleiben es Links
	var current = null; // { audio, button, label }
	function stop() {
		if (!current) return;
		var old = current;
		current = null;
		old.audio.pause();
		old.audio.removeAttribute('src'); // beim nächsten Start neu verbinden, damit es live bleibt
		old.button.setAttribute('aria-pressed', 'false');
		old.button.textContent = old.label;
	}
	function start(button) {
		var audio = new Audio(button.href);
		var mine = { audio: audio, button: button, label: button.textContent };
		// Fehler eines schon gestoppten Players ignorieren
		var fail = function () { if (current === mine) window.location = button.href; };
		current = mine;
		audio.addEventListener('error', fail);
		audio.play().then(function () {
			if (current !== mine) return;
			button.setAttribute('aria-pressed', 'true');
			button.textContent = 'Pause';
		}, fail);
	}
	document.querySelectorAll('.live-button').forEach(function (button) {
		button.addEventListener('click', function (event) {
			event.preventDefault();
			var wasActive = current && current.button === button;
			stop();
			if (!wasActive) start(button);
		});
	});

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

	// Kalender nachladen, falls die Seite ihn nicht schon vom Server enthält
	function loadCalendar() {
		if (!window.calcms || !calcms.content) return;
		var box = calcms.content('calcms_calendar');
		if (!box || box.querySelector('table')) return;
		var d = new Date();
		var pad = function (n) { return String(n).padStart(2, '0'); };
		var today = d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
		calcms.updateContainer('calcms_calendar', calcms.get('calendar_url') + '/' + today + '/');
	}

	// läuft nach dem DOMContentLoaded-Handler von calcms.cust.js
	document.addEventListener('DOMContentLoaded', function () {
		styleCapsules();
		loadCalendar();
	});
})();
