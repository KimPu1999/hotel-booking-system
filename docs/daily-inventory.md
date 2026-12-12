# Daily inventory

`GenerateDailyInventoryJob` idempotently upserts active room-type dates for a bounded horizon and derives physical capacity from active physical rooms. It must not overwrite reservation or hold counters. Queue and scheduler configuration are required before production use.

