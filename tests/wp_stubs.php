<?php
/** Minimal WordPress stand-ins so the plain PHP logic can be tested without WordPress. */
declare(strict_types=1);

define( 'ABSPATH', __DIR__ );
define( 'ALMANAK_VERSION', (string) ( preg_match( "/'ALMANAK_VERSION', '([^']+)'/", file_get_contents( dirname( __DIR__ ) . '/almanak.php' ), $m ) ? $m[1] : '' ) );
define( 'ALMANAK_PLUGIN_FILE', dirname( __DIR__ ) . '/almanak.php' );
define( 'DAY_IN_SECONDS', 86400 );
define( 'HOUR_IN_SECONDS', 3600 );

function check( bool $ok, string $name ): void {
	echo ( $ok ? '  ok   ' : '  FAIL ' ) . $name . "\n";
	if ( ! $ok ) {
		exit( 1 );
	}
}
function sanitize_title( string $t ): string {
	return trim( (string) preg_replace( '/[^a-z0-9]+/', '-', strtolower( $t ) ), '-' );
}
function remove_accents( string $t ): string {
	return strtr( $t, [ 'ç' => 'c', 'Ç' => 'C', 'ğ' => 'g', 'ı' => 'i', 'İ' => 'I', 'ö' => 'o', 'ş' => 's', 'Ş' => 'S', 'ü' => 'u' ] );
}
function wp_strip_all_tags( string $t ): string {
	return strip_tags( $t );
}
function serialize_block_attributes( array $a ): string {
	return str_replace( '--', '\\u002d\\u002d', (string) json_encode( $a, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) );
}
function esc_attr( string $t ): string {
	return htmlspecialchars( $t, ENT_QUOTES );
}
function esc_url( string $t ): string {
	return htmlspecialchars( $t, ENT_QUOTES );
}
