#!/bin/bash
set -euo pipefail
umask 077
ziel="../sicherung/$(date +%Y-%m-%d_%H%M%S)"
mkdir -p ../sicherung
mkdir "$ziel"

wp db export "$ziel/datenbank.sql"
tar -czf "$ziel/wp-content.tar.gz" wp-content
cp "$(wp config path)" "$ziel/"
if [ -f .htaccess ]; then cp .htaccess "$ziel/"; fi
wp core version > "$ziel/versionen.txt"
wp plugin list >> "$ziel/versionen.txt"

# Prüfen: Ist der Export vollständig, das Archiv lesbar?
tail -n 1 "$ziel/datenbank.sql" | grep 'Dump completed'
tar -tzf "$ziel/wp-content.tar.gz" > /dev/null
echo "Export und Archiv sind lesbar: $ziel"
