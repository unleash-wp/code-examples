add_action( 'wp_head', function () {
	if ( ! is_front_page() ) {
		return;
	}
	$business = array(
		'@context'  => 'https://schema.org',
		'@type'     => 'LocalBusiness',
		'@id'       => home_url( '/#business' ),
		'name'      => wp_specialchars_decode(
			get_bloginfo( 'name' ),
			ENT_QUOTES
		),
		'url'       => home_url( '/' ),
		'telephone' => get_option( 'myclient_phone', '' ),
	);
	$street   = get_option( 'myclient_street', '' );
	if ( $street ) {
		$business['address'] = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $street,
			'postalCode'      => get_option( 'myclient_postal_code' ),
			'addressLocality' => get_option( 'myclient_city' ),
		);
	}
	wp_print_inline_script_tag(
		wp_json_encode(
			array_filter( $business ),
			JSON_HEX_TAG | JSON_UNESCAPED_SLASHES
				| JSON_UNESCAPED_UNICODE
		),
		array( 'type' => 'application/ld+json' )
	);
} );
