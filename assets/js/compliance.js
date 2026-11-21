/*
 * Cookie consent + form consent guard (DPDP Act 2023).
 *
 * - Non-essential trackers (Google Analytics, Statcounter) are loaded ONLY
 *   after the visitor clicks "Accept". The choice is stored in a first-party
 *   cookie (cci_cookie_consent) for 180 days and can be changed at any time
 *   via the "Cookie Settings" link in the footer.
 * - Pages declare their trackers with:
 *     window.cciTrackers = { ga: 'UA-XXXX' };
 *     <span data-statcounter="PROJECT/0/SECURITY/0"></span>
 * - Forms marked with data-consent-form will not submit unless the
 *   checkbox marked data-consent-required is ticked.
 */
(function () {
	'use strict';

	var COOKIE = 'cci_cookie_consent';
	var MAX_AGE = 60 * 60 * 24 * 180; // 180 days
	var trackersLoaded = false;

	function getConsent() {
		var m = document.cookie.match(new RegExp('(?:^|; )' + COOKIE + '=([^;]*)'));
		return m ? decodeURIComponent(m[1]) : null;
	}

	function setConsent(value) {
		var secure = location.protocol === 'https:' ? '; Secure' : '';
		document.cookie = COOKIE + '=' + encodeURIComponent(value) +
			'; path=/; max-age=' + MAX_AGE + '; SameSite=Lax' + secure;
	}

	function deleteAnalyticsCookies() {
		var names = document.cookie.split(';');
		var host = location.hostname;
		var domains = ['', host, '.' + host, '.' + host.replace(/^www\./, '')];
		for (var i = 0; i < names.length; i++) {
			var name = names[i].split('=')[0].replace(/^\s+/, '');
			if (/^(_ga|_gid|_gat|sc_is_visitor_unique|is_unique)/.test(name)) {
				for (var d = 0; d < domains.length; d++) {
					document.cookie = name + '=; path=/; max-age=0' +
						(domains[d] ? '; domain=' + domains[d] : '');
				}
			}
		}
	}

	function loadTrackers() {
		if (trackersLoaded) { return; }
		trackersLoaded = true;
		var t = window.cciTrackers || {};

		// Google Analytics (gtag.js)
		if (t.ga) {
			var s = document.createElement('script');
			s.async = true;
			s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(t.ga);
			document.head.appendChild(s);
			window.dataLayer = window.dataLayer || [];
			window.gtag = function () { window.dataLayer.push(arguments); };
			window.gtag('js', new Date());
			window.gtag('config', t.ga, { anonymize_ip: true });
		}

		// Statcounter (image counter; same project/security code as before)
		var sc = document.querySelectorAll('[data-statcounter]');
		for (var i = 0; i < sc.length; i++) {
			var img = document.createElement('img');
			img.className = 'statcounter';
			img.alt = 'website statistics';
			img.src = 'https://c.statcounter.com/' + sc[i].getAttribute('data-statcounter') + '/';
			sc[i].appendChild(img);
		}
	}

	function hideBanner() {
		var b = document.getElementById('cookie-banner');
		if (b) { b.parentNode.removeChild(b); }
	}

	function policyUrl() {
		var el = document.querySelector('[data-privacy-url]');
		return el ? el.getAttribute('data-privacy-url') : 'privacy-policy.html';
	}

	function showBanner() {
		hideBanner();
		var b = document.createElement('div');
		b.id = 'cookie-banner';
		b.setAttribute('role', 'dialog');
		b.setAttribute('aria-live', 'polite');
		b.setAttribute('aria-label', 'Cookie consent');
		b.innerHTML =
			'<div class="cookie-inner">' +
			'<p>We use essential cookies to make this website work. With your permission, we would also like to use ' +
			'analytics cookies (Google Analytics and Statcounter) to understand how visitors use the site. ' +
			'These are not set unless you click &ldquo;Accept&rdquo;. You can change your choice at any time via ' +
			'&ldquo;Cookie Settings&rdquo; in the footer. See our <a href="' + policyUrl() + '#cookies">Privacy Policy</a>.</p>' +
			'<button type="button" class="cookie-accept">Accept</button>' +
			'<button type="button" class="cookie-reject">Reject</button>' +
			'</div>';
		document.body.appendChild(b);

		b.querySelector('.cookie-accept').onclick = function () {
			setConsent('accepted');
			hideBanner();
			loadTrackers();
		};
		b.querySelector('.cookie-reject').onclick = function () {
			var wasLoaded = trackersLoaded;
			setConsent('rejected');
			deleteAnalyticsCookies();
			hideBanner();
			if (wasLoaded) { location.reload(); }
		};
	}

	// Public hook for the footer "Cookie Settings" link
	window.cciCookieSettings = function () {
		showBanner();
		return false;
	};

	function initFormGuards() {
		var forms = document.querySelectorAll('form[data-consent-form]');
		for (var i = 0; i < forms.length; i++) {
			(function (form) {
				form.addEventListener('submit', function (e) {
					var box = form.querySelector('[data-consent-required]');
					var err = form.querySelector('.consent-error');
					if (box && !box.checked) {
						e.preventDefault();
						if (e.stopImmediatePropagation) { e.stopImmediatePropagation(); }
						if (err) { err.style.display = 'block'; }
						box.focus();
						return false;
					}
					if (err) { err.style.display = 'none'; }
				}, true);
			})(forms[i]);
		}
	}

	function init() {
		var consent = getConsent();
		if (consent === 'accepted') {
			loadTrackers();
		} else if (consent !== 'rejected') {
			showBanner();
		}
		initFormGuards();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
