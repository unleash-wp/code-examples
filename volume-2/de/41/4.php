if ( ! function_exists( 'easy_fields_register_options_page' ) ) {
	return;
}
easy_fields_register_options_page(
	array(
		'menu_slug'  => 'mein-kunde-angaben',
		'page_title' => 'Angaben zur Firma',
		'post_id'    => 'mein_kunde',
	)
);
easy_fields_register_options_fields(
	'mein-kunde-angaben',
	array(
		'telefon' => array(
			'type'  => 'tel',
			'label' => 'Telefon',
			'help'  => 'Steht im Fuß und auf „Kontakt“.',
		),
	)
);
