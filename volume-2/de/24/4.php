// Im Formular
wp_nonce_field( 'mein_theme_hinweis' );

// Beim Speichern
check_admin_referer( 'mein_theme_hinweis' );
