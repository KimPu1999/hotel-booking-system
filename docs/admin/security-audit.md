# Administrator security audit

Static controls verified: no admin tokens are stored by the client, customer accounts are rejected by admin login, password input is not logged, role/permission middleware is server-side, invitation tokens are hashed, MFA secrets are encrypted, recovery codes are hashed, and last-super-admin protection is enforced.

Runtime security testing is blocked until `luxora_test` PostgreSQL and Redis are available.
