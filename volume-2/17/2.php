add_action(
	'wp_abilities_api_categories_init',
	static function (): void {
		wp_register_ability_category(
			'myproject',
			array(
				'label'       => 'My project',
				'description' => 'Abilities of this website.',
			)
		);
	}
);

add_action(
	'wp_abilities_api_init',
	static function (): void {
		wp_register_ability(
			'myproject/list-patterns',
			array(
				'label'               => 'List patterns',
				'description'         =>
					'Lists the patterns of this theme with '
					. 'title and description. Call it before you plan '
					. 'a page.',
				'category'            => 'myproject',
				'execute_callback'    =>
					'myproject_list_patterns',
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

function myproject_list_patterns(): array {
	$prefix = 'myproject/';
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
				'name'        => $pattern['name'],
				'title'       => $pattern['title'],
				'description' => $pattern['description'] ?? '',
			);
		}
	}
	return $list;
}
