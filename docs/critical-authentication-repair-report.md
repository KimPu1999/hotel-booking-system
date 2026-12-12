# LUXORA Critical Authentication Root Cause Repair

Date: 2026-12-12

## Verified root causes

1. The exact user-facing message originated only in `admin/src/features/auth/api.ts`; it is a frontend fallback for CSRF or API responses with status 500 or higher. It was not a Laravel exception message.
2. `backend/.env` had an empty `APP_KEY=`. Laravel configuration inspection confirmed `config('app.key')` was empty, which can trigger `MissingAppKeyException` during encryption, CSRF/session cookie handling, and other framework operations.
3. PostgreSQL migration dependencies were incomplete: `promotions.campaign_id` implicitly referenced nonexistent `campaigns` instead of `marketing_campaigns`; `loyalty_reward_redemptions.reward_id` implicitly referenced nonexistent `rewards` instead of `loyalty_rewards`; and the destinations self-FK was moved after table creation.
4. In the live local runtime, PostgreSQL and HTTP were available, but Redis was refusing connections on `127.0.0.1:6379`. Because `throttle:auth` uses the default cache store before the controller runs, every admin login request failed before credential validation.
5. `backend/config/logging.php` contained a stray unterminated configuration fragment after the returned array, causing `unexpected token "=>"`. The file was reconstructed as valid Laravel 11 logging configuration with a writable `single` channel.

## Repairs implemented

- Generated an APP_KEY because the existing value was empty; no non-empty key was replaced. The key value is not recorded in this report.
- Cleared Laravel configuration cache and verified a non-empty loaded key without exposing it.
- Repaired `backend/config/logging.php`; `php -l`, `php artisan --version`, `php artisan about`, and config clearing now execute.
- Corrected `promotions.campaign_id` to reference `marketing_campaigns`.
- Corrected `loyalty_reward_redemptions.reward_id` to reference `loyalty_rewards`.
- Corrected destinations UUID/self-FK creation order.
- Preserved the 8–12 character password creation policy; existing login only checks the stored hash.
- Preserved CSRF, Sanctum, MFA, rate limiting, sessions, role permissions, and tenant isolation.
- Frontend now distinguishes 401/403/419/429/503 from unexpected errors and does not convert invalid credentials into service-unavailable text.
- Added database cache tables and switched the local `CACHE_STORE` to `database` as a safe rate-limit fallback while Redis is unavailable. CSRF and authentication throttling remain enabled; `QUEUE_CONNECTION=redis` is unchanged.
- Repaired the HR `employees.manager_id` self-FK creation order and completed the pending HR migration.

## Verification evidence

- `php artisan --version`: PASS — Laravel 11.44.7.
- `php artisan config:clear`: PASS.
- Loaded APP_KEY check: PASS — non-empty; value withheld.
- Logging configuration/bootstrap: PASS — `php artisan about` reports `Logs single`.
- Authentication route listing: PASS — `/api/v1/admin/auth/login` exists.
- PHP lint and PHPUnit: PASS — 3 tests, 13 assertions; 2 existing PHP deprecations.
- Live migration status: migrations 01–23 `Ran` after the dependency repairs.
- Health endpoint: PASS — HTTP 200.
- CSRF endpoint: PASS — HTTP 204.
- Non-credential login smoke test: PASS through CSRF/throttle/controller — HTTP 401 with structured `INVALID_CREDENTIALS`, not 500/503.
- Live administrator login/MFA/dashboard verification: BLOCKED because the database currently contains no administrator account and Redis is still unavailable.

## Next commands in the user runtime

Run from `backend/` using the already-running server; do not start a second server on port 8000:

```bash
php artisan config:clear
php artisan migrate:status
php artisan migrate
curl -i http://127.0.0.1:8000/sanctum/csrf-cookie
curl -i http://127.0.0.1:8000/api/v1/health
```

The migration command is safe for pending migrations and does not delete existing records. Do not run `migrate:fresh` or `db:wipe`. If a new migration error appears, it is the next concrete dependency to repair. Once migrations complete, test the real admin CSRF → login → MFA → dashboard → refresh → logout flow.

## Remaining blockers

The final acceptance criteria cannot be marked PASS until Redis is reachable or the deployment explicitly accepts the database cache fallback, an authorized admin account exists, MFA is enrolled, and the browser login flow succeeds. No fabricated credential, account verification, or screenshot is claimed.
