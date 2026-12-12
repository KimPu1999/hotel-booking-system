# MFA security

TOTP uses `pragmarx/google2fa`. Secrets are encrypted through the User model cast. Recovery codes are only returned at enrollment and are stored as password hashes. Verification attempts are bounded, a successful time step is recorded to prevent replay, and repeated failures temporarily lock verification.
