'remote' => array(
	'type'    => 'true_false',
	'label'   => 'Arbeitsort',
	'message' =>
		'Die Stelle ist komplett von zu Hause aus möglich',
),
'ort'    => array(
	'type'       => 'string',
	'label'      => 'Ort',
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
