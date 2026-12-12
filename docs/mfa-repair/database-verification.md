# MFA Database Verification

MFA fields exist on `users`: encrypted `mfa_secret`, `mfa_enabled_at`, failed-attempt lock fields, TOTP replay step, and hashed recovery-code JSON. Migrations are complete through migration 23. No user records were deleted or reset.
