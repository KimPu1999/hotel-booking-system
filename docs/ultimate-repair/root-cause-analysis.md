# Root Cause Analysis

Verified P0 issues: empty local `APP_KEY`; malformed `config/logging.php`; PostgreSQL migration FK/table-name defects; unavailable runtime services in the agent environment. The frontend unavailable message is only a fallback in `admin/src/features/auth/api.ts`, not the underlying exception.

Repairs preserve CSRF, MFA, sessions, hashing, throttling, tenant isolation, and authorization. Existing business data and password hashes were not deleted or reset.
