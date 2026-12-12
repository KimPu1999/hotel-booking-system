# Session management

Mobile logout revokes the current Sanctum token; logout-all revokes all tokens for the user. Admin logout invalidates the browser session and regenerates the CSRF token. Browser idle and absolute timeouts must be enforced server-side; frontend timers are informational only.

