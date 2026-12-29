plugin="easy-svg"
version="4.2.2"
curl -fO \
  "https://downloads.wordpress.org/plugin/$plugin.$version.zip"
unzip -q "$plugin.$version.zip" -d original
diff -r "original/$plugin" "site/wp-content/plugins/$plugin"
