# Organization activation

Demo organizations are activated only by the explicit local command `php artisan luxora:seed-demo --force-local`; production and non-local environments are rejected. Existing platform status APIs retain reason validation, status history, audit logging and permission middleware for real organization changes.

Live sanitized verification: active organizations=3.
