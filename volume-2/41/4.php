if ( ! function_exists( 'easy_fields_register_options_page' ) ) {
	return;
}
easy_fields_register_options_page(
	array(
		'menu_slug'  => 'myclient-details',
		'page_title' => 'Company details',
		'post_id'    => 'myclient',
	)
);
easy_fields_register_options_fields(
	'myclient-details',
	array(
		'phone' => array(
			'type'  => 'tel',
			'label' => 'Phone',
			'help'  => 'Shown in the footer and on Contact.',
		),
	)
);
