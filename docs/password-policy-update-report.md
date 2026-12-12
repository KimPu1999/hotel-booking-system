# LUXORA Global Password Policy Update

Date: 2026-12-12  
Policy: 8–12 characters, at least one uppercase letter, lowercase letter, number, special character, and matching confirmation.

## Implemented

- Added centralized Laravel rule: `backend/app/Support/PasswordPolicy.php`.
- Applied it to customer registration, customer change/reset password, administrator creation, and administrator invitation acceptance.
- Updated `luxora:create-super-admin` to use the same validator and updated its prompt/error text.
- Preserved `Hash::make`, MFA, login throttling, token/session handling, reset-token handling, tenant/RBAC middleware, and existing password hashes.
- Login validation remains `required|string` only, so existing passwords—including passwords longer than 12 characters—continue to work and are never truncated.
- Updated the public website registration placeholder to use 8–12 browser constraints and confirm-password fields.
- Removed the obsolete admin login minimum-length check; login is not password creation.
- Updated the mobile login validator so it does not reject existing passwords based on length and enabled its visibility toggle.
- Updated authentication/admin documentation and added backend boundary/complexity tests.

## Actual verification

| Check | Result |
|---|---|
| Backend PHP lint | PASS |
| Backend PHPUnit | PASS — 3 tests, 13 assertions; 2 existing deprecations |
| Admin typecheck/lint/test/build | PASS — 1 frontend test |
| Public web typecheck/test/build | PASS — 1 frontend test |
| Repository conflict scan | No obsolete `Password::min(12)`, `at least 12`, or `minLength={12}` creation/login rules found; current 12 references are policy documentation/text |
| Flutter tests/build | BLOCKED — Flutter CLI unavailable in this environment |
| Browser form verification | UNVERIFIED — no browser session available |
| Live API/database flows | BLOCKED — PostgreSQL/Redis services unavailable |

## Boundary coverage

The backend test accepts lengths 8, 9, 10, 11, and 12 when complexity rules pass; rejects 7 and 13; rejects confirmation mismatch; and rejects missing uppercase/lowercase/number/special-character requirements.

## Remaining issues

The existing mobile/public applications contain foundation-level authentication screens rather than complete registration/reset/change screens. Their server-side API remains authoritative, but those additional mobile/browser flows require implementation and device/browser verification when the runtime and Flutter toolchain are available. No existing user passwords or password hashes were modified.
