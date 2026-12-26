<?php
require __DIR__ . '/wp_stubs.php';

$root = dirname( __DIR__ );
$main = file_get_contents( $root . '/almanak.php' );

check( (bool) preg_match( '/^\d+\.\d+\.\d+$/', ALMANAK_VERSION ) && str_contains( $main, 'Version:           ' . ALMANAK_VERSION ), 'version matches the header' );
check( str_contains( file_get_contents( $root . '/CHANGELOG.md' ), '## [' . ALMANAK_VERSION . ']' ), 'changelog entry' );
foreach ( array_merge( [ $root . '/almanak.php' ], glob( $root . '/includes/*.php' ) ) as $file ) {
	$source = file_get_contents( $file );
	check( str_contains( $source, "defined( 'ABSPATH' )" ) && str_contains( $source, 'declare(strict_types=1);' ), basename( $file ) . ' has the guard and strict types' );
}
$release = file_get_contents( $root . '/.github/workflows/release.yml' );
foreach ( [ 'includes', 'templates', 'assets', 'languages', 'uninstall.php', 'LICENSE' ] as $shipped ) {
	check( str_contains( $release, $shipped ), "release zip ships $shipped" );
}
