# Session management

Admin logout invalidates the current session and regenerates the CSRF token. Logout-all deletes database-backed sessions for the administrator before invalidating the current session. Session idle/absolute policy values are defined in `config/admin.php`; runtime enforcement requires the configured database session store.
