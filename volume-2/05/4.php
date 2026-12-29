function myproject_get_block_names( array $blocks ): array {
	$names = array();
	foreach ( $blocks as $block ) {
		if ( null !== $block['blockName'] ) {
			$names[] = $block['blockName'];
		} elseif ( '' !== trim( $block['innerHTML'] ) ) {
			$names[] = 'core/freeform';
		}
		$names = array_merge(
			$names,
			myproject_get_block_names( $block['innerBlocks'] )
		);
	}
	return $names;
}

function myproject_check_blocks( $page ) {
	if (
		is_wp_error( $page )
		|| ! isset( $page->post_content )
	) {
		return $page;
	}
	$post = isset( $page->ID ) ? get_post( $page->ID ) : null;
	// Patterns are checked against the same list as pages.
	if ( ! $post || 'page' !== $post->post_type ) {
		$post = new WP_Post(
			(object) array( 'post_type' => 'page' )
		);
	}
	$allowed = get_allowed_block_types(
		new WP_Block_Editor_Context(
			array(
				'name' => 'core/edit-post',
				'post' => $post,
			)
		)
	);
	if ( true === $allowed ) {
		return $page;
	}
	$allowed    = is_array( $allowed ) ? $allowed : array();
	$names      = myproject_get_block_names(
		parse_blocks( $page->post_content )
	);
	$disallowed = array_diff( $names, $allowed );
	if ( array() === $disallowed ) {
		return $page;
	}
	return new WP_Error(
		'myproject_block_not_allowed',
		sprintf(
			'Not saved. Not allowed: %1$s. Allowed: %2$s.',
			implode( ', ', array_unique( $disallowed ) ),
			implode( ', ', $allowed )
		),
		array( 'status' => 400 )
	);
}

add_filter( 'rest_pre_insert_page', 'myproject_check_blocks' );
