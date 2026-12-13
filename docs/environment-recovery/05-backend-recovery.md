# Backend recovery

The existing Laravel backend remained intact. php artisan about, route listing, schedule listing and luxora:env-check ran. APP_KEY was reported only as configured/hidden. The API health endpoint returned HTTP 200 and the CSRF endpoint returned HTTP 204. PHP 8.5 deprecation notices for MySQL SSL constants remain non-blocking for the PostgreSQL runtime.
