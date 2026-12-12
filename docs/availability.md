# Availability

`room_type_daily_inventory` is a controlled projection. Public availability is the minimum across every occupied night after capacity, maintenance, blocks, reservations, holds, and sales limits. Missing inventory is `inventory_not_initialized`, never unlimited availability.

