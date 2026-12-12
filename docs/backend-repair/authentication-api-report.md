# Authentication API Report

- `GET /api/v1/health`: HTTP 200.
- `GET /sanctum/csrf-cookie`: HTTP 204.
- Non-credential login smoke test: HTTP 401 `INVALID_CREDENTIALS`, proving the request reaches authentication instead of failing at Redis/CSRF.
- Admin login with an existing super-admin requires MFA enrollment; both inspected super-admin records have MFA disabled.
- Frontend now sends the decoded `X-XSRF-TOKEN` header for login, logout and MFA POST requests.
