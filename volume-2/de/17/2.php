add_action(
	'wp_abilities_api_init',
	static function (): void {
		wp_register_ability(
			'mein-projekt/list-patterns',
			array(
				'label'               => 'Patterns auflisten',
				'description'         =>
					'Nennt die Patterns dieses Themes mit Titel '
					. 'und Beschreibung. Aufrufen, bevor eine '
					. 'Seite geplant wird.',
				'category'            => 'mein-projekt',
				'execute_callback'    =>
					'mein_projekt_list_patterns',
				'permission_callback' =>
					static fn(): bool => current_user_can(
						'edit_pages'
					),
				'meta'                => array(
					'show_in_rest' => true,
					'mcp'          => array( 'public' => true ),
					'annotations'  => array(
						'readonly'    => true,
						'destructive' => false,
						'idempotent'  => true,
					),
				),
			)
		);
	}
);

function mein_projekt_list_patterns(): array {
	$prefix = 'mein-projekt/';
	$list   = array();
	foreach (
		WP_Block_Patterns_Registry::get_instance()
			->get_all_registered() as $pattern
	) {
		if (
			str_starts_with( $pattern['name'], $prefix )
			&& false !== ( $pattern['inserter'] ?? true )
		) {
			$list[] = array(
				'name'         => $pattern['name'],
				'titel'        => $pattern['title'],
				'beschreibung' => $pattern['description'] ?? '',
			);
		}
	}
	return $list;
}
