# Backend Runtime Repair — Root Cause

- Laravel 11.44.7 runs on PHP 8.5.6.
- PostgreSQL was healthy; migrations 01–23 now complete.
- Redis at `127.0.0.1:6379` is unavailable. Authentication throttling therefore failed before the controller when Redis was the cache store.
- Admin fetch did not transmit the `X-XSRF-TOKEN` header, causing CSRF 419 responses.
- Both existing platform super-admin records are active and verified, but MFA is not enrolled.
- PHP 8.5 deprecation notices came from Laravel 11.44.7 vendor MySQL config. Vendor files were not modified.
