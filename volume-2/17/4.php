'input_schema'        => array(
	'type'                 => 'object',
	'properties'           => array(
		'id'      => array(
			'type'        => 'integer',
			'minimum'     => 1,
			'description' => 'The ID of the page.',
		),
		'excerpt' => array(
			'type'        => 'string',
			'minLength'   => 1,
			'maxLength'   => 160,
			'description' => 'One or two sentences, no HTML.',
		),
	),
	'required'             => array( 'id', 'excerpt' ),
	'additionalProperties' => false,
),
'execute_callback'    => 'myproject_set_page_excerpt',
'permission_callback' => 'myproject_can_edit_page',
