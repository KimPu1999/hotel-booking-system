# Owner API inventory

Implemented routes are available under `php artisan route:list --path=admin/owner`: context, dashboard, organization profile, legal entities, hotels, inventory, reservations, analytics, subscription, audit logs and settings. All routes are protected by `web`, `auth`, `owner.access`, and capability middleware where applicable.
