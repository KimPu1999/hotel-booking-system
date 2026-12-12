# LUXORA API inventory

This inventory is generated from `backend/routes/api.php` because the repository does not contain `backend/artisan`; `php artisan route:list` therefore cannot run. The JSON companion records every route declaration currently present, its controller, authentication boundary, and implementation confidence.

## Contract

All business routes are under `/api/v1`. Successful controller responses generally use `success`, `message`, `data`, and `meta`; errors use `success`, `message`, `code`, `errors`, and `request_id`. Request correlation is now emitted by the mobile/admin clients, but a server middleware is still required to guarantee it for every request.

| Area | Routes | Auth boundary | Pagination/cache | Status |
|---|---:|---|---|---|
| Health/version | 3 | Public | None | IMPLEMENTED / runtime unverified |
| Discovery/content | 10 | Public | Controller-specific | IMPLEMENTED / runtime unverified |
| Search/rooms/details | 13 | Public | Search/page parameters; room details cache | IMPLEMENTED / runtime unverified |
| Authentication | 11 | Public, signed, or Sanctum | Throttled auth actions | IMPLEMENTED / runtime unverified |
| Booking/payment | 10 | Sanctum | No idempotency middleware found | IMPLEMENTED / runtime unverified |
| Customer/profile/experience | 14 | Sanctum | Several list endpoints paginate | IMPLEMENTED / runtime unverified |
| Notifications/support | 9 | Sanctum | Notifications/tickets paginate | IMPLEMENTED / runtime unverified |
| Admin auth | 3 | Web session | No admin permission middleware found | IMPLEMENTED / runtime unverified |

## Audit findings

- The route file contains no admin CRUD routes for hotels, rooms, reservations, payments, support operations, or knowledge-base content; the React navigation is therefore a UI shell for those areas, not an integrated admin API.
- No route names, explicit permission middleware, idempotency middleware, request-resource classes, webhook routes, or API-specific exception handler are present.
- `search/suggestions` and `search/hotels` use a `throttle:auth` alias even though the application bootstrap/rate-limiter registration is absent; runtime behavior is UNVERIFIED.
- The public `POST /checkout/coupons/validate` route must be treated as a calculation preview only and revalidated server-side during reservation/payment.
- Booking creation and payment mutation endpoints lack visible idempotency-key handling in the route/controller layer.

See [api-inventory.json](./api-inventory.json) for the route-level source record and [api-audit-report.md](./api-audit-report.md) for release blockers.
