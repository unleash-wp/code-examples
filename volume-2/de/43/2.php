add_action(
	'init',
	static function (): void {
		if (
			! function_exists( 'wp_register_icon_collection' )
		) {
			return;
		}
		wp_register_icon_collection(
			'mein-kunde',
			array( 'label' => 'Mein Kunde' )
		);

		$labels = array(
			'treppe' => 'Treppe',
			'termin' => 'Termin',
		);
		foreach ( $labels as $name => $label ) {
			wp_register_icon(
				"mein-kunde/$name",
				array(
					'label'     => $label,
					'file_path' => get_theme_file_path(
						"assets/icons/$name.svg"
					),
				)
			);
		}
	}
);
