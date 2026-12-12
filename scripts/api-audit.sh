#!/usr/bin/env bash
set -euo pipefail
root="$(cd "$(dirname "$0")/.." && pwd)"
routes="$root/backend/routes/api.php"
status=0
while IFS= read -r controller; do
  file="$root/backend/app/Http/Controllers/Api/V1/${controller}.php"
  if [[ ! -f "$file" ]]; then
    echo "MISSING CONTROLLER: $controller"
    status=1
  fi
done < <(sed -n 's/.*\[\([A-Za-z][A-Za-z0-9_]*\)::class.*/\1/p' "$routes" | sort -u)
php -l "$routes" >/dev/null || status=1
if [[ "$status" -eq 0 ]]; then
  echo "API static audit passed: route file parses and referenced V1 controllers exist."
fi
exit "$status"
