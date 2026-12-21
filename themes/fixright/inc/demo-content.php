<?php
// Creates the pages, services and menu once, so the site is ready after activation.
// After that, everything can be edited in the dashboard.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fixright_create_demo_content() {
	// Run once, for an admin, and only when the Enquiry Manager plugin is active too.
	if ( get_option( 'fixright_demo_done' ) || ! current_user_can( 'manage_options' ) || ! post_type_exists( 'service' ) ) {
		return;
	}
	update_option( 'fixright_demo_done', 1 );

	$pages = array(
		'home'    => array( 'Home', '' ),
		'about'   => array(
			'About us',
			'<p>FixRight is a home repair team. We handle the small jobs that are hard to find help for: a tap that drips, a switch that sparks, a door that will not close.</p><p>Tell us what is wrong through the contact form. We reply with a price before any work starts.</p>',
		),
		'contact' => array(
			'Contact us',
			'<p>Tell us what needs fixing and we will get back to you.</p>[enquiry_form]',
		),
	);

	$ids = array();
	foreach ( $pages as $slug => $page ) {
		$existing     = get_page_by_path( $slug );
		$ids[ $slug ] = $existing ? $existing->ID : wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $page[0],
				'post_content' => $page[1],
			)
		);
	}

	$services = array(
		'Plumbing'         => 'Leaking taps, blocked drains and new fittings.',
		'Electrical'       => 'Switches, fans, lights and wiring faults.',
		'Carpentry'        => 'Doors, hinges, shelves and furniture repair.',
		'Painting'         => 'Single walls, full rooms and damp patches.',
		'Appliance repair' => 'Washing machines, fridges and geysers.',
	);
	$order = 1;
	foreach ( $services as $title => $summary ) {
		wp_insert_post(
			array(
				'post_type'    => 'service',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_excerpt' => $summary,
				'post_content' => '<p>' . $summary . '</p><p>Send us a short description of the problem. We will confirm the price and a visit time with you before starting.</p>',
				'menu_order'   => $order++,
			)
		);
	}

	// Use our Home page as the front page.
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );

	// Build the main menu.
	$menu_id = wp_create_nav_menu( 'Main menu' );
	if ( ! is_wp_error( $menu_id ) ) {
		$add = function ( $title, $url ) use ( $menu_id ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $title,
					'menu-item-url'    => $url,
					'menu-item-status' => 'publish',
				)
			);
		};
		$add( 'Services', get_post_type_archive_link( 'service' ) );
		$add( 'About', get_permalink( $ids['about'] ) );
		$add( 'Contact', get_permalink( $ids['contact'] ) );

		$locations         = get_theme_mod( 'nav_menu_locations', array() );
		$locations['main'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	flush_rewrite_rules();
}
add_action( 'admin_init', 'fixright_create_demo_content' );
