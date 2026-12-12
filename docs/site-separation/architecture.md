# LUXORA site separation architecture

Verified on 2026-12-12 (Asia/Yangon).

- `web/` is the customer React/Vite application and runs on `http://localhost:3000`.
- `admin/` is the administrator React/Vite application and runs on `http://localhost:5173`.
- `backend/` is the canonical Laravel API and runs on `http://localhost:8000`.
- `mobile/` remains the existing Flutter client.

No duplicate backend, database, or booking engine was created. The two web applications have independent package manifests, lockfiles, Vite entry points, layouts, API/auth code, tests, and builds.
