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
})();
