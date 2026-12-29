site=https://your-site
server=mcp/mcp-adapter-default-server
export WP_MCP_URL="$site/wp-json/$server"
read -rs APP_PASSWORD
export WP_MCP_AUTH=$(printf '%s' "ai-agent:$APP_PASSWORD" \
  | base64 | tr -d '\n')
unset APP_PASSWORD
claude
unset WP_MCP_AUTH
