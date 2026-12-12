# System monitoring

`GET /api/v1/admin/platform/system/overview` probes Laravel availability, PostgreSQL with `select 1`, and Redis with a ping. Queue, scheduler and websocket values are explicitly reported as not configured or unknown until a live deployment supplies verifiable workers and schedules.
