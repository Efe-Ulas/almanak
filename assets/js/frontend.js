(function () {
	'use strict';
	const root = document.documentElement;
	const byId = (id) => document.getElementById(id);
	const store = {
		get(key) { try { return localStorage.getItem(key); } catch (e) { return null; } },
		set(key, value) { try { localStorage.setItem(key, value); } catch (e) { /* private mode */ } },
	};

	const toggle = byId('themeToggle');
	function theme(name) {
		if (!toggle) { return; }
		root.setAttribute('data-theme', name);
		toggle.textContent = name === 'dark' ? '☀ ' + toggle.dataset.light : '☾ ' + toggle.dataset.dark;
	}
	theme(store.get('almanak-theme') === 'dark' ? 'dark' : 'light');
	toggle?.addEventListener('click', () => {
		const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
		theme(next);
		store.set('almanak-theme', next);
	});

	let size = 1.03;
	const resize = (step) => {
		const content = byId('articleContent');
		size = Math.min(1.27, Math.max(0.91, size + step));
		if (content) {
			content.style.setProperty('--reading-size', size.toFixed(2) + 'rem');
		}
	};
	byId('fontInc')?.addEventListener('click', () => resize(0.06));
	byId('fontDec')?.addEventListener('click', () => resize(-0.06));

	// Chart tabs.
	document.querySelectorAll('.chart-panel').forEach((panel) => {
		panel.querySelectorAll('.chart-tab').forEach((tab) => tab.addEventListener('click', () => {
			panel.querySelectorAll('.chart-tab').forEach((t) => t.classList.toggle('active', t === tab));
			panel.querySelectorAll('[data-pane]').forEach((p) => { p.hidden = p.dataset.pane !== tab.dataset.tab; });
		}));
	});

	// Chronology and archive filters: a row per data attribute, plus the archive's search box.
	document.querySelectorAll('.almanak-filterable').forEach((box) => {
		const items = Array.from(box.querySelectorAll('.timeline-item, .archive-card'));
		const chosen = {};
		let query = '';
		const fold = (text) => text.toLocaleLowerCase('tr-TR');
		const apply = () => {
			let shown = 0;
			items.forEach((item) => {
				const visible = Object.keys(chosen).every((key) => !chosen[key] || (item.dataset[key] || '') === chosen[key])
					&& (!query || fold(item.textContent).includes(query));
				item.classList.toggle('hidden', !visible);
				shown += visible ? 1 : 0;
			});
			const counter = box.querySelector('.almanak-shown');
			if (counter) { counter.textContent = shown; }
		};
		box.querySelectorAll('.filter-row[data-filter]').forEach((row) => {
			row.querySelectorAll('button').forEach((button) => button.addEventListener('click', () => {
				chosen[row.dataset.filter] = button.dataset.value;
				row.querySelectorAll('button').forEach((b) => b.classList.toggle('active', b === button));
				apply();
			}));
		});
		const search = box.querySelector('input[type="search"]');
		if (search) { search.addEventListener('input', () => { query = fold(search.value.trim()); apply(); }); }
	});

	// In the site theme: keep the section menu below a header that stays on screen, on the page's own background.
	const menu = document.querySelector('.almanak-nav');
	if (menu) {
		let top = byId('wpadminbar') && getComputedStyle(byId('wpadminbar')).position === 'fixed' ? byId('wpadminbar').offsetHeight : 0;
		document.querySelectorAll('body header, body .site-header, body .wp-block-template-part > *').forEach((el) => {
			const style = getComputedStyle(el);
			if (!menu.closest('.almanak-embed').contains(el) && (style.position === 'fixed' || style.position === 'sticky') && el.offsetHeight < 240) {
				top = Math.max(top, (parseFloat(style.top) || 0) + el.offsetHeight);
			}
		});
		root.style.setProperty('--almanak-top', top + 'px');
		for (let el = menu; el; el = el.parentElement) {
			const colour = getComputedStyle(el).backgroundColor;
			if (colour !== 'transparent' && colour !== 'rgba(0, 0, 0, 0)' && el !== menu) {
				menu.style.setProperty('--almanak-surface', colour);
				break;
			}
		}
	}

	const links = Array.from(document.querySelectorAll('#tocList a'));
	const targets = links.map((a) => byId(decodeURIComponent(a.hash.slice(1)))).filter(Boolean);
	function onScroll() {
		const height = root.scrollHeight - window.innerHeight;
		const bar = byId('progressBar');
		if (bar) bar.style.width = (height > 0 ? Math.min(100, (window.scrollY / height) * 100) : 0) + '%';
		let current = targets[0] ? targets[0].id : '';
		targets.forEach((el) => { if (el.getBoundingClientRect().top <= 130) { current = el.id; } });
		links.forEach((a) => a.classList.toggle('active', decodeURIComponent(a.hash.slice(1)) === current));
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();
}());
