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
		root.setAttribute('data-theme', name);
		toggle.textContent = name === 'dark' ? '☀ ' + toggle.dataset.light : '☾ ' + toggle.dataset.dark;
	}
	theme(store.get('almanak-theme') === 'dark' ? 'dark' : 'light');
	toggle.addEventListener('click', () => {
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
	byId('fontInc').addEventListener('click', () => resize(0.06));
	byId('fontDec').addEventListener('click', () => resize(-0.06));

	const links = Array.from(document.querySelectorAll('#tocList a'));
	const targets = links.map((a) => byId(decodeURIComponent(a.hash.slice(1)))).filter(Boolean);
	function onScroll() {
		const height = root.scrollHeight - window.innerHeight;
		byId('progressBar').style.width = (height > 0 ? Math.min(100, (window.scrollY / height) * 100) : 0) + '%';
		let current = targets[0] ? targets[0].id : '';
		targets.forEach((el) => { if (el.getBoundingClientRect().top <= 130) { current = el.id; } });
		links.forEach((a) => a.classList.toggle('active', decodeURIComponent(a.hash.slice(1)) === current));
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();
}());
