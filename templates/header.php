<?php
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @var array $almanak_nav Set by the including template. */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="almanak-page" data-theme="light">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="progress-bar" id="progressBar" aria-hidden="true"></div>
<header class="site-header">
	<div class="header-inner">
		<div class="brand">
			<a class="brand-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<a class="brand-tag" href="<?php echo esc_url( (string) get_post_type_archive_link( 'almanak' ) ); ?>"><?php esc_html_e( 'Dosya / Almanak', 'almanak' ); ?></a>
		</div>
		<nav class="header-nav" aria-label="<?php esc_attr_e( 'Bölüm bağlantıları', 'almanak' ); ?>">
			<?php foreach ( $almanak_nav as $almanak_item ) : ?>
				<a href="#<?php echo esc_attr( $almanak_item['id'] ); ?>"><?php echo esc_html( $almanak_item['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="header-controls">
			<button class="btn-control btn-font" id="fontDec" type="button" aria-label="<?php esc_attr_e( 'Yazı boyutunu küçült', 'almanak' ); ?>">A−</button>
			<button class="btn-control btn-font" id="fontInc" type="button" aria-label="<?php esc_attr_e( 'Yazı boyutunu büyüt', 'almanak' ); ?>">A+</button>
			<button class="btn-control" id="themeToggle" type="button" data-light="<?php esc_attr_e( 'Açık Mod', 'almanak' ); ?>" data-dark="<?php esc_attr_e( 'Koyu Mod', 'almanak' ); ?>"><?php esc_html_e( 'Koyu Mod', 'almanak' ); ?></button>
		</div>
	</div>
</header>
