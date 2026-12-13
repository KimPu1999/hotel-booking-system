#!/usr/bin/env bash
set -u
root="$(cd "$(dirname "$0")/.." && pwd)"
state="$root/.luxora-dev"
mkdir -p "$state/logs"
touch "$state/pids"
start_service() {
  local name="$1" port="$2" directory="$3" command_line="$4"
  if lsof -nP -iTCP:"$port" -sTCP:LISTEN >/dev/null 2>&1; then echo "EXISTS $name port $port; leaving existing process untouched"; return; fi
  (cd "$directory" && nohup bash -lc "$command_line" > "$state/logs/$name.log" 2>&1 & echo "$!" >> "$state/pids")
  echo "START $name on port $port"
}
if ! lsof -nP -iTCP:8000 -sTCP:LISTEN >/dev/null 2>&1; then
  (cd "$root/backend" && nohup php artisan serve --host=127.0.0.1 --port=8000 > "$state/logs/api.log" 2>&1 & echo "api $!" >> "$state/pids")
  echo "START api on port 8000"
else echo "EXISTS api port 8000; leaving existing process untouched"; fi
start_service admin 5173 "$root/admin" "npm run dev -- --host 127.0.0.1 --port 5173"
start_service customer 3000 "$root/web" "npm run dev -- --host 127.0.0.1 --port 3000"
"$root/scripts/dev-status.sh"
