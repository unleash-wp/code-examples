'title'       => 'Leistung',
'description' =>
	'Eine Leistung mit Name und Preisart. '
	. 'Ein Block pro Leistung.',
'easy_fields' => array(
	'name'     => array(
		'type'      => 'string',
		'label'     => 'Name der Leistung',
		'help'      =>
			'Zwei bis fünf Wörter, ohne Punkt am Ende.',
		'required'  => true,
		'maxLength' => 60,
	),
	'preisart' => array(
		'type'    => 'radio',
		'label'   => 'Preisart',
		'choices' => array(
			'festpreis' => 'Festpreis',
			'aufwand'   => 'Nach Aufwand',
		),
		'default' => 'aufwand',
	),
),
