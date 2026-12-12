# Final feature matrix

| Feature | Frontend | Backend/API | Database | Tests/evidence | Status |
|---|---|---|---|---|---|
| Customer auth | Partial mobile/admin source | Auth routes/controller | users/tokens/sessions migrations | PHP/static only | BLOCKED |
| Discovery/search | Partial mobile repositories/screens | Public V1 controllers/services | content/room/inventory migrations | No API runtime | UNVERIFIED |
| Booking/holds | Preview/mobile repository foundation | Transactional hold/reservation service | booking/reservation/inventory tables | No concurrency tests | PARTIAL |
| Reservation cancellation | No completed UI integration | Ownership-scoped API + workflow service | status history + inventory counters | Syntax only | PARTIAL |
| Payments/refunds | Preview/provider capability declarations | Payment intent/history only | payment tables | No provider/reconciliation tests | FOUNDATION ONLY |
| Notifications/support | Screens and API foundation | Customer notification/ticket routes | communication tables | No delivery/WebSocket tests | FOUNDATION ONLY |
| Admin dashboard | Responsive shell/navigation | No dashboard aggregate API | No workspace query model | Build blocked | PARTIAL |
| Multi-tenant groups | Selector unavailable state | Hotel/org integrity check | hotel_groups relation | No tenant isolation tests | PARTIAL |
| Accounting | None connected | Ledger posting service | accounting books/periods/journal tables | No PostgreSQL tests | FOUNDATION ONLY |
| Security | Secure storage/admin cookie intent | login audit, request ID middleware | login attempts | No runtime MFA/policy tests | PARTIAL |
| Deployment | Templates only | No runnable Laravel artifact | Compose template | Docker unavailable | NO-GO |
