function myproject_get_allowed_blocks(): array {
	$allowed_blocks = array(
		'core/paragraph',
		'core/heading',
		'core/list',
		'core/list-item',
		'core/image',
	);
	foreach (
		array_keys(
			WP_Block_Type_Registry::get_instance()
				->get_all_registered()
		) as $name
	) {
		if ( str_starts_with( $name, 'uwp-shaderbit/' ) ) {
			$allowed_blocks[] = $name;
		}
	}
	return $allowed_blocks;
}

add_filter(
	'allowed_block_types_all',
	function ( $allowed, $editor_context ) {
		if (
			'core/edit-post' === $editor_context->name
			&& 'page' ===
				( $editor_context->post->post_type ?? '' )
		) {
			$block_list = myproject_get_allowed_blocks();
			if ( is_array( $allowed ) ) {
				return array_values(
					array_intersect( $block_list, $allowed )
				);
			}
			return false === $allowed ? false : $block_list;
		}
		return $allowed;
	},
	10,
	2
);
