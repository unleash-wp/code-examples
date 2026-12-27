if ( ! current_user_can( 'edit_theme_options' ) ) {
	wp_die(
		esc_html__( 'Das darfst du nicht.', 'mein-theme' ),
		'',
		array( 'response' => 403 )
	);
}
