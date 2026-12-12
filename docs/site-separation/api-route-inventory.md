# API route inventory

The route file retains logical groups for public discovery, `/auth/*`, authenticated customer operations, `/admin/auth/*`, `/admin/*`, platform operations, and provider webhooks. The new admin bootstrap route is `GET /api/v1/admin/auth/bootstrap`.

Use `php artisan route:list` for the authoritative current inventory; this report does not claim every route is backed by a completed frontend screen.
