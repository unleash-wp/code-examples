read -rs PASSWORT
export WP_MCP_ZUGANG=$(printf '%s' "ki:$PASSWORT" \
  | base64 | tr -d '\n')
unset PASSWORT
claude
