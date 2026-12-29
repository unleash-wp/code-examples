#!/bin/bash
set -euo pipefail
umask 077
backup_dir="$HOME/backups/$(date +%Y-%m-%d_%H%M%S)"
mkdir -p "$HOME/backups"
mkdir "$backup_dir"

# Only the tables of this website.
tables=$(wp db tables --all-tables-with-prefix --format=csv)
wp db export "$backup_dir/database.sql" --tables="$tables"
tar -czf "$backup_dir/wp-content.tar.gz" wp-content
cp "$(wp config path)" "$backup_dir/"
if [ -f .htaccess ]; then cp .htaccess "$backup_dir/"; fi
wp core version > "$backup_dir/versions.txt"
wp theme list >> "$backup_dir/versions.txt"
wp plugin list >> "$backup_dir/versions.txt"

# Is the export complete and the archive readable?
tail -n 1 "$backup_dir/database.sql" | grep 'Dump completed'
tar -tzf "$backup_dir/wp-content.tar.gz" > /dev/null
echo "Export and archive are readable: $backup_dir"
