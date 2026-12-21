<?php
/**
 * Plugin Name: Enquiry Manager
 * Description: Adds services, a contact form shortcode [enquiry_form] and an admin page to manage enquiries.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */

// Stop if someone opens this file directly in the browser.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EM_PATH', plugin_dir_path( __FILE__ ) );
define( 'EM_URL', plugin_dir_url( __FILE__ ) );

// Every enquiry has one of these statuses.
define(
	'EM_STATUSES',
	array(
		'new'       => 'New',
		'contacted' => 'Contacted',
		'closed'    => 'Closed',
	)
);

require_once EM_PATH . 'includes/database.php';
require_once EM_PATH . 'includes/services.php';
require_once EM_PATH . 'includes/form.php';
require_once EM_PATH . 'includes/api.php';
require_once EM_PATH . 'includes/admin.php';

// Runs once, when the plugin is activated.
function em_activate() {
	em_create_table();
	em_register_services();
	flush_rewrite_rules(); // So that /services/ links work immediately.
}
register_activation_hook( __FILE__, 'em_activate' );

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
