$hinweis = isset( $_POST['hinweis'] )
	? sanitize_text_field( wp_unslash( $_POST['hinweis'] ) )
	: '';
update_option( 'mein_theme_hinweis', $hinweis );
