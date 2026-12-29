site=https://your-local-site
ability=wp-abilities/v1/abilities/myproject/list-patterns

curl -s -i "$site/wp-json/$ability/run"
curl -s -i --user editor "$site/wp-json/$ability/run"
curl -s -i --user subscriber "$site/wp-json/$ability/run"
