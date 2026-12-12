#!/usr/bin/env bash
set -euo pipefail

root="$(cd "$(dirname "$0")/.." && pwd)"
failures=0
check() {
  if "$@"; then printf 'PASS  %s\n' "$*"; else printf 'FAIL  %s\n' "$*"; failures=$((failures + 1)); fi
}

check php -l "$root/backend/routes/api.php"
while IFS= read -r file; do check php -l "$file"; done < <(find "$root/backend/app" "$root/backend/database/migrations" -type f -name '*.php' | sort)
check bash "$root/scripts/api-audit.sh"
check node -e "JSON.parse(require('fs').readFileSync('$root/admin/package.json')); JSON.parse(require('fs').readFileSync('$root/backend/composer.json')); console.log('manifests parse')"
check node -e "const fs=require('fs'); const p=fs.readFileSync('$root/backend/.env.example','utf8'); if(/^DB_PASSWORD=.+$/m.test(p)) throw new Error('example contains a database password'); console.log('example env has no database password')"

if [[ -f "$root/backend/artisan" ]]; then
  printf 'INFO  artisan present; run Laravel feature/contract tests separately.\n'
else
  printf 'BLOCK backend runtime tests: backend/artisan is absent.\n'
fi
if [[ -d "$root/admin/node_modules" ]]; then
  printf 'INFO  admin dependencies present; run npm run typecheck/build/test.\n'
else
  printf 'BLOCK admin runtime tests: admin/node_modules is absent.\n'
fi
if command -v flutter >/dev/null 2>&1; then
  printf 'INFO  Flutter present; run flutter analyze/test.\n'
else
  printf 'BLOCK mobile runtime tests: Flutter SDK is absent.\n'
fi

if [[ "$failures" -gt 0 ]]; then printf '%s static checks failed.\n' "$failures" >&2; exit 1; fi
printf 'Static Phase 23 checks passed.\n'
