# LUXORA Unified Frontend Migration Report

## Implemented

- Added the canonical `frontend/` Vite application on port `5173` with `strictPort: true`.
- The public Customer Website owns `/` and customer routes.
- The Admin Website owns `/admin/*` through `BrowserRouter basename="/admin"`.
- Preserved the existing `web/` and `admin/` source trees; no application was deleted.
- Added one dependency manifest and lockfile for the unified entry point.
- Added `make frontend` and included the unified app in `make setup` and `make build`.
- Updated administrator MFA/login redirects to the `/admin` namespace.

## Verified

- Unified typecheck: passed.
- Unified ESLint: passed.
- Unified unit test: passed.
- Unified production build: passed.
- Existing Admin typecheck/lint/test/build: passed.
- Existing Customer typecheck/test/build: passed.
- Local Vite responses for `/`, `/admin/login`, and `/admin/dashboard`: HTTP 200.

## Remaining verification boundaries

- Browser click-through, screenshots, simultaneous authenticated sessions, booking end-to-end flow, and MFA browser flow require a browser automation session and authenticated test accounts; they were not fabricated.
- The Redis dependency remains unavailable in the local environment, as documented by the existing system readiness checks.
- Existing business modules that do not yet have backend CRUD remain explicitly unavailable; this migration does not invent those actions.

## Startup

```sh
cd frontend
npm ci
npm run dev
```

The Laravel backend remains the existing service on `http://localhost:8000` and the PostgreSQL database remains unchanged.
