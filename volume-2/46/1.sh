out="$HOME/inventory-$(date +%Y%m%d-%H%M%S)"
mkdir "$out"
wp post-type list --public=1 --field=name
wp post list --post_type=page,post --post_status=publish \
  --fields=ID,post_type,post_title,url \
  --format=csv > "$out/pages.csv"
wp term list category --fields=name,url \
  --format=csv > "$out/categories.csv"
wp plugin list --status=active \
  --fields=name,version > "$out/plugins.txt"
wp menu list
wp post list --post_type=wp_navigation \
  --fields=ID,post_title,post_status
