# Reservation inventory

Hold creation locks `room_type_daily_inventory`, checks every occupied night, increments held quantity and inventory version, and records nightly hold allocations. Reservation conversion decrements held quantity and increments reserved quantity. Missing inventory is a conflict, not unlimited stock.

