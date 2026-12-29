pwd
wp config get DB_NAME
wp config get DB_HOST
wp config get table_prefix
wp option get home

wp --url=https://your-local-site eval-file \
  wp-content/themes/shaderbit-dev/demo/setup.php all
