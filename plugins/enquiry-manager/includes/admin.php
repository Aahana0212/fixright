<?php
// The "Enquiries" page in the WordPress dashboard.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function em_add_menu() {
	// manage_options means only administrators can open this page.
	add_menu_page( 'Enquiries', 'Enquiries', 'manage_options', 'enquiries', 'em_render_page', 'dashicons-email', 26 );
}
add_action( 'admin_menu', 'em_add_menu' );

function em_render_page() {
	$per_page = 20;
	$status   = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : '';
	$status   = array_key_exists( $status, EM_STATUSES ) ? $status : '';
	$page     = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;

	$counts    = em_count_by_status();
	$all       = array_sum( $counts );
	$total     = $status ? ( $counts[ $status ] ?? 0 ) : $all;
	$enquiries = em_get_enquiries( $status, $page, $per_page );
	$base_url  = admin_url( 'admin.php?page=enquiries' );
	?>
	<div class="wrap">
		<h1>Enquiries</h1>

		<?php if ( isset( $_GET['done'] ) ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><?php echo 'deleted' === $_GET['done'] ? 'Enquiry deleted.' : 'Status updated.'; ?></p>
			</div>
		<?php endif; ?>

		<ul class="subsubsub">
			<li>
				<a href="<?php echo esc_url( $base_url ); ?>" class="<?php echo $status ? '' : 'current'; ?>">
					All <span class="count">(<?php echo (int) $all; ?>)</span>
				</a>
			</li>
			<?php foreach ( EM_STATUSES as $key => $label ) : ?>
				<li>
					| <a href="<?php echo esc_url( add_query_arg( 'status', $key, $base_url ) ); ?>" class="<?php echo $status === $key ? 'current' : ''; ?>">
						<?php echo esc_html( $label ); ?> <span class="count">(<?php echo (int) ( $counts[ $key ] ?? 0 ); ?>)</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>

		<table class="widefat striped">
			<thead>
				<tr><th>Date</th><th>Customer</th><th>Service</th><th style="width:35%">Message</th><th>Status</th><th>Delete</th></tr>
			</thead>
			<tbody>
				<?php if ( ! $enquiries ) : ?>
					<tr><td colspan="6">No enquiries here yet.</td></tr>
				<?php endif; ?>

				<?php // Always escape on output: a visitor may have typed HTML or a script. ?>
				<?php foreach ( $enquiries as $enquiry ) : ?>
					<tr>
						<td><?php echo esc_html( mysql2date( 'j M Y, g:i a', $enquiry->created_at ) ); ?></td>
						<td>
							<strong><?php echo esc_html( $enquiry->name ); ?></strong><br>
							<a href="<?php echo esc_url( 'mailto:' . $enquiry->email ); ?>"><?php echo esc_html( $enquiry->email ); ?></a><br>
							<?php echo esc_html( $enquiry->phone ); ?>
						</td>
						<td><?php echo esc_html( $enquiry->service ); ?></td>
						<td><?php echo nl2br( esc_html( $enquiry->message ) ); ?></td>
						<td>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
								<input type="hidden" name="action" value="em_update">
								<input type="hidden" name="id" value="<?php echo (int) $enquiry->id; ?>">
								<?php wp_nonce_field( 'em_update_' . $enquiry->id, '_wpnonce', true ); ?>
								<select name="status" aria-label="Status for <?php echo esc_attr( $enquiry->name ); ?>">
									<?php foreach ( EM_STATUSES as $key => $label ) : ?>
										<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $enquiry->status, $key ); ?>><?php echo esc_html( $label ); ?></option>
									<?php endforeach; ?>
								</select>
								<button class="button">Save</button>
							</form>
						</td>
						<td>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('Delete this enquiry? This cannot be undone.')">
								<input type="hidden" name="action" value="em_delete">
								<input type="hidden" name="id" value="<?php echo (int) $enquiry->id; ?>">
								<?php wp_nonce_field( 'em_delete_' . $enquiry->id, '_wpnonce', true ); ?>
								<button class="button button-link-delete">Delete</button>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<div class="tablenav"><div class="tablenav-pages">
			<?php
			echo wp_kses_post(
				(string) paginate_links(
					array(
						'base'    => add_query_arg( 'paged', '%#%' ),
						'format'  => '',
						'current' => $page,
						'total'   => max( 1, (int) ceil( $total / $per_page ) ),
					)
				)
			);
			?>
		</div></div>
	</div>
	<?php
}

// Both actions below need: a logged-in admin, and a valid nonce for that exact enquiry.
function em_check_admin_request( $action ) {
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'You are not allowed to do this.', '', array( 'response' => 403 ) );
	}
	check_admin_referer( $action . '_' . $id );
	return $id;
}

function em_go_back( $done ) {
	$url = wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=enquiries' );
	wp_safe_redirect( add_query_arg( 'done', $done, $url ) );
	exit;
}

function em_handle_update() {
	$id     = em_check_admin_request( 'em_update' );
	$status = isset( $_POST['status'] ) ? sanitize_key( $_POST['status'] ) : '';
	if ( ! array_key_exists( $status, EM_STATUSES ) ) {
		wp_die( 'Unknown status.', '', array( 'response' => 400 ) );
	}
	em_update_status( $id, $status );
	em_go_back( 'updated' );
}
add_action( 'admin_post_em_update', 'em_handle_update' );

function em_handle_delete() {
	em_delete_enquiry( em_check_admin_request( 'em_delete' ) );
	em_go_back( 'deleted' );
}
add_action( 'admin_post_em_delete', 'em_handle_delete' );
