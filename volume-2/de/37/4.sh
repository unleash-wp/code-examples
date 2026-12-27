stand=../sicherung/2026-12-27_093000
tar -tzf "$stand/wp-content.tar.gz" > /dev/null \
  && wp db import "$stand/datenbank.sql" \
  && tar -xzf "$stand/wp-content.tar.gz"
