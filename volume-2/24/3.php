if ( ! current_user_can( 'edit_theme_options' ) ) {
	wp_die(
		esc_html__( 'You may not change this.', 'mytheme' ),
		'',
		array( 'response' => 403 )
	);
}
