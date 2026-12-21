<?php
// REST API: POST /wp-json/enquiry-manager/v1/enquiries saves one enquiry.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function em_register_routes() {
	register_rest_route(
		'enquiry-manager/v1',
		'/enquiries',
		array(
			'methods'             => 'POST',
			'callback'            => 'em_handle_enquiry',
			'permission_callback' => 'em_check_nonce',
		)
	);
}
add_action( 'rest_api_init', 'em_register_routes' );

function em_check_nonce( $request ) {
	return (bool) wp_verify_nonce( $request->get_header( 'X-WP-Nonce' ), 'wp_rest' );
}

function em_handle_enquiry( $request ) {
	// Honeypot is filled, so this is a bot. Pretend it worked, but save nothing.
	if ( $request['website'] ) {
		return new WP_REST_Response( array( 'ok' => true ), 201 );
	}

	// 1. Clean the input.
	$text = function ( $key ) use ( $request ) {
		return is_string( $request[ $key ] ) ? $request[ $key ] : '';
	};
	$data = array(
		'name'    => sanitize_text_field( $text( 'name' ) ),
		'email'   => sanitize_email( $text( 'email' ) ),
		'phone'   => sanitize_text_field( $text( 'phone' ) ),
		'message' => sanitize_textarea_field( $text( 'message' ) ),
	);

	// Save the service title, so old enquiries still make sense if a service is deleted.
	$service         = get_post( absint( $text( 'service' ) ) );
	$is_service      = $service && 'service' === $service->post_type && 'publish' === $service->post_status;
	$data['service'] = $is_service ? $service->post_title : '';

	// 2. Validate it. The browser can be bypassed, so the server must always check.
	$errors = em_validate( $data );
	if ( $errors ) {
		return new WP_REST_Response( array( 'errors' => $errors ), 400 );
	}

	// 3. Allow at most 5 enquiries in 10 minutes from one IP address.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
	$key   = 'em_limit_' . md5( $ip );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		return new WP_REST_Response(
			array( 'message' => 'Too many enquiries. Please try again in 10 minutes.' ),
			429
		);
	}
	set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );

	// 4. Save it.
	if ( ! em_insert_enquiry( $data ) ) {
		return new WP_REST_Response(
			array( 'message' => 'Your enquiry could not be saved. Please try again.' ),
			500
		);
	}

	// 5. Tell the site owner. If the email fails, the enquiry is still in the dashboard.
	wp_mail(
		get_option( 'admin_email' ),
		'New enquiry: ' . $data['service'],
		"Name: {$data['name']}\nEmail: {$data['email']}\nPhone: {$data['phone']}\n\n{$data['message']}",
		array( 'Reply-To: ' . $data['email'] )
	);

	return new WP_REST_Response( array( 'ok' => true ), 201 );
}

// Returns an array of error messages. An empty array means everything is fine.
function em_validate( $data ) {
	$errors = array();
	$digits = preg_replace( '/\D/', '', $data['phone'] );

	if ( '' === $data['name'] || mb_strlen( $data['name'] ) > 100 ) {
		$errors['name'] = 'Enter your name.';
	}
	if ( ! is_email( $data['email'] ) || strlen( $data['email'] ) > 100 ) {
		$errors['email'] = 'Enter a valid email, like name@example.com.';
	}
	if ( strlen( $digits ) < 10 || strlen( $digits ) > 15 || strlen( $data['phone'] ) > 20 ) {
		$errors['phone'] = 'Enter a phone number with at least 10 digits.';
	}
	if ( '' === $data['service'] ) {
		$errors['service'] = 'Choose a service.';
	}
	if ( mb_strlen( $data['message'] ) < 10 || mb_strlen( $data['message'] ) > 2000 ) {
		$errors['message'] = 'Describe the problem in 10 to 2000 characters.';
	}
	return $errors;
}
