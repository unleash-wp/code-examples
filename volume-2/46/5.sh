while read -r path; do
	echo "$path"
	curl -sS -o /dev/null -L \
		-w "%{http_code} %{num_redirects} %{url_effective}\n" \
		"http://localhost:8080$path"
done < urls.txt
