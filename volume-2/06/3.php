add_filter(
	'block_editor_settings_all',
	function ( $settings ) {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			$settings['canLockBlocks']      = false;
			$settings['codeEditingEnabled'] = false;
		}
		return $settings;
	}
);
