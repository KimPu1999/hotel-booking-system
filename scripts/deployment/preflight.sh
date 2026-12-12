#!/usr/bin/env bash
set -euo pipefail

root="$(cd "$(dirname "$0")/../.." && pwd)"
errors=0
require_file() { if [[ -f "$root/$1" ]]; then echo "PASS  $1"; else echo "BLOCK $1 missing"; errors=$((errors + 1)); fi; }

require_file backend/artisan
require_file admin/package-lock.json
require_file .env.production
require_file .env.database
require_file infrastructure/compose/production.yml

if [[ -f "$root/.env.production" ]]; then
  if grep -Eq '(^|_)(PASSWORD|SECRET|KEY)=($|change-me|example|local)' "$root/.env.production"; then
    echo 'BLOCK production environment contains an empty/example secret'
    errors=$((errors + 1))
  else echo 'PASS  production environment secret names are not obvious placeholders'; fi
fi

if [[ ! -x "$(command -v docker 2>/dev/null || true)" ]]; then echo 'BLOCK docker executable unavailable'; errors=$((errors + 1)); fi
if [[ "$errors" -gt 0 ]]; then echo "Deployment preflight blocked with $errors issue(s)."; exit 1; fi
echo 'Deployment preflight passed; deployment remains a separately authorized action.'
