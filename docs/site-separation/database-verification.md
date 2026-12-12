# Database verification

Live elevated check: PostgreSQL connection PASS; migrations 2026_01_01 through 2026_01_23 all report `Ran`. No `migrate:fresh` or destructive database command was used.

APP_KEY check PASS with its value hidden. Redis check is BLOCKED: the configured local Redis endpoint refused/unavailable connection. Cache and sessions use the database; queue remains configured for Redis and therefore needs Redis before queue processing is operational.
