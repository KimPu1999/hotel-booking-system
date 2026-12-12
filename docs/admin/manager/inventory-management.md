# Inventory management

The manager inventory endpoint uses PostgreSQL daily inventory and calculates available capacity after maintenance, blocks, holds and reservations. No Redis mutation or frontend-only decrement was introduced. Adjustment preview/commit remains pending.
