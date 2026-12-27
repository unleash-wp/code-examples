delete_option( 'mk_offen' );
$antwort = wp_safe_remote_post( MK_DEPLOY_URL );
$status  = wp_remote_retrieve_response_code( $antwort );
if ( $status < 200 || $status > 299 ) {
	update_option( 'mk_offen', time(), false );
	wp_die( 'Der Dienst hat den Auftrag nicht angenommen.' );
}
