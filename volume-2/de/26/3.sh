#!/bin/bash
# Prüft jede PHP-Datei, die Claude gerade geschrieben hat.
datei=$(jq -er '.tool_input.file_path // ""') || {
	echo "Prüfung nicht gelaufen: Eingabe nicht lesbar." >&2
	exit 2
}
[[ "$datei" == *.php ]] || exit 0

cd "$CLAUDE_PROJECT_DIR" || exit 2
if [ ! -x vendor/bin/phpcs ]; then
	echo "Prüfung nicht gelaufen: vendor/bin/phpcs fehlt." >&2
	exit 2
fi

bericht=$(vendor/bin/phpcs -q --report=full "$datei" 2>&1) \
	&& exit 0
echo "$bericht" >&2
exit 2
