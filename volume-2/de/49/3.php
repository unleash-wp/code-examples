add_action( 'wp_head', function () {
	if ( ! is_front_page() ) {
		return;
	}
	$firma = array(
		'@context'  => 'https://schema.org',
		'@type'     => 'LocalBusiness',
		'@id'       => home_url( '/#firma' ),
		'name'      => wp_specialchars_decode(
			get_bloginfo( 'name' ),
			ENT_QUOTES
		),
		'url'       => home_url( '/' ),
		'telephone' => get_option( 'mein_kunde_telefon', '' ),
		'address'   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Musterstraße 12',
			'postalCode'      => '28195',
			'addressLocality' => 'Bremen',
		),
	);
	wp_print_inline_script_tag(
		wp_json_encode(
			array_filter( $firma ),
			JSON_HEX_TAG | JSON_UNESCAPED_SLASHES
				| JSON_UNESCAPED_UNICODE
		),
		array( 'type' => 'application/ld+json' )
	);
} );
