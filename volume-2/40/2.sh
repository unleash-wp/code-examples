pwd
wp config get DB_NAME
wp option get home

wp --url=https://your-local-site eval-file \
  wp-content/themes/shaderbit-dev/demo/setup.php all
