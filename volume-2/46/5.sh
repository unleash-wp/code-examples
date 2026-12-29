site=http://localhost:8080
first="first: %{http_code} %{redirect_url}\n"
end="end: %{http_code} %{num_redirects} %{url_effective}\n"

while IFS= read -r url_path || [ -n "$url_path" ]; do
	echo "$url_path"
	curl -sS -o /dev/null -w "$first" \
		"$site$url_path" || echo "not checked"
	curl -sS -o /dev/null -L -w "$end" \
		"$site$url_path" || echo "not checked"
done < urls.txt
