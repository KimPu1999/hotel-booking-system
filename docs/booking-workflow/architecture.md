# Booking workflow architecture

The canonical flow is: public search -> customer Sanctum login -> booking session -> transactional inventory hold -> reservation conversion -> payment/approval -> customer booking history. PostgreSQL `room_type_daily_inventory` is authoritative; Redis is not used for availability. Existing `BookingHoldService`, `AvailabilityService`, `RoomPricingService`, and `ReservationWorkflowService` were reused.

The customer site runs on port 3000 and the admin site on port 5173. No duplicate booking engine was created.
