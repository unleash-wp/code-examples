#!/bin/bash
# Checks every PHP file Claude has just written.
path_filter='.tool_input.file_path | strings
  | select(length > 0)'
file_path=$(jq -er "$path_filter") || {
	echo "Check did not run: no file name." >&2
	exit 2
}
[[ "$file_path" == *.[pP][hH][pP] ]] || exit 0

cd "$CLAUDE_PROJECT_DIR" || exit 2
if [ ! -x vendor/bin/phpcs ]; then
	echo "Check did not run: vendor/bin/phpcs is missing." >&2
	exit 2
fi

report=$(vendor/bin/phpcs -q --report=full \
	--extensions="${file_path##*.}" "$file_path" 2>&1) && exit 0
echo "$report" >&2
exit 2
