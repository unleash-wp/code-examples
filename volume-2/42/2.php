'remote'   => array(
	'type'    => 'true_false',
	'label'   => 'Place of work',
	'message' =>
		'This job can be done entirely from home',
),
'location' => array(
	'type'       => 'string',
	'label'      => 'Location',
	'conditions' => array(
		array(
			array(
				'field'    => 'remote',
				'operator' => '!=',
				'value'    => '1',
			),
		),
	),
),
