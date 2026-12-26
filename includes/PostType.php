<?php

declare(strict_types=1);

namespace Almanak;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The "almanak" post type, its document settings and the skeleton of a new almanac. */
final readonly class PostType {
	public const TYPE    = 'almanak';
	public const IN_HOME = 'almanak_in_home';
	public const STYLE   = 'almanak_style';
	public const META    = [ 'almanak_year', 'almanak_period', 'almanak_publisher', 'almanak_kicker', 'almanak_style' ];

	public function register(): void {
		add_action( 'init', [ $this, 'register_type' ] );
		add_action( 'admin_init', [ $this, 'register_setting' ] );
		add_action( 'pre_get_posts', [ $this, 'include_in_home' ] );
	}

	public function register_type(): void {
		register_post_type(
			self::TYPE,
			[
				'labels'        => [
					'name'               => __( 'Almanaklar', 'almanak' ),
					'singular_name'      => __( 'Almanak', 'almanak' ),
					'add_new'            => __( 'Yeni Almanak', 'almanak' ),
					'add_new_item'       => __( 'Yeni Almanak Ekle', 'almanak' ),
					'edit_item'          => __( 'Almanağı Düzenle', 'almanak' ),
					'all_items'          => __( 'Tüm Almanaklar', 'almanak' ),
					'view_item'          => __( 'Almanağı Görüntüle', 'almanak' ),
					'search_items'       => __( 'Almanak Ara', 'almanak' ),
					'not_found'          => __( 'Almanak bulunamadı.', 'almanak' ),
				],
				'public'        => true,
				'has_archive'   => 'almanaklar',
				'rewrite'       => [ 'slug' => 'almanak', 'with_front' => false ],
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-book-alt',
				'menu_position' => 6,
				'supports'      => [ 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'revisions', 'comments', 'custom-fields' ],
				'taxonomies'    => [ 'category', 'post_tag' ],
				'template'      => self::skeleton(),
			]
		);

		foreach ( self::META as $key ) {
			register_post_meta(
				self::TYPE,
				$key,
				[
					'type'              => 'string',
					'single'            => true,
					'default'           => '',
					'show_in_rest'      => true,
					'sanitize_callback' => 'sanitize_text_field',
					'auth_callback'     => static fn( bool $allowed, string $meta, int $post_id ): bool => current_user_can( 'edit_post', $post_id ),
				]
			);
		}
	}

	/** Sections a new almanac starts with. Any of them can be renamed, moved or removed. */
	public static function skeleton(): array {
		$section = static fn( string $label, string $nav, string $title, array $inner ): array => [
			'almanak/section',
			[ 'label' => $label, 'navLabel' => $nav, 'title' => $title ],
			$inner,
		];
		$text = [ 'core/paragraph', [] ];

		return [
			$section( __( 'Sunuş / Editoryal Giriş', 'almanak' ), __( 'Sunuş', 'almanak' ), '', [ $text, [ 'almanak/reading', [] ] ] ),
			$section( __( 'Bölüm I', 'almanak' ), __( 'Sayısal Bilanço', 'almanak' ), __( 'Sayısal ve Sınıfsal Bilanço', 'almanak' ), [ $text, [ 'almanak/stats', [] ], [ 'almanak/table', [] ] ] ),
			$section( __( 'Bölüm II', 'almanak' ), __( 'Kronoloji', 'almanak' ), __( 'Dört Çeyrekte Kronoloji', 'almanak' ), [ [ 'almanak/timeline', [] ] ] ),
			$section( __( 'Bölüm III', 'almanak' ), __( 'Beş Dinamik', 'almanak' ), __( 'Beş Yapısal Dinamik', 'almanak' ), [ [ 'almanak/card', [ 'variant' => 'pillar' ] ] ] ),
			$section( __( 'Bölüm IV', 'almanak' ), __( 'Perspektif', 'almanak' ), __( 'Gelecek Yıl Perspektifi', 'almanak' ), [ $text, [ 'almanak/grid', [], [ [ 'almanak/card', [ 'variant' => 'scenario' ] ] ] ] ] ),
			$section( __( 'Arşiv', 'almanak' ), __( 'Arşiv', 'almanak' ), __( 'Yıl Arşivi', 'almanak' ), [ [ 'almanak/reading', [] ] ] ),
			$section( __( 'Kaynakça', 'almanak' ), __( 'Dipnotlar', 'almanak' ), __( 'Dipnotlar', 'almanak' ), [ [ 'core/footnotes', [] ] ] ),
		];
	}

	public function register_setting(): void {
		register_setting( 'reading', self::IN_HOME, [ 'type' => 'boolean', 'default' => false, 'sanitize_callback' => 'rest_sanitize_boolean' ] );
		add_settings_field(
			self::IN_HOME,
			__( 'Almanaklar', 'almanak' ),
			static function (): void {
				printf(
					'<label><input type="checkbox" name="%1$s" value="1" %2$s /> %3$s</label>',
					esc_attr( self::IN_HOME ),
					checked( (bool) get_option( self::IN_HOME ), true, false ),
					esc_html__( 'Ana sayfa ve RSS akışında yazılarla birlikte göster', 'almanak' )
				);
			},
			'reading'
		);
		register_setting( 'reading', self::STYLE, [ 'type' => 'string', 'default' => 'design', 'sanitize_callback' => static fn( $v ): string => 'theme' === $v ? 'theme' : 'design' ] );
		add_settings_field(
			self::STYLE,
			__( 'Almanak görünümü', 'almanak' ),
			static function (): void {
				$value = get_option( self::STYLE, 'design' );
				foreach ( [ 'design' => __( 'Almanak tasarımı (kendi başlığı, yan içindekiler, koyu görünüm)', 'almanak' ), 'theme' => __( 'Site teması', 'almanak' ) ] as $key => $label ) {
					printf( '<p><label><input type="radio" name="%1$s" value="%2$s" %3$s /> %4$s</label></p>', esc_attr( self::STYLE ), esc_attr( $key ), checked( $value, $key, false ), esc_html( $label ) );
				}
				echo '<p class="description">' . esc_html__( '"Olduğu gibi" yüklenen HTML sayfaları her zaman kendi tasarımıyla görünür.', 'almanak' ) . '</p>';
			},
			'reading'
		);
	}

	public function include_in_home( \WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() || ! get_option( self::IN_HOME ) ) {
			return;
		}
		if ( ! $query->is_home() && ! ( $query->is_feed() && ! $query->is_singular() && ! $query->is_archive() && ! $query->is_search() ) ) {
			return;
		}
		if ( in_array( $query->get( 'post_type' ), [ '', 'post' ], true ) ) {
			$query->set( 'post_type', [ 'post', self::TYPE ] );
		}
	}
}
