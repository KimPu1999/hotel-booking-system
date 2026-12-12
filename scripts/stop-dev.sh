#!/usr/bin/env bash
set -u

for port in 8000 5173 5174; do
  pids="$(lsof -ti tcp:"$port" 2>/dev/null || true)"
  if [[ -n "$pids" ]]; then
    kill $pids 2>/dev/null || true
    echo "Stopped processes on port $port"
  else
    echo "No process on port $port"
  fi
done
