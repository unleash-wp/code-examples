add_action(
	'init',
	static function (): void {
		if (
			! function_exists( 'wp_register_icon_collection' )
		) {
			return;
		}
		wp_register_icon_collection(
			'myclient',
			array( 'label' => 'My Client' )
		);

		$labels = array(
			'staircase'   => 'Staircase',
			'appointment' => 'Appointment',
		);
		foreach ( $labels as $name => $label ) {
			wp_register_icon(
				"myclient/$name",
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
