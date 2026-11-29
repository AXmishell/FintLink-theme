/**
 * FintLink interactions:
 * mobile navigation, search panel, dark mode, feed tabs, slider, back to top.
 *
 * @package FintLink
 */
(function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ---------------------------------------------------------
	 * Transparent / auto-hiding header on the home page
	 * ------------------------------------------------------- */
	var siteHeader = document.getElementById('masthead');
	var heroTrigger = document.querySelector('.header-slider__cards') || document.querySelector('.header-slider');

	if (siteHeader && heroTrigger) {
		var lastScrollY = window.scrollY;
		var heroTriggerPoint = 0;

		var measureHeroTrigger = function () {
			var rect = heroTrigger.getBoundingClientRect();
			var edge = heroTrigger.classList.contains('header-slider__cards') ? rect.top : rect.bottom;
			var stickyTop = parseFloat(window.getComputedStyle(siteHeader).top) || 0;

			heroTriggerPoint = edge + window.scrollY - stickyTop - siteHeader.offsetHeight;
		};

		var syncHeader = function (force) {
			var scrollY = window.scrollY;
			var atTop = scrollY < 10;
			var delta = scrollY - lastScrollY;

			siteHeader.classList.toggle('is-transparent', atTop);

			if (force) {
				lastScrollY = scrollY;
				siteHeader.classList.remove('is-hidden');
				return;
			}

			if (scrollY >= heroTriggerPoint && delta > 4) {
				siteHeader.classList.add('is-hidden');
			} else if (atTop || scrollY < heroTriggerPoint || delta < -4) {
				siteHeader.classList.remove('is-hidden');
			}

			lastScrollY = scrollY;
		};

		measureHeroTrigger();
		syncHeader(true);

		window.addEventListener('scroll', function () {
			syncHeader(false);
		}, { passive: true });

		window.addEventListener('resize', function () {
			measureHeroTrigger();
			syncHeader(true);
		}, { passive: true });
	}

	/* ---------------------------------------------------------
	 * Mobile navigation
	 * ------------------------------------------------------- */
	var navigation = document.getElementById('site-navigation');
	var menuToggle = document.querySelector('.menu-toggle');

	if (navigation && menuToggle) {
		var setMenu = function (open) {
			menuToggle.setAttribute('aria-expanded', String(open));
			navigation.classList.toggle('is-open', open);
		};

		menuToggle.addEventListener('click', function () {
			setMenu(menuToggle.getAttribute('aria-expanded') !== 'true');
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && navigation.classList.contains('is-open')) {
				setMenu(false);
				menuToggle.focus();
			}
		});

		window.addEventListener('resize', function () {
			if (window.innerWidth > 960 && navigation.classList.contains('is-open')) {
				setMenu(false);
			}
		});

		window.fintlinkCloseMenu = function () {
			setMenu(false);
		};
	}

	/* ---------------------------------------------------------
	 * Header search panel
	 * ------------------------------------------------------- */
	var searchToggle = document.querySelector('.search-toggle');
	var searchPanel = document.getElementById('header-search-panel');

	if (searchToggle && searchPanel) {
		var setSearch = function (open) {
			searchToggle.setAttribute('aria-expanded', String(open));
			searchPanel.hidden = !open;
			searchToggle.setAttribute(
				'aria-label',
				open
					? searchToggle.getAttribute('data-label-close') || '关闭搜索'
					: searchToggle.getAttribute('data-label-open') || '打开搜索'
			);

			if (open) {
				if (window.fintlinkCloseMenu) {
					window.fintlinkCloseMenu();
				}

				var field = searchPanel.querySelector('input[type="search"]');
				if (field) {
					field.focus();
				}
			}
		};

		searchToggle.addEventListener('click', function () {
			setSearch(searchToggle.getAttribute('aria-expanded') !== 'true');
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && !searchPanel.hidden) {
				setSearch(false);
				searchToggle.focus();
			}
		});

		document.addEventListener('click', function (event) {
			if (searchPanel.hidden) {
				return;
			}

			if (searchPanel.contains(event.target) || searchToggle.contains(event.target)) {
				return;
			}

			setSearch(false);
		});
	}

	/* ---------------------------------------------------------
	 * Dark mode
	 * ------------------------------------------------------- */
	var root = document.documentElement;
	var themeToggle = document.querySelector('.theme-toggle');

	var syncTheme = function () {
		if (!themeToggle) {
			return;
		}

		themeToggle.setAttribute('aria-pressed', root.classList.contains('dark-theme') ? 'true' : 'false');
	};

	if (themeToggle) {
		themeToggle.addEventListener('click', function () {
			root.classList.toggle('dark-theme');

			try {
				localStorage.setItem('fintlink-color-scheme', root.classList.contains('dark-theme') ? 'dark' : 'light');
			} catch (e) {}

			syncTheme();
		});
	}

	syncTheme();

	/* ---------------------------------------------------------
	 * Feed tabs
	 * ------------------------------------------------------- */
	document.querySelectorAll('.feed-tabs').forEach(function (tabs) {
		var buttons = Array.prototype.slice.call(tabs.querySelectorAll('.feed-tab'));

		if (!buttons.length) {
			return;
		}

		var activate = function (button, focus) {
			buttons.forEach(function (item) {
				var selected = item === button;
				var panel = document.getElementById(item.getAttribute('aria-controls'));

				item.classList.toggle('is-active', selected);
				item.setAttribute('aria-selected', String(selected));
				item.tabIndex = selected ? 0 : -1;

				if (panel) {
					panel.hidden = !selected;
					panel.classList.toggle('is-active', selected);
				}
			});

			if (focus) {
				button.focus();
			}
		};

		buttons.forEach(function (button, index) {
			button.addEventListener('click', function () {
				activate(button, false);
			});

			button.addEventListener('keydown', function (event) {
				var nextIndex = null;

				if (event.key === 'ArrowRight') {
					nextIndex = (index + 1) % buttons.length;
				} else if (event.key === 'ArrowLeft') {
					nextIndex = (index - 1 + buttons.length) % buttons.length;
				} else if (event.key === 'Home') {
					nextIndex = 0;
				} else if (event.key === 'End') {
					nextIndex = buttons.length - 1;
				}

				if (nextIndex !== null) {
					event.preventDefault();
					activate(buttons[nextIndex], true);
				}
			});
		});
	});

	/* ---------------------------------------------------------
	 * Header slider
	 * ------------------------------------------------------- */
	document.querySelectorAll('.header-slider').forEach(function (slider) {
		var slides = Array.prototype.slice.call(slider.querySelectorAll('.header-slide'));

		if (!slides.length) {
			return;
		}

		var current = 0;
		var timer = null;
		var interval = parseInt(slider.getAttribute('data-interval'), 10) || 4000;
		var hasMultiple = slides.length > 1;

		var setVideo = function (slide, active) {
			var video = slide.querySelector('video');

			if (!video) {
				return;
			}

			if (active && !reduceMotion) {
				var played = video.play();

				if (played && typeof played.catch === 'function') {
					played.catch(function () {});
				}
			} else {
				video.pause();
			}
		};

		var goTo = function (index) {
			current = (index + slides.length) % slides.length;

			slides.forEach(function (slide, slideIndex) {
				var active = slideIndex === current;

				slide.classList.toggle('is-active', active);
				setVideo(slide, active);
			});
		};

		var stop = function () {
			if (timer) {
				window.clearInterval(timer);
				timer = null;
			}
		};

		var start = function () {
			if (!hasMultiple || reduceMotion || document.hidden) {
				return;
			}

			stop();
			timer = window.setInterval(function () {
				goTo(current + 1);
			}, interval);
		};

		if (hasMultiple) {
			document.addEventListener('visibilitychange', function () {
				if (document.hidden) {
					stop();
				} else {
					start();
				}
			});

			var touchStartX = 0;

			slider.addEventListener('touchstart', function (event) {
				touchStartX = event.changedTouches[0].clientX;
				stop();
			}, { passive: true });

			slider.addEventListener('touchend', function (event) {
				var delta = event.changedTouches[0].clientX - touchStartX;

				if (Math.abs(delta) > 40) {
					goTo(current + (delta < 0 ? 1 : -1));
				}

				start();
			}, { passive: true });
		}

		goTo(0);
		start();
	});

	/* ---------------------------------------------------------
	 * Animated search placeholder
	 * ------------------------------------------------------- */
	document.querySelectorAll('.header-search__field').forEach(function (field) {
		var input = field.querySelector('.header-search__input');

		if (!input) {
			return;
		}

		var syncPlaceholder = function () {
			field.classList.toggle('is-filled', input.value.trim() !== '');
		};

		input.addEventListener('input', syncPlaceholder);
		syncPlaceholder();
	});

	/* ---------------------------------------------------------
	 * Featured slider
	 * ------------------------------------------------------- */
	document.querySelectorAll('.home-slider').forEach(function (slider) {
		var slides = Array.prototype.slice.call(slider.querySelectorAll('.home-slide'));
		var dots = Array.prototype.slice.call(slider.querySelectorAll('.home-slider__dot'));
		var previous = slider.querySelector('.home-slider__prev');
		var next = slider.querySelector('.home-slider__next');

		if (slides.length < 2) {
			return;
		}

		var current = 0;
		var timer = null;
		var interval = parseInt(slider.getAttribute('data-autoplay'), 10) || 5200;

		var goTo = function (index) {
			current = (index + slides.length) % slides.length;

			slides.forEach(function (slide, slideIndex) {
				var active = slideIndex === current;

				slide.classList.toggle('is-active', active);
				slide.setAttribute('aria-hidden', String(!active));
				slide.tabIndex = active ? 0 : -1;
			});

			dots.forEach(function (dot, dotIndex) {
				dot.classList.toggle('is-active', dotIndex === current);
			});
		};

		var stop = function () {
			if (timer) {
				window.clearInterval(timer);
				timer = null;
			}
		};

		var start = function () {
			if (reduceMotion || document.hidden) {
				return;
			}

			stop();
			timer = window.setInterval(function () {
				goTo(current + 1);
			}, interval);
		};

		if (previous) {
			previous.addEventListener('click', function () {
				goTo(current - 1);
				start();
			});
		}

		if (next) {
			next.addEventListener('click', function () {
				goTo(current + 1);
				start();
			});
		}

		dots.forEach(function (dot) {
			dot.addEventListener('click', function () {
				goTo(parseInt(dot.getAttribute('data-index'), 10) || 0);
				start();
			});
		});

		slider.addEventListener('mouseenter', stop);
		slider.addEventListener('mouseleave', start);
		slider.addEventListener('focusin', stop);
		slider.addEventListener('focusout', function (event) {
			if (!slider.contains(event.relatedTarget)) {
				start();
			}
		});

		document.addEventListener('visibilitychange', function () {
			if (document.hidden) {
				stop();
			} else {
				start();
			}
		});

		var touchStartX = 0;

		slider.addEventListener('touchstart', function (event) {
			touchStartX = event.changedTouches[0].clientX;
			stop();
		}, { passive: true });

		slider.addEventListener('touchend', function (event) {
			var delta = event.changedTouches[0].clientX - touchStartX;

			if (Math.abs(delta) > 40) {
				goTo(current + (delta < 0 ? 1 : -1));
			}

			start();
		}, { passive: true });

		goTo(0);
		start();
	});

	/* ---------------------------------------------------------
	 * Back to top
	 * ------------------------------------------------------- */
	var backToTop = document.querySelector('.back-to-top');

	if (backToTop) {
		var toggleBackToTop = function () {
			backToTop.classList.toggle('is-visible', window.scrollY > 480);
		};

		window.addEventListener('scroll', toggleBackToTop, { passive: true });
		toggleBackToTop();

		backToTop.addEventListener('click', function () {
			window.scrollTo({
				top: 0,
				behavior: reduceMotion ? 'auto' : 'smooth'
			});
		});
	}
})();
