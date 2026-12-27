add_filter(
	'block_editor_settings_all',
	function ( $einstellungen ) {
		$darf = current_user_can( 'edit_theme_options' );

		$einstellungen['canLockBlocks']      = $darf;
		$einstellungen['codeEditingEnabled'] = $darf;
		return $einstellungen;
	}
);
