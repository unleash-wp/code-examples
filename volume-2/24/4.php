add_action( 'admin_menu', 'mytheme_add_notice_page' );

function mytheme_add_notice_page() {
	add_theme_page(
		__( 'Notice', 'mytheme' ),
		__( 'Notice', 'mytheme' ),
		'edit_theme_options',
		'mytheme-notice',
		'mytheme_notice_form'
	);
}

function mytheme_notice_form() {
	$url    = admin_url( 'admin-post.php' );
	$notice = get_option( 'mytheme_notice', '' );
	?>
	<form method="post" action="<?php echo esc_url( $url ); ?>">
		<input type="hidden" name="action"
			value="mytheme_notice">
		<?php wp_nonce_field( 'mytheme_notice' ); ?>
		<label for="notice">
			<?php esc_html_e( 'Notice', 'mytheme' ); ?>
		</label>
		<input type="text" id="notice" name="notice"
			value="<?php echo esc_attr( $notice ); ?>">
		<?php submit_button(); ?>
	</form>
	<?php
}

add_action(
	'admin_post_mytheme_notice',
	'mytheme_save_notice'
);

function mytheme_save_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( 'You may not change this.', '', 403 );
	}
	check_admin_referer( 'mytheme_notice' );

	if (
		isset( $_POST['notice'] )
		&& is_string( $_POST['notice'] )
	) {
		$notice = sanitize_text_field(
			wp_unslash( $_POST['notice'] )
		);
		update_option( 'mytheme_notice', $notice );
	}
	wp_safe_redirect(
		admin_url( 'themes.php?page=mytheme-notice' )
	);
	exit;
}
