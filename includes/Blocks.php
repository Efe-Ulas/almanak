<?php

declare(strict_types=1);

namespace Almanak;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Dynamic blocks. Only attributes and inner blocks are saved in the post, so the markup can change in a later
 * version without breaking almanacs that are already written.
 */
final readonly class Blocks {
	private const TONES = [ 'crimson', 'slate', 'amber', 'olive' ];

	public function register(): void {
		add_action( 'init', [ $this, 'register_blocks' ] );
		add_filter( 'block_categories_all', [ $this, 'category' ] );
	}

	public function category( array $categories ): array {
		array_unshift( $categories, [ 'slug' => 'almanak', 'title' => __( 'Almanak', 'almanak' ) ] );
		return $categories;
	}

	public function register_blocks(): void {
		wp_register_script( 'almanak-editor', ALMANAK_PLUGIN_URL . 'assets/js/editor.js', [ 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-data', 'wp-core-data', 'wp-editor', 'wp-plugins', 'wp-i18n', 'wp-server-side-render', 'wp-html-entities' ], ALMANAK_VERSION, true );
		wp_set_script_translations( 'almanak-editor', 'almanak', ALMANAK_PLUGIN_DIR . 'languages' );
		wp_register_style( 'almanak-editor', ALMANAK_PLUGIN_URL . 'assets/css/editor.css', [], ALMANAK_VERSION );

		$text  = static fn( string $default = '' ): array => [ 'type' => 'string', 'default' => $default ];
		$list  = [ 'type' => 'array', 'default' => [] ];
		$types = [
			'section'   => [ 'label' => $text(), 'title' => $text(), 'navLabel' => $text() ],
			'stats'     => [],
			'stat'      => [ 'label' => $text(), 'badge' => $text(), 'tone' => $text( 'crimson' ), 'value' => $text(), 'description' => $text(), 'bars' => $list ],
			'table'     => [ 'kicker' => $text(), 'caption' => $text(), 'tag' => $text(), 'footnote' => $text(), 'numbered' => [ 'type' => 'boolean', 'default' => true ] ],
			'timeline'  => [],
			'event'     => [ 'date' => $text(), 'dateLabel' => $text(), 'topic' => $text(), 'title' => $text() ],
			'grid'      => [],
			'card'      => [ 'variant' => $text( 'pillar' ), 'tone' => $text( 'slate' ), 'kicker' => $text(), 'title' => $text(), 'note' => $text() ],
			'reading'   => [ 'heading' => $text(), 'posts' => $list ],
			'directory' => [],
		];

		foreach ( $types as $name => $attributes ) {
			register_block_type(
				'almanak/' . $name,
				[
					'api_version'     => 3,
					'attributes'      => $attributes,
					'editor_script'   => 'almanak-editor',
					'editor_style'    => 'almanak-editor',
					'render_callback' => [ $this, 'render_' . $name ],
				]
			);
		}
	}

	/** A small inline subset: bold, italic, links and footnote markers. */
	private static function rich( mixed $value ): string {
		return wp_kses(
			(string) $value,
			[
				'strong' => [],
				'em'     => [],
				'br'     => [],
				'sup'    => [ 'class' => true, 'data-fn' => true ],
				'a'      => [ 'href' => true, 'id' => true, 'rel' => true, 'target' => true ],
			]
		);
	}

	private static function tone( mixed $tone ): string {
		return in_array( $tone, self::TONES, true ) ? $tone : 'slate';
	}

	/** Anchor of a section or card, shared with the table of contents. */
	public static function anchor( array $attributes ): string {
		$name = (string) ( $attributes['anchor'] ?? '' );
		if ( '' === $name ) {
			$name = (string) ( ( $attributes['navLabel'] ?? '' ) ?: ( $attributes['title'] ?? '' ) );
		}
		return sanitize_title( remove_accents( wp_strip_all_tags( $name ) ) );
	}

	public function render_section( array $a, string $content ): string {
		$id = self::anchor( $a );
		return '<section class="section-block"' . ( '' !== $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>'
			. ( '' !== $a['label'] ? '<span class="section-label">' . esc_html( $a['label'] ) . '</span>' : '' )
			. ( '' !== $a['title'] ? '<h2>' . self::rich( $a['title'] ) . '</h2>' : '' )
			. $content . '</section>';
	}

	public function render_stats( array $a, string $content ): string {
		return '<div class="kpi-grid">' . $content . '</div>';
	}

	public function render_stat( array $a ): string {
		$tone = self::tone( $a['tone'] );
		$bars = '';
		foreach ( $a['bars'] as $bar ) {
			$width = max( 0, min( 100, (float) str_replace( ',', '.', (string) ( $bar['percent'] ?? 0 ) ) ) );
			$bars .= '<div class="mini-bar-row"><span>' . esc_html( (string) ( $bar['label'] ?? '' ) ) . '</span><span>' . esc_html( (string) ( $bar['value'] ?? '' ) ) . '</span></div>'
				. '<div class="bar-track"><div class="bar-fill ' . self::tone( $bar['tone'] ?? $tone ) . '" style="width:' . $width . '%"></div></div>';
		}
		return '<article class="kpi-card"><div class="kpi-top"><span class="kpi-label">' . esc_html( $a['label'] ) . '</span>'
			. ( '' !== $a['badge'] ? '<span class="kpi-badge ' . $tone . '">' . esc_html( $a['badge'] ) . '</span>' : '' )
			. '</div><div class="kpi-value">' . esc_html( $a['value'] ) . '</div><p class="kpi-desc">' . self::rich( $a['description'] ) . '</p>'
			. ( '' !== $bars ? '<div class="mini-bar-wrap">' . $bars . '</div>' : '' ) . '</article>';
	}

	public function render_table( array $a, string $content ): string {
		return '<div class="table-wrap' . ( $a['numbered'] ? ' is-numbered' : '' ) . '"><div class="table-masthead"><div class="table-masthead-left">'
			. ( '' !== $a['kicker'] ? '<div class="table-kicker">' . esc_html( $a['kicker'] ) . '</div>' : '' )
			. '<div class="table-caption">' . esc_html( $a['caption'] ) . '</div></div>'
			. ( '' !== $a['tag'] ? '<div class="table-masthead-tag">' . esc_html( $a['tag'] ) . '</div>' : '' )
			. '</div><div class="table-scroll">' . $content . '</div>'
			. ( '' !== $a['footnote'] ? '<div class="table-footnote">' . self::rich( $a['footnote'] ) . '</div>' : '' ) . '</div>';
	}

	public function render_timeline( array $a, string $content ): string {
		return '<div class="timeline-list">' . $content . '</div>';
	}

	/** Quarter 1-4 of a "YYYY-MM-DD" date, 0 when there is none. */
	public static function quarter( string $date ): int {
		return preg_match( '/^\d{4}-(0[1-9]|1[0-2])-\d{2}/', $date, $m ) ? intdiv( (int) $m[1] + 2, 3 ) : 0;
	}

	public function render_event( array $a, string $content ): string {
		$quarter = self::quarter( $a['date'] );
		$label   = $a['dateLabel'];
		if ( '' === $label && $quarter ) {
			$label = (string) mysql2date( get_option( 'date_format' ), substr( $a['date'], 0, 10 ) . ' 00:00:00' );
		}
		$names = [ 1 => __( 'I. Çeyrek', 'almanak' ), 2 => __( 'II. Çeyrek', 'almanak' ), 3 => __( 'III. Çeyrek', 'almanak' ), 4 => __( 'IV. Çeyrek', 'almanak' ) ];
		return '<article class="timeline-item"' . ( $quarter ? ' data-quarter="q' . $quarter . '"' : '' ) . ' data-topic="' . esc_attr( sanitize_title( $a['topic'] ) ) . '"><div class="tl-head">'
			. ( '' !== $label ? '<span class="tl-date">' . esc_html( $label ) . '</span>' : '' )
			. ( $quarter ? '<span class="tl-quarter">' . esc_html( $names[ $quarter ] ) . '</span>' : '' )
			. ( '' !== $a['topic'] ? '<span class="tl-tag">' . esc_html( $a['topic'] ) . '</span>' : '' )
			. '</div><h4>' . self::rich( $a['title'] ) . '</h4>' . $content . '</article>';
	}

	public function render_grid( array $a, string $content ): string {
		return '<div class="scenario-grid">' . $content . '</div>';
	}

	public function render_card( array $a, string $content ): string {
		$title = self::rich( $a['title'] );
		$note  = self::rich( $a['note'] );
		return match ( $a['variant'] ) {
			'phase'    => '<div class="ceasefire-phase"><div class="phase-num">' . esc_html( $a['kicker'] ) . '</div><div class="phase-date">' . $title . '</div><div class="phase-desc card-body">' . $content . '</div></div>',
			'scenario' => '<article class="scenario-card"><span class="scenario-num">' . esc_html( $a['kicker'] ) . '</span><h4>' . $title . '</h4><div class="card-body">' . $content . '</div>'
				. ( '' !== $note ? '<div class="scenario-risk">' . $note . '</div>' : '' ) . '</article>',
			default    => '<article class="pillar-card ' . self::tone( $a['tone'] ) . '-border" id="' . esc_attr( self::anchor( $a ) ) . '"><h3>' . $title . '</h3><div class="card-body">' . $content . '</div></article>',
		};
	}

	public function render_reading( array $a ): string {
		$items = '';
		foreach ( $a['posts'] as $id ) {
			$post = get_post( (int) $id );
			// Drafts, private and password protected posts never leak into a public almanac.
			if ( ! $post || 'publish' !== $post->post_status || '' !== $post->post_password ) {
				continue;
			}
			$excerpt = has_excerpt( $post ) ? $post->post_excerpt : wp_trim_words( wp_strip_all_tags( strip_shortcodes( excerpt_remove_blocks( $post->post_content ) ) ), 22, '…' );
			$items  .= '<li><strong><a class="arc-ext-link" href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a></strong> '
				. '<span class="arc-meta">(' . esc_html( get_the_author_meta( 'display_name', (int) $post->post_author ) . ', ' . get_the_date( '', $post ) ) . ')</span> — ' . esc_html( $excerpt ) . '</li>';
		}
		if ( '' === $items ) {
			return '';
		}
		return '<div class="archive-callout"><div class="archive-callout-header">' . esc_html( $a['heading'] ?: __( 'İlgili Okumalar', 'almanak' ) ) . '</div><ul>' . $items . '</ul></div>';
	}

	public function render_directory(): string {
		wp_enqueue_style( 'almanak', ALMANAK_PLUGIN_URL . 'assets/css/almanak.css', [], ALMANAK_VERSION );
		return Page::directory();
	}
}
