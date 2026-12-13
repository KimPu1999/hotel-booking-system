#!/usr/bin/env bash
set -u
root="$(cd "$(dirname "$0")/.." && pwd)"
state="$root/.luxora-dev"
if [[ ! -f "$state/pids" ]]; then echo "No LUXORA-owned process record found."; exit 0; fi
while read -r name pid; do
  [[ -n "$name" && -n "$pid" ]] || continue
  if kill -0 "$pid" 2>/dev/null; then kill "$pid" 2>/dev/null || true; echo "STOP $name pid $pid"; fi
done < "$state/pids"
rm -f "$state/pids"
