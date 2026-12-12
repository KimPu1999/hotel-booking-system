# Authentication architecture

Mobile customers use revocable Sanctum personal access tokens stored only in Flutter Secure Storage. The browser admin uses Sanctum stateful sessions, CSRF, HttpOnly cookies, and server-side authorization. The two strategies are intentionally separate. Public registration always writes `platform_role=customer`; client-supplied roles, permissions, organization IDs, and hotel IDs are ignored.

Account states are `pending_verification`, `active`, `suspended`, and `disabled`. Unverified accounts cannot use the protected customer flow. Passwords require a minimum length of 12 characters and are never logged or persisted in client preferences.

