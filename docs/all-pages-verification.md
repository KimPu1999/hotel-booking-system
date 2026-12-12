# All-pages verification

## Results

- Admin route shell: PARTIAL. Existing routes render through the shared layout.
- Public route shell: PARTIAL. `web/` exposes the requested public route surfaces and builds.
- Backend route registration: PASS — 74 routes listed.
- Database-backed page data: BLOCKED — PostgreSQL role `luxora` is unavailable.
- Cache/queue-backed page data: BLOCKED — Redis is unavailable.
- Flutter pages: UNVERIFIED — Flutter SDK unavailable.

## Not claimed

No CRUD, booking, payment, tenant-isolation, or browser screenshot result is marked successful solely because a route exists. See `website-defect-register.json` for the open defects.
