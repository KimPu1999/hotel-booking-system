# Booking workflow

The backend canonical flow is search → authenticated booking session → transactional hold → reservation conversion. Inventory uses row locks and PostgreSQL quantities. Admin reservation list/detail/confirm/reject endpoints are tenant/permission protected; rejection releases reserved inventory and records audit/status history.

An authenticated browser booking/confirmation flow was not executed. Pay-at-hotel and external payments remain operationally unverified.
