# Authentication State Audit

Public web now has explicit `initializing`, `guest`, `authenticating`, `authenticated`, `session-expired` and `error` states backed by `/auth/me`. Customer tokens are held in session storage, not local storage. Admin restores identity and permissions from `/admin/auth/me` and `/admin/auth/permissions` on protected route entry.
