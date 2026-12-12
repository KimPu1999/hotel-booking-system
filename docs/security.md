# Security foundation

Passwords use Laravel hashing, registration forces the `customer` role, tokens are revocable, authentication is rate-limited, and secrets are excluded by `.gitignore`. Production must set `APP_DEBUG=false`, use HTTPS, restrict CORS and stateful domains, use secure cookies, and configure real secret values outside source control. MFA, payment webhook signatures, and idempotency keys are Phase 02 prerequisites.

