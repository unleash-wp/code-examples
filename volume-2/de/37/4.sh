stand=../sicherung/2026-12-27_093000
wp db import "$stand/datenbank.sql"
tar -xzf "$stand/wp-content.tar.gz"
