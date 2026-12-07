#!/bin/bash
# Installs the Cache Keeper mod (nateherkai/claude-code-mods) in cloud sessions.
# Idempotent: skips when the plugin is already installed.
set -euo pipefail

# Async: runs in the background so the session starts without waiting.
echo '{"async": true, "asyncTimeout": 300000}'

if [ "${CLAUDE_CODE_REMOTE:-}" != "true" ]; then
  exit 0
fi

command -v claude >/dev/null || exit 0

if ! claude plugin list 2>/dev/null | grep -q 'cache-keeper@nateherk-mods'; then
  claude plugin marketplace list 2>/dev/null | grep -q 'nateherk-mods' \
    || claude plugin marketplace add nateherkai/claude-code-mods
  claude plugin install cache-keeper@nateherk-mods
fi
