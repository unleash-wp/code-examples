wp user list --role=administrator \
  --fields=ID,user_login,user_registered \
  --skip-plugins --skip-themes
wp core verify-checksums --include-root
wp plugin verify-checksums --all
wp cron event list --fields=hook,next_run_relative \
  --skip-plugins --skip-themes
find wp-content/uploads \( -iname '*.php*' -o -iname '*.phtml' \
  -o -iname '*.phar' -o -name '.htaccess' \)
find wp-content -name '*.php' -mtime -14
