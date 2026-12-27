while read -r pfad; do
	echo "$pfad"
	curl -sS -o /dev/null -L \
		-w "%{http_code} %{num_redirects} %{url_effective}\n" \
		"http://localhost:8080$pfad"
done < adressen.txt
