if (
	! isset( $_POST['notice'] )
	|| ! is_string( $_POST['notice'] )
) {
	return;
}
$notice = sanitize_text_field(
	wp_unslash( $_POST['notice'] )
);
update_option( 'mytheme_notice', $notice );
