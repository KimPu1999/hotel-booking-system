# Email verification

Registration creates a pending customer and dispatches Laravel's verification notification. Verification uses signed, expiring links and is idempotent. Resend remains authenticated and rate-limited. A frontend “I verified” action never changes the account state by itself; the app must refresh `/auth/me`.

Mailpit is the intended local development mail catcher at SMTP `127.0.0.1:1025`. App Links and Universal Links require an allowlisted production host before release.

