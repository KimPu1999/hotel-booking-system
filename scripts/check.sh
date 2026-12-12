#!/usr/bin/env bash
set -u
root="$(cd "$(dirname "$0")/.." && pwd)"
printf 'LUXORA Phase 01 checks\n'
if command -v php >/dev/null; then php -l "$root/backend/app/Http/Controllers/Api/V1/AuthController.php"; else echo 'PHP unavailable'; fi
if command -v npm >/dev/null && [ -d "$root/admin/node_modules" ]; then (cd "$root/admin" && npm run typecheck); else echo 'Admin dependencies unavailable; run npm ci first.'; fi
if command -v flutter >/dev/null; then (cd "$root/mobile" && flutter analyze && flutter test); else echo 'Flutter unavailable; install Flutter SDK to run mobile checks.'; fi

