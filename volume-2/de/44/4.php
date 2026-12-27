$stand   = (int) get_option( 'mk_offen' );
$antwort = wp_safe_remote_post( MK_DEPLOY_URL );
$status  = wp_remote_retrieve_response_code( $antwort );
if ( $status < 200 || $status > 299 ) {
	wp_die( 'Der Dienst hat den Auftrag nicht angenommen.' );
}
wp_cache_delete( 'mk_offen', 'options' );
if ( (int) get_option( 'mk_offen' ) === $stand ) {
	delete_option( 'mk_offen' );
}
