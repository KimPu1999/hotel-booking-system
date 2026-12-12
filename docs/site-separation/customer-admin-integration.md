# Customer/admin integration status

The canonical Laravel API is shared by both sites. Existing public discovery, customer auth, reservations, payments, customer experience, admin auth, RBAC, platform, and operational route groups remain in `backend/routes/api.php`.

Backend route and database wiring exists for the listed domains, but complete end-to-end UI verification for every booking, payment, CMS, HR, finance, and support workflow was not proven in this run.
