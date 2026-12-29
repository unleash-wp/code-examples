'title'       => 'Service',
'description' =>
	'A service with a name and a type of price. '
	. 'One block per service.',
'easy_fields' => array(
	'name'         => array(
		'type'      => 'string',
		'label'     => 'Service name',
		'help'      =>
			'Two to five words, 60 characters at most.',
		'required'  => true,
		'maxLength' => 60,
	),
	'pricing_type' => array(
		'type'    => 'radio',
		'label'   => 'Pricing',
		'choices' => array(
			'fixed_price' => 'Fixed price',
			'by_hours'    => 'By the hour',
		),
		'default' => 'by_hours',
	),
),
