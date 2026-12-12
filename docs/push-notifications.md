# Push notifications

Device tokens are registered per authenticated user and installation. Tokens are encrypted at rest; only a fingerprint is used for uniqueness and deduplication. Revoked tokens remain auditable.

The intended production adapter is FCM for Android/iOS, with APNs configuration added if native delivery is separated. Payloads should contain a notification reference and safe action metadata, never payment secrets, full reservation details, or support-message bodies. FCM credentials, background handlers, deep links, and provider callbacks remain deployment work.
