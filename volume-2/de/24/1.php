if (
	! isset( $_POST['hinweis'] )
	|| ! is_string( $_POST['hinweis'] )
) {
	return;
}
$hinweis = sanitize_text_field(
	wp_unslash( $_POST['hinweis'] )
);
update_option( 'mein_theme_hinweis', $hinweis );
