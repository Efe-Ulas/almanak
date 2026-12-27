'use strict';
const assert = require('assert');
const fs = require('fs');
const vm = require('vm');

const make = () => ({ dataset: { light: 'Açık', dark: 'Koyu' }, style: { setProperty(k, v) { this[k] = v; } }, handlers: {}, addEventListener(e, f) { this.handlers[e] = f; } });
const els = { themeToggle: make(), fontInc: make(), fontDec: make(), progressBar: make(), articleContent: make() };
const attrs = {};
const stored = {};
vm.runInNewContext(fs.readFileSync(__dirname + '/../assets/js/frontend.js', 'utf8'), {
	document: { documentElement: { scrollHeight: 2000, setAttribute: (k, v) => { attrs[k] = v; }, getAttribute: (k) => attrs[k] }, getElementById: (id) => els[id], querySelector: () => null, querySelectorAll: () => [] },
	window: { innerHeight: 1000, scrollY: 500, addEventListener() {} },
	localStorage: { getItem: (k) => stored[k] || null, setItem: (k, v) => { stored[k] = v; } },
});

assert.strictEqual(attrs['data-theme'], 'light');
els.themeToggle.handlers.click();
assert.strictEqual(attrs['data-theme'], 'dark');
assert.strictEqual(stored['almanak-theme'], 'dark');
for (let i = 0; i < 10; i++) { els.fontInc.handlers.click(); }
assert.strictEqual(els.articleContent.style['--reading-size'], '1.27rem');
assert.strictEqual(els.progressBar.style.width, '50%');
console.log('  ok   theme, text size and progress bar');
