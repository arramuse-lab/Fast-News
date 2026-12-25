/**
 * Fast News Live Preview — newsroom renderer.
 *
 * Renders the sample NY-style articles from news-data.js into the Fast News
 * theme markup and provides hash routing (#story/, #section/, #search/, #home).
 */
(function () {
	'use strict';

	var DATA = window.FN_NEWS;
	if (!DATA) {
		return;
	}

	var SECTIONS = DATA.sections;
	var AUTHORS = DATA.authors;
	var ARTICLES = DATA.articles.slice().sort(function (a, b) {
		return a.date < b.date ? 1 : a.date > b.date ? -1 : 0;
	});
	var BY_SLUG = {};
	ARTICLES.forEach(function (a) {
		BY_SLUG[a.slug] = a;
	});

	var MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

	function $(sel) {
		return document.querySelector(sel);
	}

	function esc(str) {
		return String(str).replace(/[&<>"']/g, function (c) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
		});
	}

	function parseDate(iso) {
		var p = iso.split('-');
		return { y: +p[0], m: +p[1] - 1, d: +p[2] };
	}

	function longDate(iso) {
		var d = parseDate(iso);
		return MONTHS[d.m] + ' ' + d.d + ', ' + d.y;
	}

	function shortDate(iso) {
		var d = parseDate(iso);
		return MONTHS[d.m].slice(0, 3) + ' ' + d.d + ', ' + d.y;
	}

	function readingTime(article) {
		var words = article.body.replace(/<[^>]+>/g, ' ').trim().split(/\s+/).length;
		var mins = Math.max(1, Math.ceil(words / 150));
		return mins + ' min read';
	}

	function sectionName(slug) {
		return SECTIONS[slug] ? SECTIONS[slug].name : slug;
	}

	function inSection(article, slug) {
		return article.section === slug || (SECTIONS[article.section] && SECTIONS[article.section].parent === slug);
	}

	function storyHref(a) {
		return '#story/' + a.slug;
	}

	function sectionHref(slug) {
		return '#section/' + slug;
	}

	function catLink(slug) {
		return '<a class="fn-cat-link" href="' + sectionHref(slug) + '">' + esc(sectionName(slug)) + '</a>';
	}

	function metaHtml(a) {
		return '<div class="fn-card-meta">' +
			'<a class="fn-card-date-link" href="' + storyHref(a) + '"><time datetime="' + a.date + '">' + longDate(a.date) + '</time></a>' +
			'<span class="fn-meta-dot" aria-hidden="true">&middot;</span>' +
			'<span class="fn-reading-time">' + readingTime(a) + '</span>' +
			'</div>';
	}

	function slideHtml(a, i, total) {
		var eager = i === 0;
		return '<article class="fn-slide" role="group" aria-roledescription="slide" aria-label="' + (i + 1) + ' of ' + total + '" data-fn-slide>' +
			'<a class="fn-slide-media" href="' + storyHref(a) + '" tabindex="-1" aria-hidden="true">' +
				'<img class="fn-slide-img" src="' + a.image + '" alt="' + esc(a.alt) + '" width="800" height="600" ' +
				(eager ? 'loading="eager" decoding="sync" fetchpriority="high"' : 'loading="lazy" decoding="async"') + '>' +
			'</a>' +
			'<div class="fn-slide-body">' +
				'<div class="fn-card-meta-top"><span class="fn-badge fn-badge-sticky">Featured</span>' + catLink(a.section) + '</div>' +
				'<h2 class="fn-slide-title"><a href="' + storyHref(a) + '">' + esc(a.title) + '</a></h2>' +
				'<div class="fn-card-excerpt"><p>' + esc(a.excerpt) + '</p></div>' +
				'<footer class="fn-card-footer">' + metaHtml(a) + '<a class="fn-read-more" href="' + storyHref(a) + '">Read story</a></footer>' +
			'</div>' +
		'</article>';
	}

	function dotHtml(i) {
		return '<button type="button" class="fn-slider-dot' + (i === 0 ? ' is-active' : '') + '" data-fn-dot="' + i + '" aria-label="Show slide ' + (i + 1) + '" aria-current="' + (i === 0) + '"></button>';
	}

	function cardHtml(a, idx) {
		var eager = idx < 2;
		return '<article class="fn-card fn-surface">' +
			'<a class="fn-card-media" href="' + storyHref(a) + '" tabindex="-1" aria-hidden="true">' +
				'<img class="fn-card-img" src="' + a.image + '" alt="' + esc(a.alt) + '" width="800" height="600" ' +
				(eager ? 'loading="eager" decoding="async"' : 'loading="lazy" decoding="async"') + '>' +
			'</a>' +
			'<div class="fn-card-body">' +
				'<div class="fn-card-meta-top">' + catLink(a.section) + '</div>' +
				'<h2 class="fn-card-title"><a href="' + storyHref(a) + '">' + esc(a.title) + '</a></h2>' +
				'<div class="fn-card-excerpt"><p>' + esc(a.excerpt) + '</p></div>' +
				'<footer class="fn-card-footer">' + metaHtml(a) + '<a class="fn-read-more" href="' + storyHref(a) + '">Read article</a></footer>' +
			'</div>' +
		'</article>';
	}

	function miniHtml(a) {
		return '<li class="fn-mini-item">' +
			'<a class="fn-mini-thumb" href="' + storyHref(a) + '" tabindex="-1" aria-hidden="true"><img src="' + a.image + '" alt="" width="60" height="60" loading="lazy"></a>' +
			'<div class="fn-mini-body">' +
				'<a class="fn-mini-title" href="' + storyHref(a) + '">' + esc(a.title) + '</a>' +
				'<time class="fn-mini-date" datetime="' + a.date + '">' + shortDate(a.date) + '</time>' +
			'</div>' +
		'</li>';
	}

	function storyCardHtml(a) {
		return '<article class="fn-story-card fn-surface">' +
			'<a class="fn-story-media" href="' + storyHref(a) + '"><img class="fn-story-img" src="' + a.image + '" alt="" width="800" height="600" loading="lazy"></a>' +
			'<div class="fn-story-body">' +
				'<span class="fn-cat-label">' + esc(sectionName(a.section)) + '</span>' +
				'<h3 class="fn-story-title"><a href="' + storyHref(a) + '">' + esc(a.title) + '</a></h3>' +
			'</div>' +
		'</article>';
	}

	function singleHtml(a) {
		var author = AUTHORS[a.author] || { name: 'Staff', bio: '' };
		var sec = SECTIONS[a.section] || {};
		var crumbs = '<li class="fn-breadcrumb-item"><a href="#home" data-view-btn="home">Home</a></li>';
		if (sec.parent) {
			crumbs += '<li class="fn-breadcrumb-item"><span class="fn-breadcrumb-sep" aria-hidden="true">&rsaquo;</span><a href="' + sectionHref(sec.parent) + '">' + esc(sectionName(sec.parent)) + '</a></li>';
		}
		crumbs += '<li class="fn-breadcrumb-item"><span class="fn-breadcrumb-sep" aria-hidden="true">&rsaquo;</span><a href="' + sectionHref(a.section) + '">' + esc(sectionName(a.section)) + '</a></li>';
		crumbs += '<li class="fn-breadcrumb-item"><span class="fn-breadcrumb-sep" aria-hidden="true">&rsaquo;</span><span class="fn-breadcrumb-current" aria-current="page">' + esc(a.title) + '</span></li>';

		var tags = a.tags.map(function (t) {
			return '<li><a class="fn-tag-chip" href="#search/' + encodeURIComponent(t) + '">' + esc(t) + '</a></li>';
		}).join('');

		return '<nav class="fn-breadcrumbs" aria-label="Breadcrumb"><ol class="fn-breadcrumb-list">' + crumbs + '</ol></nav>' +
			'<article class="fn-single-article fn-surface">' +
				'<header class="fn-entry-header">' +
					'<div class="fn-entry-cats">' + catLink(a.section) + '</div>' +
					'<h2 class="fn-entry-title">' + esc(a.title) + '</h2>' +
					'<p class="fn-entry-dek">' + esc(a.excerpt) + '</p>' +
					'<div class="fn-entry-meta">' +
						'<span>By <a href="#search/' + encodeURIComponent(author.name) + '">' + esc(author.name) + '</a></span>' +
						'<span class="fn-meta-dot" aria-hidden="true">&middot;</span>' +
						'<time datetime="' + a.date + '">' + longDate(a.date) + '</time>' +
						'<span class="fn-meta-dot" aria-hidden="true">&middot;</span>' +
						'<span>' + readingTime(a) + '</span>' +
					'</div>' +
				'</header>' +
				'<figure class="fn-entry-hero">' +
					'<img class="fn-hero-img" src="' + a.image + '" alt="' + esc(a.alt) + '" width="800" height="600" decoding="async">' +
					'<figcaption class="fn-hero-caption">' + esc(a.caption) + '</figcaption>' +
				'</figure>' +
				'<div class="entry-content fn-entry-content">' + a.body + '</div>' +
				'<footer class="fn-entry-footer">' +
					'<span class="fn-tags-label">Tagged:</span>' +
					'<ul class="fn-tag-list">' + tags + '</ul>' +
				'</footer>' +
				'<p class="fn-demo-note">Sample article for the Fast News theme preview. All people, quotes and figures are fictional.</p>' +
			'</article>' +
			'<section class="fn-author-box fn-surface" aria-label="About the Author">' +
				'<div class="fn-author-avatar-wrap"><img class="fn-author-avatar" src="assets/images/default-avatar.svg" alt="' + esc(author.name) + '" width="64" height="64"></div>' +
				'<div class="fn-author-info">' +
					'<h3 class="fn-author-name"><a href="#search/' + encodeURIComponent(author.name) + '">' + esc(author.name) + '</a></h3>' +
					'<p class="fn-author-bio">' + esc(author.bio) + '</p>' +
				'</div>' +
			'</section>';
	}

	function navHtml() {
		var top = Object.keys(SECTIONS).filter(function (k) {
			return !SECTIONS[k].parent;
		});
		var items = '<li class="menu-item current-menu-item" data-nav-key="home"><a href="#home" data-view-btn="home">Home</a></li>';
		top.forEach(function (key) {
			var kids = Object.keys(SECTIONS).filter(function (k) {
				return SECTIONS[k].parent === key;
			});
			items += '<li class="menu-item' + (kids.length ? ' menu-item-has-children' : '') + '" data-nav-key="' + key + '">' +
				'<a href="' + sectionHref(key) + '">' + esc(SECTIONS[key].nav || sectionName(key)) + '</a>';
			if (kids.length) {
				items += '<ul class="sub-menu">' + kids.map(function (k) {
					return '<li class="menu-item" data-nav-key="' + k + '"><a href="' + sectionHref(k) + '">' + esc(sectionName(k)) + '</a></li>';
				}).join('') + '</ul>';
			}
			items += '</li>';
		});
		return items;
	}

	function topicsHtml() {
		return Object.keys(SECTIONS).map(function (key) {
			var count = ARTICLES.filter(function (a) {
				return inSection(a, key);
			}).length;
			if (!count) {
				return '';
			}
			return '<li><a class="fn-topic-chip" href="' + sectionHref(key) + '"><span>' + esc(sectionName(key)) + '</span><span class="fn-topic-count">' + count + '</span></a></li>';
		}).join('');
	}

	var featured = ARTICLES.filter(function (a) {
		return a.featured;
	}).slice(0, 5);
	var regular = ARTICLES.filter(function (a) {
		return !a.featured;
	});

	var el;
	if ((el = $('[data-news-nav]'))) el.innerHTML = navHtml();
	if ((el = $('[data-news-slides]'))) el.innerHTML = featured.map(function (a, i) {
		return slideHtml(a, i, featured.length);
	}).join('');
	if ((el = $('[data-news-dots]'))) el.innerHTML = featured.map(function (a, i) {
		return dotHtml(i);
	}).join('');
	if ((el = $('[data-news-stream]'))) el.innerHTML = regular.map(cardHtml).join('');
	if ((el = $('[data-news-recent]'))) el.innerHTML = ARTICLES.slice(0, 4).map(miniHtml).join('');
	if ((el = $('[data-news-topics]'))) el.innerHTML = topicsHtml();

	function renderSingle(a) {
		var box = $('[data-news-single]');
		if (box) box.innerHTML = singleHtml(a);
		var related = ARTICLES.filter(function (x) {
			return x.slug !== a.slug && (x.section === a.section || (SECTIONS[x.section].parent === SECTIONS[a.section].parent && SECTIONS[a.section].parent));
		});
		ARTICLES.forEach(function (x) {
			if (x.slug !== a.slug && related.indexOf(x) === -1) related.push(x);
		});
		var more = $('[data-news-more]');
		if (more) more.innerHTML = related.slice(0, 3).map(storyCardHtml).join('');
	}

	renderSingle(ARTICLES[0]);

	function setView(view) {
		if (typeof window.fnPreviewSetView === 'function') {
			window.fnPreviewSetView(view);
		}
	}

	function markNav(key) {
		document.querySelectorAll('[data-news-nav] .menu-item').forEach(function (li) {
			var k = li.getAttribute('data-nav-key');
			var match = k === key || (SECTIONS[key] && SECTIONS[key].parent === k);
			li.classList.toggle('current-menu-item', match);
		});
	}

	function showHome(opts) {
		var slider = $('[data-news-slider]');
		var archive = $('[data-news-archive]');
		var stream = $('[data-news-stream]');
		if (!opts) {
			if (slider) slider.hidden = false;
			if (archive) archive.hidden = true;
			if (stream) stream.innerHTML = regular.map(cardHtml).join('');
			markNav('home');
			document.title = DATA.site.name + ' \u2014 ' + DATA.site.tagline + ' | WordPress Theme Preview';
			setView('home');
			return;
		}
		if (slider) slider.hidden = true;
		if (archive) {
			archive.hidden = false;
			archive.innerHTML = '<h1 class="fn-archive-title">' + opts.title + '</h1>' +
				'<p class="fn-archive-desc">' + opts.desc + '</p>';
		}
		if (stream) {
			stream.innerHTML = opts.items.length
				? opts.items.map(cardHtml).join('')
				: '<section class="fn-empty-state fn-surface"><h2 class="fn-empty-title">No stories found</h2><p>Try another keyword, or browse the sections in the menu above.</p><p><a class="fn-btn fn-btn-primary" href="#home">Back to the front page</a></p></section>';
		}
		markNav(opts.navKey || '');
		document.title = opts.docTitle + ' | ' + DATA.site.name;
		setView('home');
	}

	function route() {
		var hash = decodeURIComponent(window.location.hash.replace(/^#/, ''));
		var parts = hash.split('/');
		var kind = parts[0];
		var arg = parts.slice(1).join('/');

		if (kind === 'story' && BY_SLUG[arg]) {
			var a = BY_SLUG[arg];
			renderSingle(a);
			markNav(a.section);
			document.title = a.title + ' | ' + DATA.site.name;
			setView('single');
			window.scrollTo(0, 0);
			return;
		}

		if (kind === 'section' && SECTIONS[arg]) {
			var items = ARTICLES.filter(function (x) {
				return inSection(x, arg);
			});
			var sec = SECTIONS[arg];
			showHome({
				title: esc(sec.name),
				desc: (sec.parent ? esc(sectionName(sec.parent)) + ' &rsaquo; ' : '') + items.length + (items.length === 1 ? ' story' : ' stories'),
				items: items,
				navKey: arg,
				docTitle: sec.name
			});
			window.scrollTo(0, 0);
			return;
		}

		if (kind === 'search') {
			var q = arg.trim().toLowerCase();
			var results = ARTICLES.filter(function (x) {
				var author = AUTHORS[x.author] ? AUTHORS[x.author].name : '';
				var hay = [x.title, x.excerpt, sectionName(x.section), author, x.tags.join(' ')].join(' ').toLowerCase();
				return q && hay.indexOf(q) !== -1;
			});
			showHome({
				title: 'Search results for \u201c' + esc(arg) + '\u201d',
				desc: results.length + (results.length === 1 ? ' result' : ' results'),
				items: results,
				docTitle: 'Search: ' + arg
			});
			window.scrollTo(0, 0);
			return;
		}

		if (kind === '' || kind === 'home' || kind === 'top') {
			showHome(null);
		}
	}

	window.addEventListener('hashchange', route);

	document.addEventListener('click', function (event) {
		var viewBtn = event.target.closest && event.target.closest('[data-view-btn="home"]');
		if (viewBtn && viewBtn.tagName === 'BUTTON') {
			if (window.location.hash && !/^#(home|top)$/.test(window.location.hash)) {
				window.location.hash = '#home';
			} else {
				showHome(null);
			}
			return;
		}
		var link = event.target.closest && event.target.closest('a[href^="#"]');
		if (!link) return;
		var href = link.getAttribute('href');
		if ((/^#(story|section|search)\//.test(href) || href === '#home' || href === '#top') && href === window.location.hash) {
			event.preventDefault();
			route();
		}
		var menuToggle = document.getElementById('fn-menu-toggle');
		if (menuToggle && menuToggle.getAttribute('aria-expanded') === 'true' && link.closest('#fn-primary-nav')) {
			menuToggle.click();
		}
	});

	document.addEventListener('submit', function (event) {
		var form = event.target;
		if (!form.classList || !form.classList.contains('fn-search-form')) return;
		event.preventDefault();
		var input = form.querySelector('input[type="search"]');
		var q = input ? input.value.trim() : '';
		if (!q) return;
		var popover = document.getElementById('fn-search-popover');
		var toggle = document.getElementById('fn-search-toggle');
		if (popover && !popover.hidden && toggle) toggle.click();
		window.location.hash = '#search/' + encodeURIComponent(q);
	});

	document.addEventListener('DOMContentLoaded', function () {
		if (window.location.hash) route();
	});
})();
