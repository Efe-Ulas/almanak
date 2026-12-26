<?php

declare(strict_types=1);

namespace Almanak;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The full-page design of a single almanac and of the /almanaklar/ directory. */
final readonly class Page {
	public function register(): void {
		add_filter( 'template_include', [ $this, 'template' ], 99 );
		add_filter( 'comments_template', [ $this, 'comments' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'assets' ], PHP_INT_MAX );
	}

	private static function active(): bool {
		return is_singular( PostType::TYPE ) || is_post_type_archive( PostType::TYPE );
	}

	public function template( string $template ): string {
		if ( is_embed() || ! self::active() ) {
			return $template;
		}
		// A password protected upload falls back to the normal template, which asks for the password.
		if ( is_singular() && metadata_exists( 'post', (int) get_queried_object_id(), HtmlImport::HTML ) && ! post_password_required( get_queried_object_id() ) ) {
			return ALMANAK_PLUGIN_DIR . 'templates/html.php';
		}
		return ALMANAK_PLUGIN_DIR . 'templates/' . ( is_singular() ? 'single' : 'archive' ) . '.php';
	}

	/** Block themes have no comments.php, so the almanac brings its own. */
	public function comments( string $file ): string {
		return is_singular( PostType::TYPE ) ? ALMANAK_PLUGIN_DIR . 'templates/comments.php' : $file;
	}

	/** The almanac replaces the theme's page, so the theme's own styles are removed to keep them from leaking in. */
	public function assets(): void {
		if ( ! self::active() ) {
			return;
		}
		if ( is_singular() && metadata_exists( 'post', (int) get_queried_object_id(), HtmlImport::HTML ) && ! post_password_required( get_queried_object_id() ) ) {
			self::isolate();
			return;
		}
		$themes = array_unique( [ get_stylesheet_directory_uri(), get_template_directory_uri() ] );
		foreach ( wp_styles()->queue as $handle ) {
			$src = (string) ( wp_styles()->registered[ $handle ]->src ?? '' );
			foreach ( $themes as $uri ) {
				if ( str_starts_with( $src, $uri ) ) {
					wp_dequeue_style( $handle );
				}
			}
		}
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_enqueue_style( 'almanak', ALMANAK_PLUGIN_URL . 'assets/css/almanak.css', [], ALMANAK_VERSION );
		wp_enqueue_script( 'almanak', ALMANAK_PLUGIN_URL . 'assets/js/frontend.js', [], ALMANAK_VERSION, [ 'strategy' => 'defer', 'in_footer' => true ] );
	}

	/**
	 * An uploaded document brings its own design and title. Scripts (statistics and the like) stay, everything
	 * that would restyle the page or repeat its head tags is removed.
	 */
	private static function isolate(): void {
		add_filter( 'show_admin_bar', '__return_false' );
		remove_action( 'wp_head', '_wp_render_title_tag', 1 );
		remove_action( 'wp_head', '_block_template_render_title_tag', 1 );
		remove_action( 'wp_head', 'wp_custom_css_cb', 101 );
		remove_action( 'wp_head', 'wp_print_font_faces', 50 );
		remove_action( 'wp_head', 'wp_print_font_faces_from_style_variations', 50 );
		add_action( 'wp_print_styles', [ self::class, 'drop_styles' ], PHP_INT_MAX );
		add_action( 'wp_print_footer_scripts', [ self::class, 'drop_styles' ], 0 );
		self::drop_styles();
	}

	public static function drop_styles(): void {
		foreach ( wp_styles()->queue as $handle ) {
			wp_dequeue_style( $handle );
		}
	}

	/**
	 * Table of contents from the top-level sections and the pillar cards inside them.
	 *
	 * @return array<int, array{id: string, label: string, title: string, children: array<int, array{id: string, label: string}>}>
	 */
	public static function contents( string $post_content ): array {
		$toc = [];
		foreach ( parse_blocks( $post_content ) as $block ) {
			if ( 'almanak/section' !== $block['blockName'] ) {
				continue;
			}
			$a  = $block['attrs'];
			$id = Blocks::anchor( $a );
			if ( '' === $id ) {
				continue;
			}
			$children = [];
			foreach ( $block['innerBlocks'] as $inner ) {
				if ( 'almanak/card' === $inner['blockName'] && 'pillar' === ( $inner['attrs']['variant'] ?? 'pillar' ) && '' !== ( $inner['attrs']['title'] ?? '' ) ) {
					$children[] = [ 'id' => Blocks::anchor( $inner['attrs'] ), 'label' => wp_strip_all_tags( $inner['attrs']['title'] ) ];
				}
			}
			$short = wp_strip_all_tags( (string) ( ( $a['navLabel'] ?? '' ) ?: ( $a['title'] ?? '' ) ) );
			$label = (string) ( $a['label'] ?? '' );
			$toc[] = [
				'id'       => $id,
				'label'    => $short,
				'title'    => preg_match( '/^(Bölüm|Part) /u', $label ) ? $label . ': ' . $short : $short,
				'children' => $children,
			];
		}
		return $toc;
	}

	public static function reading_minutes( string $post_content ): int {
		// Card texts live in block attributes, so the rendered page is what gets counted.
		$words = preg_split( '/\s+/u', trim( wp_strip_all_tags( str_replace( '<', ' <', do_blocks( $post_content ) ) ) ), -1, PREG_SPLIT_NO_EMPTY );
		return max( 1, (int) ceil( count( $words ?: [] ) / 200 ) );
	}

	public static function footnote_count( int $post_id ): int {
		$notes = json_decode( (string) get_post_meta( $post_id, 'footnotes', true ), true );
		return is_array( $notes ) ? count( $notes ) : 0;
	}

	/** Other published almanacs of the same year. */
	public static function siblings( int $post_id ): array {
		$year = (string) get_post_meta( $post_id, 'almanak_year', true );
		$args = [ 'post_type' => PostType::TYPE, 'post_status' => 'publish', 'numberposts' => 30, 'post__not_in' => [ $post_id ], 'orderby' => 'title', 'order' => 'ASC', 'has_password' => false ];
		if ( '' !== $year ) {
			$args['meta_key']   = 'almanak_year';
			$args['meta_value'] = $year;
		}
		return get_posts( $args );
	}

	public static function year( \WP_Post $post ): string {
		return (string) get_post_meta( $post->ID, 'almanak_year', true ) ?: get_the_date( 'Y', $post );
	}

	/** First picture of an uploaded almanac, used until a featured image is set. */
	private static function cover( int $post_id ): string {
		$url = (string) get_post_meta( $post_id, HtmlImport::IMAGE, true );
		return '' !== $url ? '<img src="' . esc_url( $url ) . '" alt="" loading="lazy">' : '';
	}

	/** Cards of every published almanac, newest year first. */
	public static function directory(): string {
		$years = [];
		foreach ( get_posts( [ 'post_type' => PostType::TYPE, 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ] ) as $post ) {
			$years[ self::year( $post ) ][] = $post;
		}
		if ( ! $years ) {
			return '<p>' . esc_html__( 'Henüz yayımlanmış almanak yok.', 'almanak' ) . '</p>';
		}
		krsort( $years );

		$html = '';
		foreach ( $years as $year => $posts ) {
			$html .= '<section class="almanak-dir-year"><h2>' . esc_html( (string) $year ) . '</h2><div class="almanak-dir-grid">';
			foreach ( $posts as $post ) {
				$html .= '<a class="almanak-dir-card" href="' . esc_url( get_permalink( $post ) ) . '">' . ( get_the_post_thumbnail( $post, 'medium_large' ) ?: self::cover( $post->ID ) )
					. '<div class="almanak-dir-card-body"><h3>' . esc_html( get_the_title( $post ) ) . '</h3>'
					. ( has_excerpt( $post ) && '' === $post->post_password ? '<p>' . esc_html( $post->post_excerpt ) . '</p>' : '' ) . '</div></a>';
			}
			$html .= '</div></section>';
		}
		return $html;
	}
}
