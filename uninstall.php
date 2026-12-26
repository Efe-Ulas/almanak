<?php
/**
 * Fired when the plugin is deleted. Almanacs are written content and are KEPT; only the update cache and the
 * plugin's one setting are removed.
 *
 * @package Almanak
 */

declare(strict_types=1);

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$almanak_site_ids = is_multisite() ? get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) : array( get_current_blog_id() );

foreach ( $almanak_site_ids as $almanak_site_id ) {
	if ( is_multisite() ) {
		switch_to_blog( (int) $almanak_site_id );
	}
	delete_transient( 'almanak_update_release' );
	delete_option( 'almanak_in_home' );
	if ( is_multisite() ) {
		restore_current_blog();
	}
}
