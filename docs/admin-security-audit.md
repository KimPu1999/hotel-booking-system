# Admin security audit

## Controls implemented or preserved

- Admin login rejects customer accounts and suspended/disabled accounts.
- Admin management routes require session authentication and `admin.access`.
- Permission checks are enforced on the backend through `admin.permission`.
- Organization and hotel list queries are scoped to the authenticated administrator’s memberships unless the user is a platform admin.
- Admin passwords are hashed with Laravel Hash; the bootstrap command never prints or logs passwords.
- Last active Platform Super Admin cannot be disabled, demoted, or self-removed.
- Existing request IDs, login-attempt recording, Sanctum/session configuration, and CSRF/session middleware are preserved.

## Open findings

- MFA enrollment/challenge and recovery are not implemented.
- Invitation, account activation, and session revocation UI/API flows remain incomplete.
- Full cross-tenant integration tests require `luxora_test` PostgreSQL and Redis.
- Financial maker-checker mutation endpoints require implementation before production approval.
