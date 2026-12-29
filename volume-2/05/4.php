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

add_filter(
	'rest_pre_insert_page',
	function ( $page ) {
		if (
			is_wp_error( $page )
			|| ! isset( $page->post_content )
		) {
			return $page;
		}
		$names      = myproject_get_block_names(
			parse_blocks( $page->post_content )
		);
		$disallowed = array_diff(
			array_unique( $names ),
			myproject_get_allowed_blocks()
		);
		if ( array() === $disallowed ) {
			return $page;
		}
		return new WP_Error(
			'myproject_block_not_allowed',
			sprintf(
				'Not saved. Not allowed: %1$s. '
					. 'Allowed: %2$s.',
				implode( ', ', $disallowed ),
				implode( ', ', myproject_get_allowed_blocks() )
			),
			array( 'status' => 400 )
		);
	}
);
