(function (wp) {
	'use strict';
	const el = wp.element.createElement;
	const { Fragment, useState } = wp.element;
	const { __ } = wp.i18n;
	const { registerBlockType } = wp.blocks;
	const { InnerBlocks, InspectorControls, useBlockProps, useInnerBlocksProps } = wp.blockEditor;
	const { PanelBody, TextControl, TextareaControl, SelectControl, Button } = wp.components;
	const { useSelect, useDispatch } = wp.data;
	const decode = wp.htmlEntities.decodeEntities;

	const tones = () => [
		{ label: __('Kırmızı', 'almanak'), value: 'crimson' },
		{ label: __('Mavi', 'almanak'), value: 'slate' },
		{ label: __('Turuncu', 'almanak'), value: 'amber' },
		{ label: __('Yeşil', 'almanak'), value: 'olive' },
	];

	const field = (props, name, label, extra) => el((extra && extra.multiline) ? TextareaControl : TextControl, {
		label,
		help: extra && extra.help,
		type: extra && extra.type,
		value: props.attributes[name],
		onChange: (value) => props.setAttributes({ [name]: value }),
		__nextHasNoMarginBottom: true,
		__next40pxDefaultSize: true,
	});
	const select = (value, label, options, onChange) => el(SelectControl, { label, value, options, onChange, __nextHasNoMarginBottom: true, __next40pxDefaultSize: true });
	const box = (title, ...children) => {
		const blockProps = useBlockProps({ className: 'almanak-box' });
		return el('div', blockProps, el('div', { className: 'almanak-box-title' }, title), ...children);
	};
	const inner = (options) => el('div', useInnerBlocksProps({ className: 'almanak-inner' }, options));
	const save = () => el(InnerBlocks.Content);

	const block = (name, settings) => registerBlockType('almanak/' + name, Object.assign({ apiVersion: 3, category: 'almanak', supports: { html: false }, save: () => null }, settings));

	block('section', {
		title: __('Almanak Bölümü', 'almanak'),
		icon: 'book',
		supports: { html: false, anchor: true },
		save,
		edit: (props) => box(__('Bölüm', 'almanak'),
			el('div', { className: 'almanak-row' }, field(props, 'label', __('Üst etiket', 'almanak')), field(props, 'navLabel', __('Menüdeki ad', 'almanak'))),
			field(props, 'title', __('Bölüm başlığı', 'almanak')),
			inner({})),
	});

	const container = (name, title, icon, child, childTitle) => block(name, {
		title,
		icon,
		save,
		edit: () => box(title, inner({ allowedBlocks: [child], template: [[child]], orientation: 'vertical' }), el('p', { className: 'almanak-hint' }, childTitle)),
	});
	container('stats', __('Sayı Kartları', 'almanak'), 'chart-bar', 'almanak/stat', __('Alttaki + ile yeni kart ekleyin.', 'almanak'));
	container('timeline', __('Kronoloji', 'almanak'), 'clock', 'almanak/event', __('Alttaki + ile yeni olay ekleyin.', 'almanak'));
	container('grid', __('Kart Sırası (3 sütun)', 'almanak'), 'columns', 'almanak/card', __('Eşik veya senaryo kartlarını yan yana dizer.', 'almanak'));

	block('stat', {
		title: __('Sayı Kartı', 'almanak'),
		icon: 'performance',
		parent: ['almanak/stats'],
		edit: (props) => {
			const bars = props.attributes.bars;
			const setBar = (index, key, value) => props.setAttributes({ bars: bars.map((bar, i) => (i === index ? Object.assign({}, bar, { [key]: value }) : bar)) });
			return box(__('Sayı kartı', 'almanak'),
				el('div', { className: 'almanak-row' }, field(props, 'label', __('Etiket', 'almanak')), field(props, 'badge', __('Rozet (kaynak, tarih)', 'almanak'))),
				el('div', { className: 'almanak-row' }, field(props, 'value', __('Büyük sayı', 'almanak')), select(props.attributes.tone, __('Renk', 'almanak'), tones(), (tone) => props.setAttributes({ tone }))),
				field(props, 'description', __('Açıklama', 'almanak'), { multiline: true }),
				...bars.map((bar, i) => el('div', { className: 'almanak-row', key: i },
					el(TextControl, { label: __('Çubuk adı', 'almanak'), value: bar.label || '', onChange: (v) => setBar(i, 'label', v), __nextHasNoMarginBottom: true, __next40pxDefaultSize: true }),
					el(TextControl, { label: __('Görünen değer', 'almanak'), value: bar.value || '', onChange: (v) => setBar(i, 'value', v), __nextHasNoMarginBottom: true, __next40pxDefaultSize: true }),
					el(TextControl, { label: __('Doluluk %', 'almanak'), type: 'number', min: 0, max: 100, value: bar.percent || '', onChange: (v) => setBar(i, 'percent', v), __nextHasNoMarginBottom: true, __next40pxDefaultSize: true }),
					el(Button, { icon: 'trash', label: __('Çubuğu sil', 'almanak'), onClick: () => props.setAttributes({ bars: bars.filter((_, n) => n !== i) }) }))),
				el(Button, { variant: 'secondary', onClick: () => props.setAttributes({ bars: bars.concat([{ label: '', value: '', percent: '' }]) }) }, __('Çubuk ekle', 'almanak')));
		},
	});

	block('table', {
		title: __('Almanak Tablosu', 'almanak'),
		icon: 'editor-table',
		save,
		edit: (props) => box(__('Tablo', 'almanak'),
			el('div', { className: 'almanak-row' }, field(props, 'kicker', __('Üst yazı', 'almanak')), field(props, 'tag', __('Köşe etiketi', 'almanak'))),
			field(props, 'caption', __('Tablo başlığı', 'almanak')),
			inner({ allowedBlocks: ['core/table'], template: [['core/table']], templateLock: 'all' }),
			field(props, 'footnote', __('Tablo notu', 'almanak')),
			el(wp.components.ToggleControl, { label: __('İlk sütun sıra numarası', 'almanak'), checked: props.attributes.numbered, onChange: (numbered) => props.setAttributes({ numbered }), __nextHasNoMarginBottom: true })),
	});

	block('event', {
		title: __('Kronoloji Olayı', 'almanak'),
		icon: 'marker',
		parent: ['almanak/timeline'],
		save,
		edit: (props) => box(__('Olay', 'almanak'),
			el('div', { className: 'almanak-row' },
				field(props, 'date', __('Tarih (çeyrek buradan hesaplanır)', 'almanak'), { type: 'date' }),
				field(props, 'dateLabel', __('Görünen tarih (isteğe bağlı)', 'almanak'), { help: __('Örnek: 13 – 30 Ocak 2026', 'almanak') }),
				field(props, 'topic', __('Tema', 'almanak'))),
			field(props, 'title', __('Olay başlığı', 'almanak')),
			inner({ template: [['core/paragraph']] })),
	});

	block('card', {
		title: __('Almanak Kartı', 'almanak'),
		icon: 'index-card',
		save,
		edit: (props) => {
			const variant = props.attributes.variant;
			return box(__('Kart', 'almanak'),
				el('div', { className: 'almanak-row' },
					select(variant, __('Kart türü', 'almanak'), [
						{ label: __('Dinamik (geniş kutu)', 'almanak'), value: 'pillar' },
						{ label: __('Eşik', 'almanak'), value: 'phase' },
						{ label: __('Senaryo', 'almanak'), value: 'scenario' },
					], (v) => props.setAttributes({ variant: v })),
					variant === 'pillar'
						? select(props.attributes.tone, __('Renk', 'almanak'), tones(), (tone) => props.setAttributes({ tone }))
						: field(props, 'kicker', __('Numara (ör. Senaryo 01)', 'almanak'))),
				field(props, 'title', __('Kart başlığı', 'almanak')),
				inner({ template: [['core/paragraph']] }),
				variant === 'scenario' && field(props, 'note', __('Vurgulu not (ör. Temel Risk: …)', 'almanak')));
		},
	});

	function ReadingEdit(props) {
		const [search, setSearch] = useState('');
		const ids = props.attributes.posts;
		const { found, chosen } = useSelect((s) => {
			const core = s('core');
			return {
				found: search.length > 2 ? core.getEntityRecords('postType', 'post', { search, per_page: 8, status: 'publish' }) : [],
				chosen: ids.length ? core.getEntityRecords('postType', 'post', { include: ids, per_page: 100 }) : [],
			};
		}, [search, ids.join(',')]);
		const title = (id) => {
			const post = (chosen || []).find((p) => p.id === id);
			return post ? decode(post.title.rendered) : '#' + id;
		};
		return box(__('İlgili okumalar', 'almanak'),
			field(props, 'heading', __('Kutu başlığı (boşsa "İlgili Okumalar")', 'almanak')),
			el('ul', null, ids.map((id) => el('li', { key: id }, title(id), ' ',
				el(Button, { isSmall: true, icon: 'no-alt', label: __('Listeden çıkar', 'almanak'), onClick: () => props.setAttributes({ posts: ids.filter((n) => n !== id) }) })))),
			el(TextControl, { label: __('Sitede yazı ara', 'almanak'), value: search, onChange: setSearch, __nextHasNoMarginBottom: true, __next40pxDefaultSize: true }),
			(found || []).filter((p) => !ids.includes(p.id)).map((p) => el(Button, {
				key: p.id,
				variant: 'tertiary',
				onClick: () => { props.setAttributes({ posts: ids.concat([p.id]) }); setSearch(''); },
			}, '+ ' + decode(p.title.rendered))));
	}
	block('reading', { title: __('İlgili Okumalar', 'almanak'), icon: 'admin-links', edit: ReadingEdit });

	block('directory', {
		title: __('Almanak Dizini', 'almanak'),
		icon: 'grid-view',
		edit: () => el('div', useBlockProps(), el(wp.serverSideRender, { block: 'almanak/directory' })),
	});

	function Settings() {
		const { type, meta } = useSelect((s) => ({
			type: s('core/editor').getCurrentPostType(),
			meta: s('core/editor').getEditedPostAttribute('meta'),
		}), []);
		const { editPost } = useDispatch('core/editor');
		if (type !== 'almanak' || !meta) {
			return null;
		}
		const input = (key, label, help) => el(TextControl, {
			label,
			help,
			value: meta[key] || '',
			onChange: (value) => editPost({ meta: { [key]: value } }),
			__nextHasNoMarginBottom: true,
			__next40pxDefaultSize: true,
		});
		return el(wp.editor.PluginDocumentSettingPanel, { name: 'almanak', title: __('Almanak künyesi', 'almanak') },
			input('almanak_year', __('Yıl', 'almanak'), __('Dizin ve kardeş dosyalar yıla göre gruplanır.', 'almanak')),
			input('almanak_period', __('İnceleme dönemi', 'almanak')),
			input('almanak_publisher', __('Yayıncı', 'almanak'), __('Boşsa yazar adı gösterilir.', 'almanak')),
			input('almanak_kicker', __('Başlık üstü etiket', 'almanak')),
			el('p', null, __('Başlığın altındaki özet için "Özet" alanını kullanın.', 'almanak')));
	}
	let warned = false;
	wp.data.subscribe(() => {
		const post = wp.data.select('core/editor') && wp.data.select('core/editor').getCurrentPost();
		if (!warned && post && post.almanak_is_html) {
			warned = true;
			wp.data.dispatch('core/notices').createWarningNotice(__('Bu almanak yüklenen HTML dosyasından gösterilir; buradaki metin sayfada görünmez. Güncellemek için dosyayı yeniden yükleyin.', 'almanak'), { isDismissible: false });
		}
	});
	wp.plugins.registerPlugin('almanak-settings', { render: () => el(Fragment, null, el(Settings)) });
}(window.wp));
