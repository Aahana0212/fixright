<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/demo-content.php';

function fixright_setup() {
	add_theme_support( 'title-tag' ); // WordPress prints the <title> tag.
	add_theme_support( 'html5', array( 'search-form', 'script', 'style' ) );
	register_nav_menus( array( 'main' => 'Main menu' ) );
}
add_action( 'after_setup_theme', 'fixright_setup' );

function fixright_assets() {
	$css = '/assets/theme.css';
	// The file time is the version, so browsers load the new CSS after each change.
	wp_enqueue_style( 'fixright', get_template_directory_uri() . $css, array(), filemtime( get_template_directory() . $css ) );
}
add_action( 'wp_enqueue_scripts', 'fixright_assets' );

// Link to the contact page. With a service ID, the form selects that service.
function fixright_contact_url( $service_id = 0 ) {
	$page = get_page_by_path( 'contact' );
	$url  = $page ? get_permalink( $page ) : home_url( '/' );
	return $service_id ? add_query_arg( 'enquire_for', $service_id, $url ) : $url;
}
