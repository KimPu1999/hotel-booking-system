# Authentication architecture

Mobile customers use revocable Sanctum personal access tokens stored only in Flutter Secure Storage. The browser admin uses Sanctum stateful sessions, CSRF, HttpOnly cookies, and server-side authorization. The two strategies are intentionally separate. Public registration always writes `platform_role=customer`; client-supplied roles, permissions, organization IDs, and hotel IDs are ignored.

Account states are `pending_verification`, `active`, `suspended`, and `disabled`. Unverified accounts cannot use the protected customer flow. New passwords require 8–12 characters, uppercase, lowercase, a number, a special character, and matching confirmation. Existing passwords are not changed, truncated, or rejected at login solely because they exceed 12 characters. Passwords are never logged or persisted in client preferences.

