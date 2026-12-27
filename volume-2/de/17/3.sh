site=http://deine-lokale-website
ability=wp-abilities/v1/abilities/mein-projekt/list-patterns

curl -s "$site/wp-json/$ability/run"
curl -s --user redakteur "$site/wp-json/$ability/run"
