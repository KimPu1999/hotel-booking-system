# Authentication Environment Verification

APP_KEY is loaded without exposing its value. Session driver is `database`; cache and queue are `redis`; Sanctum stateful domains include localhost and 127.0.0.1 admin origins; CORS credentials are enabled. `php artisan luxora:env-check` currently reports APP_KEY PASS and database/Redis BLOCKED in the agent runtime.
