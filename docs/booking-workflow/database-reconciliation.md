# Database reconciliation

Live PostgreSQL verification previously confirmed migrations 2026_01_01 through 2026_01_23 are `Ran`. No destructive reset was used. The booking workflow uses existing `booking_sessions`, `booking_holds`, `booking_hold_items`, `booking_hold_nights`, `reservations`, `reservation_rooms`, `reservation_contacts`, `reservation_status_histories`, and `room_type_daily_inventory` tables.

Redis remains unavailable locally; it is not the source of truth for inventory.
