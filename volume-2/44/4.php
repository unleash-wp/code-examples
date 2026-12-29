global $wpdb;

$pending  = get_option( 'myclient_pending_change' );
$response = wp_safe_remote_post( MYCLIENT_DEPLOY_URL );
$status   = wp_remote_retrieve_response_code( $response );
if ( $status < 200 || $status > 299 ) {
	wp_die( 'The build service did not accept the request.' );
}
$wpdb->delete(
	$wpdb->options,
	array(
		'option_name'  => 'myclient_pending_change',
		'option_value' => $pending,
	)
);
wp_cache_delete( 'myclient_pending_change', 'options' );
wp_cache_delete( 'alloptions', 'options' );
