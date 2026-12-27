'input_schema'        => array(
	'type'                 => 'object',
	'properties'           => array(
		'id'      => array(
			'type'        => 'integer',
			'minimum'     => 1,
			'description' => 'Die ID der Seite.',
		),
		'excerpt' => array(
			'type'        => 'string',
			'minLength'   => 1,
			'maxLength'   => 160,
			'description' => 'Ein bis zwei Sätze ohne HTML.',
		),
	),
	'required'             => array( 'id', 'excerpt' ),
	'additionalProperties' => false,
),
'execute_callback'    => 'mein_projekt_set_page_excerpt',
'permission_callback' => 'mein_projekt_can_edit_page',
