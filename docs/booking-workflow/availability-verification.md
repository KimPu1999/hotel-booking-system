# Availability verification

Availability checks each requested night and subtracts maintenance, blocked, reserved and held quantities. Booking hold creation locks inventory rows transactionally and the hold-to-reservation conversion moves held quantity to reserved quantity transactionally.

The search response explicitly marks availability as not guaranteed until a hold is created. No inventory data was changed by the verification request.
