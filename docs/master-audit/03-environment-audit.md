# Environment Audit

APP_KEY loads without disclosure; logging loads; DB is configured PostgreSQL; cache/queue use Redis; sessions use database. `luxora:env-check` reports DB/Redis BLOCKED in the agent runtime.
