site=http://deine-lokale-website
ability=wp-abilities/v1/abilities/mein-projekt/list-patterns

curl -s -i "$site/wp-json/$ability/run"
curl -s -i --user redakteur "$site/wp-json/$ability/run"
curl -s -i --user abonnent "$site/wp-json/$ability/run"
