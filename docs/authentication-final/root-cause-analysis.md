# Authentication Final Root-Cause Analysis

The unavailable-service text is a frontend fallback in `admin/src/features/auth/api.ts`. Current runtime checks show APP_KEY loaded, but PostgreSQL/Redis/HTTP services are unavailable in the agent environment. Earlier verified source defects were an empty APP_KEY, malformed logging config, and migration FK/table-name errors; those were repaired. Invalid credentials remain distinct from dependency outages in the API client.
