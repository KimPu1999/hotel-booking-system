# Administrator authentication architecture

Browser administrators use Laravel session authentication with HttpOnly cookies, CSRF middleware, session regeneration after login, and invalidation on logout. Customer token authentication remains separate through Sanctum.

Privileged roles require TOTP MFA. Password authentication establishes only a pending MFA/setup state; full administrator access is granted after successful MFA verification or enrollment.
