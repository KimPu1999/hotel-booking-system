#!/usr/bin/env bash
set -u
root="$(cd "$(dirname "$0")/.." && pwd)"
status=0
pass(){ echo "PASS  $1"; }
blocked(){ echo "BLOCKED $1"; status=1; }
for command_name in php composer node npm; do
  if command -v "$command_name" >/dev/null 2>&1; then pass "$command_name available"; else blocked "$command_name missing"; fi
done
if [[ -f "$root/backend/artisan" ]]; then pass "backend/artisan"; else blocked "backend/artisan missing"; fi
if [[ -f "$root/backend/.env" ]]; then pass "backend/.env"; else blocked "backend/.env missing"; fi
if command -v pg_isready >/dev/null 2>&1 && pg_isready -h 127.0.0.1 -p 5433 >/dev/null 2>&1; then pass "PostgreSQL accepting connections"; else blocked "PostgreSQL unavailable"; fi
if command -v redis-cli >/dev/null 2>&1 && redis-cli -h 127.0.0.1 -p 6379 ping 2>/dev/null | grep -q PONG; then pass "Redis PONG"; else blocked "Redis unavailable"; fi
(cd "$root/backend" && php artisan luxora:env-check) || status=1
exit "$status"
