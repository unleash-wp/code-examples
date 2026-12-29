grep -rnE --include="*.php" \
  "__return_true|wp_ajax_nopriv_|admin_post_nopriv_" .
