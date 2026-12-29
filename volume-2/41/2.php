<?php
defined( 'ABSPATH' ) || exit;

return array(
	'name'        => 'myclient/contact-person',
	'title'       => 'Contact person',
	'description' =>
		'One person with photo, role and phone number.',
	'category'    => 'design',
	'icon'        => 'id',
	'edit_mode'   => 'panel',
	'easy_fields' => array(
		'photo' => array(
			'type'         => 'image',
			'label'        => 'Photo',
			'help'         =>
				'Portrait format, at least 800 pixels wide.',
			'alt_required' => true,
		),
		'name'  => array(
			'type'     => 'string',
			'label'    => 'Name',
			'required' => true,
		),
		'role'  => array(
			'type'  => 'string',
			'label' => 'Role',
			'help'  => 'Two to five words, '
				. 'for example "Planning and survey".',
		),
		'phone' => array(
			'type'  => 'tel',
			'label' => 'Phone',
			'help'  =>
				'With area code, for example +49 421 123456.',
		),
	),
);
