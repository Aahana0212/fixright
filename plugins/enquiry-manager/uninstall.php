<?php
// Runs only when the plugin is DELETED from the dashboard, not when it is deactivated.

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;
$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}enquiries" );
