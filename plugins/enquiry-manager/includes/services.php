<?php
// "Service" is a custom post type: like a normal post, but with its own admin menu.
// The website lists services, and the form uses them in its dropdown.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function em_register_services() {
	register_post_type(
		'service',
		array(
			'labels'       => array(
				'name'          => 'Services',
				'singular_name' => 'Service',
				'add_new_item'  => 'Add New Service',
				'edit_item'     => 'Edit Service',
			),
			'public'       => true,
			'has_archive'  => 'services', // The list page is /services/.
			'rewrite'      => array( 'slug' => 'services' ),
			'menu_icon'    => 'dashicons-hammer',
			'supports'     => array( 'title', 'editor', 'excerpt', 'page-attributes' ),
			'show_in_rest' => true, // Needed for the block editor.
		)
	);
}
add_action( 'init', 'em_register_services' );

function em_get_services() {
	return get_posts(
		array(
			'post_type'   => 'service',
			'numberposts' => -1,
			'orderby'     => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
		)
	);
}

// Show services in the same order on the /services/ page.
function em_order_services( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'service' ) ) {
		$query->set( 'posts_per_page', -1 );
		$query->set(
			'orderby',
			array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			)
		);
	}
}
add_action( 'pre_get_posts', 'em_order_services' );
