# Security testing

The current environment cannot run Laravel, Flutter, or npm dependency-backed tests. Before acceptance, run isolated PostgreSQL `luxora_test` and Redis services and cover invalid credentials, rate limits, verification signatures, reset-token reuse, logout-all, customer-admin rejection, CSRF, cross-tenant access, and role escalation. No test result is reported as passed unless it executes.

