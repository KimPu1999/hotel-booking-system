# LUXORA Authentication Service Repair Report

Date: 2026-12-12

## Root cause

The frontend message originated in `admin/src/features/auth/api.ts`, where any HTTP response at or above 500 was mapped to a generic unavailable-service message. The underlying runtime failure was verified rather than inferred:

- `php artisan optimize:clear` fails with `Predis\Connection\ConnectionException: Operation not permitted [tcp://127.0.0.1:6379]`.
- `php artisan migrate:status` fails with `SQLSTATE[08006]` connecting to PostgreSQL `127.0.0.1:5433`.
- `pg_isready -h 127.0.0.1 -p 5433` reports no response.
- `redis-cli` is unavailable and the Redis endpoint is not reachable.
- Laravel can bootstrap and list routes, but the local server cannot bind to `127.0.0.1:8000` in this environment.
- No `storage/logs/laravel.log` exists beyond `.gitkeep`; the exact dependency stack traces are captured in the command output and Laravel's emitted local error log during the failed commands.

Login is therefore blocked by required infrastructure. The password policy update is not the cause: login still validates only required string credentials and uses the stored hash; creation rules are not applied during login.

## Endpoint and architecture

The verified endpoint is `POST /api/v1/admin/auth/login`, preceded by `GET /sanctum/csrf-cookie`. It uses `web`, `throttle:auth`, session authentication, account-state checks, login-attempt recording, MFA challenge/enrollment, and server-side administrator authorization. `SESSION_DRIVER=database`, so PostgreSQL is required for session persistence. Existing APP_KEY was preserved.

## Implemented repairs

- Added narrow API exception rendering in `backend/bootstrap/app.php`: confirmed PostgreSQL connection failures and Predis connection failures now return structured HTTP 503 with `DEPENDENCY_UNAVAILABLE` instead of misleading 500. Exceptions remain logged; ordinary query/programming errors are not suppressed.
- Updated `admin/src/features/auth/api.ts` to show safe status-specific messages for 401, 403, 419, 429, and 503/500 responses, preserving request IDs and response codes.
- CSRF bootstrap failures now stop the login attempt and show a secure-session message.
- Preserved CSRF, throttling, MFA, hashing, database sessions, tenant isolation, role checks, and logout/session regeneration.

## Verification

- `composer validate --no-check-publish`: PASS.
- `php artisan --version`: PASS — Laravel 11.44.7.
- Admin authentication routes: PASS — 9 routes listed, including the expected login endpoint.
- PHP lint: PASS.
- PHPUnit: PASS — 3 tests, 13 assertions; 2 existing PHP deprecations.
- Admin typecheck/lint/test/build: PASS in the preceding repair verification.
- Database migration status: BLOCKED by PostgreSQL connectivity.
- Redis/cache clear: BLOCKED by Redis connectivity.
- Browser login, dashboard, device authentication, and screenshots: UNVERIFIED because the server cannot start and no browser session is available.

## Remaining blocker

Start/provision PostgreSQL on the configured host/port with the intended `luxora` database/user and existing migrations, and start Redis on the configured endpoint. Then run `php artisan migrate:status` (never `migrate:fresh` or `db:wipe`), start Laravel and React Admin, and repeat the complete browser login/dashboard/logout flow. No users, password hashes, or business data were deleted or modified.
