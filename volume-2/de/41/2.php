<?php
defined( 'ABSPATH' ) || exit;

return array(
	'name'        => 'mein-kunde/ansprechpartner',
	'title'       => 'Ansprechpartner',
	'description' =>
		'Eine Person mit Foto, Aufgabe und Telefonnummer.',
	'category'    => 'design',
	'icon'        => 'id',
	'edit_mode'   => 'panel',
	'easy_fields' => array(
		'foto'    => array(
			'type'         => 'image',
			'label'        => 'Foto',
			'help'         =>
				'Hochformat, mindestens 800 Pixel breit.',
			'alt_required' => true,
		),
		'name'    => array(
			'type'     => 'string',
			'label'    => 'Name',
			'required' => true,
		),
		'aufgabe' => array(
			'type'  => 'string',
			'label' => 'Aufgabe',
			'help'  => 'Zwei bis fünf Wörter, '
				. 'zum Beispiel "Planung und Aufmaß".',
		),
		'telefon' => array(
			'type'  => 'tel',
			'label' => 'Telefon',
			'help'  =>
				'Mit Vorwahl, zum Beispiel +49 421 123456.',
		),
	),
);
