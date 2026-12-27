#!/bin/bash
# Prüft jede PHP-Datei, die Claude gerade geschrieben hat.
pfad='.tool_input.file_path | strings | select(length > 0)'
datei=$(jq -er "$pfad") || {
	echo "Prüfung nicht gelaufen: Dateiname fehlt." >&2
	exit 2
}
[[ "$datei" == *.[pP][hH][pP] ]] || exit 0

cd "$CLAUDE_PROJECT_DIR" || exit 2
if [ ! -x vendor/bin/phpcs ]; then
	echo "Prüfung nicht gelaufen: vendor/bin/phpcs fehlt." >&2
	exit 2
fi

bericht=$(vendor/bin/phpcs -q --report=full \
	--extensions="${datei##*.}" "$datei" 2>&1) && exit 0
echo "$bericht" >&2
exit 2
