#!/usr/bin/env bash
set -euo pipefail

root="$(cd "$(dirname "$0")/.." && pwd)"
backend="$root/backend"
admin="$root/admin"
web="$root/web"

[[ -f "$backend/artisan" ]] || { echo "Missing backend/artisan" >&2; exit 1; }
[[ -f "$admin/package.json" ]] || { echo "Missing admin/package.json" >&2; exit 1; }
[[ -f "$web/package.json" ]] || { echo "Missing web/package.json" >&2; exit 1; }

if [[ ! -d "$admin/node_modules" ]]; then
  (cd "$admin" && npm ci)
fi

echo "Starting LUXORA API on http://127.0.0.1:8000"
(cd "$backend" && php artisan serve --host=127.0.0.1 --port=8000) &
api_pid=$!
echo "Starting LUXORA admin on http://127.0.0.1:5173"
(cd "$admin" && npm run dev -- --host 127.0.0.1 --port 5173) &
admin_pid=$!
echo "Starting LUXORA public web on http://127.0.0.1:3000"
(cd "$web" && npm run dev -- --host 127.0.0.1 --port 3000) &
web_pid=$!
trap 'kill "$api_pid" "$admin_pid" "$web_pid" 2>/dev/null || true' EXIT INT TERM
wait
