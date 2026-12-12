# Phase 23 test matrix

| Suite | Intended command | Result in this workspace | Evidence |
|---|---|---|---|
| PHP syntax/migration regression | `scripts/phase23-static-test.sh` | Available and executed | Script output |
| Route/controller contract | `scripts/api-audit.sh` | Available and executed | Script output |
| Laravel feature/integration tests | `php artisan test` | BLOCKED: `backend/artisan` absent and `backend/tests` absent | Repository audit |
| PostgreSQL integrity/concurrency | Laravel tests against isolated PostgreSQL | BLOCKED: no reachable server at `127.0.0.1:5433` | `pg_isready` result |
| Admin TypeScript/build/Vitest | `npm run typecheck && npm run build && npm test` | BLOCKED: `admin/node_modules` absent; package lock absent | Repository audit |
| Flutter analyze/test | `flutter analyze && flutter test` | BLOCKED: Flutter SDK absent | Repository check |
| Browser/Playwright | Playwright suite | NOT IMPLEMENTED: no Playwright setup or tests | Repository audit |
| Performance benchmarks | documented seeded benchmark | NOT RUN: no live application/database | No fabricated metrics |
| Security tests | auth/tenant/abuse suite | PARTIAL: static source checks only | Phase 22 report |

No blocked suite is marked passed. No test data, financial records, or production database was modified.
