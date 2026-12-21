<?php
// All SQL for the enquiries table lives in this file.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function em_table() {
	global $wpdb;
	return $wpdb->prefix . 'enquiries'; // Usually wp_enquiries.
}

function em_create_table() {
	global $wpdb;
	$table   = em_table();
	$charset = $wpdb->get_charset_collate();

	// dbDelta creates the table, or updates it if the columns change later.
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta(
		"CREATE TABLE $table (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			name varchar(100) NOT NULL,
			email varchar(100) NOT NULL,
			phone varchar(20) NOT NULL,
			service varchar(200) NOT NULL,
			message text NOT NULL,
			status varchar(20) NOT NULL DEFAULT 'new',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY status (status)
		) $charset;"
	);
}

function em_insert_enquiry( $data ) {
	global $wpdb;
	// $wpdb->insert escapes the values, which prevents SQL injection.
	return $wpdb->insert(
		em_table(),
		array(
			'name'       => $data['name'],
			'email'      => $data['email'],
			'phone'      => $data['phone'],
			'service'    => $data['service'],
			'message'    => $data['message'],
			'status'     => 'new',
			'created_at' => current_time( 'mysql' ),
		)
	);
}

function em_get_enquiries( $status, $page, $per_page ) {
	global $wpdb;
	$table  = em_table();
	$offset = ( $page - 1 ) * $per_page;

	// prepare() puts values in safely: %s is text, %d is a number.
	if ( $status ) {
		$sql = $wpdb->prepare(
			"SELECT * FROM $table WHERE status = %s ORDER BY id DESC LIMIT %d OFFSET %d",
			$status,
			$per_page,
			$offset
		);
	} else {
		$sql = $wpdb->prepare(
			"SELECT * FROM $table ORDER BY id DESC LIMIT %d OFFSET %d",
			$per_page,
			$offset
		);
	}
	return $wpdb->get_results( $sql );
}

// Returns counts such as array( 'new' => 4, 'closed' => 2 ).
function em_count_by_status() {
	global $wpdb;
	$table = em_table();
	$rows  = $wpdb->get_results( "SELECT status, COUNT(*) AS total FROM $table GROUP BY status" );
	return array_map( 'intval', wp_list_pluck( $rows, 'total', 'status' ) );
}

function em_update_status( $id, $status ) {
	global $wpdb;
	return $wpdb->update( em_table(), array( 'status' => $status ), array( 'id' => $id ) );
}

function em_delete_enquiry( $id ) {
	global $wpdb;
	return $wpdb->delete( em_table(), array( 'id' => $id ) );
}
