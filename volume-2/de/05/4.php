function meinprojekt_block_namen( array $bloecke ): array {
	$namen = array();
	foreach ( $bloecke as $block ) {
		if ( null !== $block['blockName'] ) {
			$namen[] = $block['blockName'];
		} elseif ( '' !== trim( $block['innerHTML'] ) ) {
			$namen[] = 'core/freeform';
		}
		$namen = array_merge(
			$namen,
			meinprojekt_block_namen( $block['innerBlocks'] )
		);
	}
	return $namen;
}

add_filter(
	'rest_pre_insert_page',
	function ( $seite ) {
		if (
			is_wp_error( $seite )
			|| ! isset( $seite->post_content )
		) {
			return $seite;
		}
		$namen    = meinprojekt_block_namen(
			parse_blocks( $seite->post_content )
		);
		$verboten = array_diff(
			array_unique( $namen ),
			meinprojekt_erlaubte_bloecke()
		);
		if ( array() === $verboten ) {
			return $seite;
		}
		return new WP_Error(
			'block_nicht_erlaubt',
			sprintf(
				'Nicht gespeichert. Nicht erlaubt: %1$s. '
					. 'Erlaubt sind: %2$s.',
				implode( ', ', $verboten ),
				implode( ', ', meinprojekt_erlaubte_bloecke() )
			),
			array( 'status' => 400 )
		);
	}
);
