pwd
wp config get DB_NAME
wp config get DB_HOST
wp db tables --all-tables-with-prefix

wp search-replace \
  http://localhost:8082 https://www.example.com \
  --skip-columns=guid --dry-run
