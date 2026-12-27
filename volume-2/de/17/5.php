function mein_projekt_can_edit_page( array $input ): bool {
	return 'page' === get_post_type( $input['id'] )
		&& current_user_can( 'edit_post', $input['id'] );
}
