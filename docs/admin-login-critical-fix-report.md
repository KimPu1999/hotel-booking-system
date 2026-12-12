# LUXORA Admin Login Critical Fix Report

Date: 2026-12-12

## Final status

**BLOCKED by local infrastructure.** The login source and route are present, the password policy does not affect existing-account login, and automated source tests pass. Actual administrator login cannot be completed because the configured PostgreSQL and Redis services are unavailable and Docker is not installed in this environment.

## Actual findings

### Endpoint

The React Admin client calls `GET /sanctum/csrf-cookie`, then `POST /api/v1/admin/auth/login` with `{ email, password }`, cookies enabled, and an `X-Request-ID`. Laravel route listing confirms the expected login endpoint and MFA endpoints.

### Root cause

- `php artisan migrate:status` fails with SQLSTATE `08006` connecting to PostgreSQL `127.0.0.1:5433`.
- `pg_isready -h 127.0.0.1 -p 5433` reports no response.
- `php artisan optimize:clear` fails with Predis connection error to `127.0.0.1:6379`.
- `SESSION_DRIVER=database`; therefore login session persistence depends on PostgreSQL and the `sessions` table.
- `throttle:auth` and configured cache depend on Redis.
- Docker is not installed, so the repository's `docker-compose.yml` services cannot be started here.
- No `storage/logs/laravel.log` exists beyond `.gitkeep`; exact local command stack traces identify Redis `Predis\Connection\ConnectionException` and PostgreSQL `QueryException`/PDO SQLSTATE `08006`.

The prior `destinations_parent_id_foreign` migration was repaired by creating the UUID primary-key table first and adding the self-referencing FK afterward. That repair has not been executed against a real database because the database is unreachable.

## Code repairs applied

- `backend/database/migrations/2026_01_03_000000_create_discovery_content_foundation.php`: separated `destinations` creation from its self-referencing foreign key; preserved UUID primary key and `ON DELETE SET NULL`.
- `backend/bootstrap/app.php`: confirmed database/Redis connection exceptions on API requests return structured `503 DEPENDENCY_UNAVAILABLE` while remaining logged; ordinary application/query errors are not swallowed.
- `admin/src/features/auth/api.ts`: status-specific safe error handling and CSRF bootstrap failure handling.
- Password policy remains centralized and applies only to password creation/reset/change/invitation flows; login still accepts existing hashes of any valid length.

## Security preserved

APP_KEY was not regenerated. CSRF, secure password hashing, database sessions, rate limiting, MFA, role/permission checks, tenant isolation, and logout/session regeneration were not bypassed. No users, password hashes, reservations, or financial records were changed.

## Verification results

| Check | Result |
|---|---|
| `composer validate --no-check-publish` | PASS |
| `php artisan --version` | PASS — Laravel 11.44.7 |
| Admin auth route listing | PASS |
| PHP lint | PASS |
| PHPUnit | PASS — 3 tests, 13 assertions; 2 existing deprecations |
| Password boundary tests | PASS — 8–12 accepted with complexity; 7/13 and invalid complexity rejected |
| `migrate:status` | BLOCKED — PostgreSQL unavailable |
| Redis connectivity/cache clear | BLOCKED — Redis unavailable |
| Admin typecheck/lint/test/build | PASS in the repair run |
| Authorized admin login | NOT VERIFIED — no reachable DB/services or test account access |
| Browser network/dashboard/MFA/logout/screenshots | NOT VERIFIED — backend cannot start here |

## Required completion steps

On a machine with Docker or installed PostgreSQL/Redis:

1. Start the configured services from the repository's compose configuration or provision equivalent services.
2. Verify the existing `luxora` database/user and credentials without exposing secrets.
3. Run `php artisan migrate:status`; inspect the pending SQL and take an approved backup.
4. Run `php artisan migrate` only after reviewing the target database state. Never run `migrate:fresh` or `db:wipe`.
5. Verify an existing authorized administrator or use `php artisan luxora:create-super-admin` interactively; do not hardcode or reset credentials.
6. Start Laravel/Admin and perform real CSRF, login, MFA, dashboard, refresh, logout, and subsequent-login checks.

No production or browser success is claimed until those steps are executed.
