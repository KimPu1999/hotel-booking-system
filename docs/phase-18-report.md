# Phase 18 reservation and guest-management report

Implemented one concrete reservation workflow on the existing Phase 08 foundation:

- `POST /api/v1/customer/bookings/{id}/cancel`
- Customer ownership is enforced server-side.
- Allowed source states are `pending_payment` and `confirmed`.
- Reservation status, cancellation timestamp, version, and status history update in one transaction.
- Reserved inventory is released per room type and hotel-local stay night with row locking and an inventory-version increment.
- Invalid ownership returns 404; invalid state transitions return 409.
- Payment/refund policy is deliberately not inferred; paid cancellation still requires the payment/refund workflow.

The existing repository still lacks admin reservation APIs, front-desk check-in/check-out commands, room assignment/transfer workflows, folios, group reservations, waitlists, no-show jobs, workspace authorization, Laravel bootstrap, and automated tests. Those were not replaced with fake UI actions or fabricated data.

Verification: the new service, controller, route file, and existing migrations should pass PHP syntax checks. Runtime transaction, PostgreSQL locking, inventory reconciliation, and API tests could not run because `backend/artisan`, backend tests, and a reachable database are absent.

Status: **PARTIAL / NO-GO for production front-desk operations**.
