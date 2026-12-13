#!/usr/bin/env bash
set -u
root="$(cd "$(dirname "$0")/.." && pwd)"
state="$root/.luxora-dev"
check_port() {
  local name="$1" port="$2"
  if lsof -nP -iTCP:"$port" -sTCP:LISTEN >/dev/null 2>&1; then echo "PASS  $name port $port is listening"; else echo "BLOCKED $name port $port is not listening"; fi
}
echo "LUXORA local service status"
check_port "Laravel API" 8000
check_port "Admin Vite" 5173
check_port "Customer Vite" 3000
if command -v pg_isready >/dev/null 2>&1 && pg_isready -h 127.0.0.1 -p 5433 >/dev/null 2>&1; then echo "PASS  PostgreSQL 127.0.0.1:5433"; else echo "BLOCKED PostgreSQL 127.0.0.1:5433"; fi
if command -v redis-cli >/dev/null 2>&1 && redis-cli -h 127.0.0.1 -p 6379 ping 2>/dev/null | grep -q PONG; then echo "PASS  Redis 127.0.0.1:6379"; else echo "BLOCKED Redis 127.0.0.1:6379"; fi
if [[ -f "$state/pids" ]]; then
  echo "Owned process records:"
  while read -r name pid; do
    [[ -n "$name" && -n "$pid" ]] || continue
    if kill -0 "$pid" 2>/dev/null; then echo "PASS  $name pid $pid"; else echo "STOPPED $name pid $pid"; fi
  done < "$state/pids"
fi
