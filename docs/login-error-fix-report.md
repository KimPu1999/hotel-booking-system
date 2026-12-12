# LUXORA Login Error Fix Report

Date: 2026-12-12

## Verified endpoint

The React admin calls `POST /api/v1/admin/auth/login` after `GET /sanctum/csrf-cookie`. The route exists and is registered with `web`, `throttle:auth`, session authentication, MFA handling, and server-side authorization. The request payload is `{ email, password }`; login does not apply the 8–12 character creation policy.

## Actual root cause in this environment

The repository has no `storage/logs/laravel.log` entry because the local HTTP server could not start (`Operation not permitted` binding `127.0.0.1:8000`). Independent Artisan/database evidence shows:

- PostgreSQL is configured for `127.0.0.1:5433`, database `luxora`, user `luxora`; the configured role is missing or the connection is unavailable.
- `SESSION_DRIVER=database`, so successful administrator login also requires the `sessions` table and a working PostgreSQL connection.
- `throttle:auth` uses the configured cache path; Redis is configured on `127.0.0.1:6379` and is unavailable in this environment.
- Because the login controller records login attempts in `login_attempts` before credential completion, database failure can surface as HTTP 500. This is infrastructure failure, not an invalid-password result.

## Code changes

- Updated `admin/src/features/auth/api.ts` to preserve status codes and display safe messages for 401, 403, 419, 429, and 500 responses instead of only `Request failed (500)`.
- CSRF bootstrap failures now produce a clear secure-session message and do not send a login request.
- No security control was bypassed: CSRF, throttling, database sessions, MFA, hashing, role checks, and tenant authorization remain enabled.

## Verification

- Laravel 11.44.7 Artisan bootstrap: PASS.
- Authentication route listing: PASS; expected admin login route is present.
- Password policy PHPUnit suite: PASS; 3 tests, 13 assertions.
- Admin typecheck, lint, test, and build: PASS after the error-message change.
- Live login/browser verification: BLOCKED because PostgreSQL, Redis, and local HTTP binding are unavailable.

## Required runtime repair

Provision/start PostgreSQL and Redis using the intended environment credentials, ensure the `luxora` database/user and existing authentication tables are present, then run `php artisan migrate:status` (not `migrate:fresh` or `db:wipe`), start Laravel, and repeat the login request. Existing users and password hashes must remain unchanged.
