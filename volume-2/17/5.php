function myproject_can_edit_page( array $input ): bool {
	return 'page' === get_post_type( $input['id'] )
		&& current_user_can( 'edit_post', $input['id'] );
}

function myproject_set_page_excerpt(
	array $input
): array|WP_Error {
	$text = sanitize_textarea_field( $input['excerpt'] );
	if ( '' === $text ) {
		return new WP_Error( 'empty_excerpt', 'No text left.' );
	}
	$saved = wp_update_post(
		wp_slash(
			array(
				'ID'           => $input['id'],
				'post_excerpt' => $text,
			)
		),
		true
	);
	if ( is_wp_error( $saved ) ) {
		return $saved;
	}
	return array(
		'excerpt' => get_post( $saved )->post_excerpt,
	);
}
