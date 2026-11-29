/**
 * FintLink home layout alignment:
 * keeps the featured slider bottom level with the sidebar user card.
 *
 * @package FintLink
 */
(function () {
	'use strict';

	var slider = document.querySelector('.home-slider');
	var cardBody = document.querySelector('.user-card__body');
	var searchWidget = document.querySelector('.widget_search');

	if (!slider || !cardBody) {
		return;
	}

	var desktopQuery = window.matchMedia ? window.matchMedia('(min-width: 1025px)') : null;
	var lastHeight = 0;
	var frame = 0;

	function isDesktop() {
		return desktopQuery ? desktopQuery.matches : window.innerWidth >= 1025;
	}

	function align() {
		frame = 0;

		if (!isDesktop()) {
			if (lastHeight !== 0) {
				slider.style.height = '';
				lastHeight = 0;
			}
			return;
		}

		var sliderTop = slider.getBoundingClientRect().top;
		var cardBottom = cardBody.getBoundingClientRect().bottom;
		var height = Math.round(cardBottom - sliderTop);

		if (height > 0 && height !== lastHeight) {
			slider.style.height = height + 'px';
			lastHeight = height;
		}
	}

	function schedule() {
		if (frame) {
			return;
		}

		frame = window.requestAnimationFrame(align);
	}

	if ('ResizeObserver' in window) {
		var observer = new ResizeObserver(schedule);
		observer.observe(cardBody);

		if (searchWidget) {
			observer.observe(searchWidget);
		}
	}

	window.addEventListener('resize', schedule, { passive: true });
	window.addEventListener('load', schedule);

	if (desktopQuery) {
		if (desktopQuery.addEventListener) {
			desktopQuery.addEventListener('change', schedule);
		} else if (desktopQuery.addListener) {
			desktopQuery.addListener(schedule);
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', schedule);
	} else {
		schedule();
	}
})();
