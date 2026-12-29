add_filter(
	'block_editor_settings_all',
	function ( $settings ) {
		$can_edit = current_user_can( 'edit_theme_options' );

		$settings['canLockBlocks']      = $can_edit;
		$settings['codeEditingEnabled'] = $can_edit;
		return $settings;
	}
);
