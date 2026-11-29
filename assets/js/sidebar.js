/**
 * FintLink sidebar interactions:
 * collapsible widgets, "show more" lists and saved state.
 *
 * @package FintLink
 */
(function () {
	'use strict';

	var sidebar = document.getElementById('secondary');

	if (!sidebar) {
		return;
	}

	var STORAGE_KEY = 'fintlink:sidebar:v1';
	var mobileQuery = window.matchMedia ? window.matchMedia('(max-width: 768px)') : null;
	var settings = window.fintlinkSidebarSettings || null;
	var settingItems = settings && settings.items ? settings.items : null;
	var state = readState();
	var widgetItems = [];
	var moreItems = [];

	function isDisabledValue(value) {
		return value === false || value === '0' || value === 0 || value === '';
	}

	function isItemEnabled(key) {
		if (settings && isDisabledValue(settings.enabled)) {
			return false;
		}

		if (settingItems && Object.prototype.hasOwnProperty.call(settingItems, key)) {
			return !isDisabledValue(settingItems[key]);
		}

		return true;
	}

	function readState() {
		try {
			var raw = window.localStorage.getItem(STORAGE_KEY);
			var parsed = raw ? JSON.parse(raw) : {};

			return parsed && 'object' === typeof parsed ? parsed : {};
		} catch (error) {
			return {};
		}
	}

	function writeState() {
		try {
			window.localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
		} catch (error) {
			// localStorage can be unavailable; keep the current session state in memory.
		}
	}

	function isMobile() {
		return mobileQuery ? mobileQuery.matches : window.innerWidth <= 768;
	}

	function getWidgetType(widget) {
		if (widget.querySelector('.wp-block-latest-posts, .widget_recent_entries')) {
			return 'latest-posts';
		}

		if (widget.querySelector('.wp-block-latest-comments, .widget_recent_comments')) {
			return 'comments';
		}

		if (widget.querySelector('.wp-block-archives, .widget_archive')) {
			return 'archives';
		}

		if (widget.querySelector('.wp-block-categories, .widget_categories')) {
			return 'categories';
		}

		return 'default';
	}

	function getDefaultOpen(type) {
		if ('latest-posts' === type || 'archives' === type) {
			return false;
		}

		if ('comments' === type || 'categories' === type) {
			return !isMobile();
		}

		return true;
	}

	function isFirstContent(node) {
		var sibling = node.previousSibling;

		while (sibling) {
			if (sibling.nodeType === 1) {
				return false;
			}

			if (sibling.nodeType === 3 && sibling.nodeValue.trim()) {
				return false;
			}

			sibling = sibling.previousSibling;
		}

		return true;
	}

	function getHeading(widget) {
		var directTitle = widget.querySelector(':scope > .widget-title');

		if (directTitle && isFirstContent(directTitle)) {
			return directTitle;
		}

		var groupHeading = widget.querySelector('.wp-block-group > .wp-block-heading');

		if (groupHeading && isFirstContent(groupHeading)) {
			return groupHeading;
		}

		return null;
	}

	function getHashTarget() {
		var hash = window.location.hash;

		if (!hash || hash.length < 2) {
			return null;
		}

		try {
			return document.getElementById(decodeURIComponent(hash.slice(1)));
		} catch (error) {
			return null;
		}
	}

	function setPanelState(panel, open) {
		if (open) {
			panel.removeAttribute('inert');
			panel.removeAttribute('aria-hidden');
		} else {
			panel.setAttribute('inert', '');
			panel.setAttribute('aria-hidden', 'true');
		}
	}

	function enhanceWidget(widget, index) {
		if (widget.classList.contains('widget_search') || '1' === widget.getAttribute('data-fintlink-collapse')) {
			return;
		}

		var type = getWidgetType(widget);
		var settingKey = 'default' === type ? 'other' : type;

		if (!isItemEnabled(settingKey)) {
			return;
		}

		var heading = getHeading(widget);

		if (!heading || !heading.parentElement || heading.querySelector('a, button, input, select, textarea')) {
			return;
		}

		var parent = heading.parentElement;
		var next = heading.nextSibling;
		var hasContent = false;

		while (next) {
			if (next.nodeType === 1 || (next.nodeType === 3 && next.nodeValue.trim())) {
				hasContent = true;
				break;
			}

			next = next.nextSibling;
		}

		if (!hasContent) {
			return;
		}

		var key = widget.id || 'widget-' + index;
		var panelId = 'sidebar-panel-' + key.replace(/[^a-zA-Z0-9_-]/g, '-') + '-' + index;
		var panel = document.createElement('div');
		var inner = document.createElement('div');
		var button = document.createElement('button');

		panel.className = 'widget-collapse__panel';
		panel.id = panelId;
		inner.className = 'widget-collapse__inner';
		panel.appendChild(inner);

		next = heading.nextSibling;

		while (next) {
			var following = next.nextSibling;
			inner.appendChild(next);
			next = following;
		}

		parent.insertBefore(panel, heading.nextSibling);

		button.type = 'button';
		button.className = 'sidebar-toggle';
		button.setAttribute('aria-controls', panelId);
		button.setAttribute('aria-expanded', 'true');

		while (heading.firstChild) {
			button.appendChild(heading.firstChild);
		}

		heading.appendChild(button);
		widget.setAttribute('data-fintlink-collapse', '1');
		widget.classList.add('has-collapse');

		var storedOpen = state[key];
		var open = 'boolean' === typeof storedOpen ? storedOpen : getDefaultOpen(type);
		var hashTarget = getHashTarget();

		if (hashTarget && (widget === hashTarget || widget.contains(hashTarget))) {
			open = true;
		}

		var setOpen = function (nextOpen, persist) {
			widget.classList.toggle('is-collapsed', !nextOpen);
			button.setAttribute('aria-expanded', String(nextOpen));
			setPanelState(panel, nextOpen);

			if (!nextOpen && panel.contains(document.activeElement)) {
				button.focus();
			}

			if (persist) {
				state[key] = nextOpen;
				writeState();
			}
		};

		// Apply the initial state without animating on first paint.
		panel.style.transition = 'none';
		setOpen(open, false);

		window.requestAnimationFrame(function () {
			panel.style.transition = '';
		});

		button.addEventListener('click', function () {
			setOpen(widget.classList.contains('is-collapsed'), true);
		});

		widgetItems.push({
			key: key,
			type: type,
			setOpen: setOpen,
			widget: widget
		});
	}

	function enhanceMoreButtons() {
		var buttons = sidebar.querySelectorAll('[data-sidebar-more]');

		Array.prototype.forEach.call(buttons, function (button) {
			if ('1' === button.getAttribute('data-fintlink-more')) {
				return;
			}

			var card = button.closest('.sidebar-card');

			if (!card) {
				return;
			}

			var moreKey = button.getAttribute('data-sidebar-more');
			var settingKey = 'sidebar-tags' === moreKey ? 'tags' : moreKey;

			if (!isItemEnabled(settingKey)) {
				return;
			}

			var key = 'more:' + moreKey;
			var label = button.querySelector('.sidebar-more__label');
			var storedOpen = state[key];
			var open = 'boolean' === typeof storedOpen ? storedOpen : false;

			var setOpen = function (nextOpen, persist) {
				card.classList.toggle('is-expanded', nextOpen);
				button.setAttribute('aria-expanded', String(nextOpen));

				if (label) {
					label.textContent = nextOpen ? button.getAttribute('data-less-label') : button.getAttribute('data-more-label');
				}

				if (persist) {
					state[key] = nextOpen;
					writeState();
				}
			};

			card.classList.add('has-more');
			setOpen(open, false);
			button.setAttribute('data-fintlink-more', '1');

			button.addEventListener('click', function () {
				setOpen(!card.classList.contains('is-expanded'), true);
			});

			moreItems.push({
				key: key,
				setOpen: setOpen
			});
		});
	}

	function enhanceSidebar() {
		enhanceMoreButtons();

		var widgets = sidebar.querySelectorAll(':scope > .widget');

		Array.prototype.forEach.call(widgets, enhanceWidget);
	}

	function applyResponsiveDefaults() {
		widgetItems.forEach(function (item) {
			if ('boolean' !== typeof state[item.key]) {
				item.setOpen(getDefaultOpen(item.type), false);
			}
		});
	}

	function expandHashTarget() {
		var target = getHashTarget();

		if (!target) {
			return;
		}

		widgetItems.forEach(function (item) {
			if (item.widget === target || item.widget.contains(target)) {
				item.setOpen(true, false);
			}
		});
	}

	if (mobileQuery) {
		if (mobileQuery.addEventListener) {
			mobileQuery.addEventListener('change', applyResponsiveDefaults);
		} else if (mobileQuery.addListener) {
			mobileQuery.addListener(applyResponsiveDefaults);
		}
	}

	window.addEventListener('hashchange', expandHashTarget);

	window.addEventListener('storage', function (event) {
		if (event.key !== STORAGE_KEY) {
			return;
		}

		state = readState();

		widgetItems.forEach(function (item) {
			item.setOpen('boolean' === typeof state[item.key] ? state[item.key] : getDefaultOpen(item.type), false);
		});

		moreItems.forEach(function (item) {
			item.setOpen('boolean' === typeof state[item.key] ? state[item.key] : false, false);
		});
	});

	enhanceSidebar();

	// Re-apply after Customizer / selective refresh replaces widget markup.
	if (window.MutationObserver) {
		var scheduled = false;
		var observer = new MutationObserver(function () {
			if (scheduled) {
				return;
			}

			scheduled = true;

			window.requestAnimationFrame(function () {
				scheduled = false;
				enhanceSidebar();
			});
		});

		observer.observe(sidebar, {
			childList: true,
			subtree: true
		});
	}
})();
