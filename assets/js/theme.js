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

	// Tagesleiste über dem Programmplan (nur auf der Tagesübersicht)
	function dayTabs() {
		var list = document.getElementById('calcms_list');
		var title = document.querySelector('header.entry-header h1');
		if (!list || !title || title.textContent.trim() !== 'Programm') return;
		var nav = document.createElement('nav');
		nav.className = 'day-tabs';
		nav.setAttribute('aria-label', 'Tage');
		var shown = (location.pathname.match(/sendungen\/(\d{4}-\d{2}-\d{2})\.html/) || [])[1];
		var pad = function (n) { return String(n).padStart(2, '0'); };
		for (var i = 0; i < 6; i++) {
			var d = new Date();
			d.setDate(d.getDate() + i);
			var iso = d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
			var text = d.toLocaleDateString('de-DE', { weekday: 'short', day: 'numeric', month: 'short' }).replace(/\.,/, ',').replace(/\.$/, '');
			var a = document.createElement('a');
			a.href = '/programm/sendungen/' + iso + '.html';
			a.textContent = i === 0 ? 'Heute (' + text + ')' : text;
			if (shown ? shown === iso : i === 0) a.setAttribute('aria-current', 'date');
			nav.append(a);
		}
		if (document.getElementById('calcms_calendar')) {
			var cal = document.createElement('a');
			cal.href = '#calcms_calendar';
			cal.className = 'to-calendar';
			cal.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>';
			cal.setAttribute('aria-label', 'Zum Kalender');
			nav.append(cal);
		}
		list.before(nav);
	}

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
		dayTabs();
		styleCapsules();
	});
})();
