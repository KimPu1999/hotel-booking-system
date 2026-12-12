# Repository audit

The repository contains independent `web/` (customer), `admin/` (administrator), `backend/` (Laravel), and `mobile/` (Flutter) applications. Existing canonical search, availability, booking-hold, reservation, payment, RBAC and MFA code was reused. No duplicate application or booking engine was created.

The customer and admin Vite applications build independently; several admin routes remain module foundations rather than full CRUD screens.
