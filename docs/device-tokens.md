# Device tokens

`POST /api/v1/customer/devices` registers an installation, platform, provider token, permission status, and app version. The raw token is encrypted; the SHA-256 fingerprint supports uniqueness without exposing it in logs.

Clients should re-register after token rotation, permission changes, reinstall, or logout. A production worker should revoke provider-invalid tokens and preserve the audit trail.
