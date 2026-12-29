backup_dir="$HOME/backups/2026-12-27_093000"
restore_dir="$HOME/restore-$(date +%H%M%S)"
mkdir "$restore_dir" \
  && tar -xzf "$backup_dir/wp-content.tar.gz" -C "$restore_dir" \
  && mv wp-content "$restore_dir/replaced" \
  && mv "$restore_dir/wp-content" wp-content \
  && wp db import "$backup_dir/database.sql"
