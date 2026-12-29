add_action(
	'admin_post_myclient_deploy',
	'myclient_start_deploy'
);

function myclient_start_deploy(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'You may not do this.', '', 403 );
	}
	check_admin_referer( 'myclient_deploy' );

	$pending = get_option( 'myclient_pending_change' );
	if ( ! $pending || ! defined( 'MYCLIENT_DEPLOY_URL' ) ) {
		wp_die( 'Nothing to deploy, or no address is set.' );
	}
	$response = wp_safe_remote_post( MYCLIENT_DEPLOY_URL );
	$status   = wp_remote_retrieve_response_code( $response );
	if ( $status < 200 || $status > 299 ) {
		wp_die( 'The service did not accept the request.' );
	}

	global $wpdb;
	$wpdb->delete(
		$wpdb->options,
		array(
			'option_name'  => 'myclient_pending_change',
			'option_value' => $pending,
		)
	);
	wp_cache_delete( 'myclient_pending_change', 'options' );
	wp_cache_delete( 'alloptions', 'options' );
	wp_safe_redirect( admin_url() );
	exit;
}
