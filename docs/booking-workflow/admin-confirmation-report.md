# Admin confirmation report

Added protected, tenant-scoped endpoints:

- `GET /api/v1/admin/reservations`
- `GET /api/v1/admin/reservations/{id}`
- `POST /api/v1/admin/reservations/{id}/confirm`
- `POST /api/v1/admin/reservations/{id}/reject`

Confirmation requires an authorized administrator and `reservations.update`; rejection requires a reason and releases reserved inventory transactionally. Audit and status-history records are written. An unauthenticated live request returned HTTP 401.

An authenticated admin confirm/reject run was not performed because no credentials/MFA code were supplied for test use.
