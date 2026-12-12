# Booking holds

Holds default to ten minutes, use backend expiration timestamps, lock inventory rows in a deterministic transaction, and allocate every occupied night in `[check_in, check_out)`. Expiration and release are idempotent; conversion moves held quantity to reserved quantity without an availability gap.

