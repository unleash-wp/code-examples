backup_dir="$HOME/backups/2026-12-27_093000"
tar -tzf "$backup_dir/wp-content.tar.gz" > /dev/null \
  && wp db import "$backup_dir/database.sql" \
  && tar -xzf "$backup_dir/wp-content.tar.gz"
