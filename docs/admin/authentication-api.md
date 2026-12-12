# Administrator authentication API

Implemented endpoints include:

- `POST /api/v1/admin/auth/login`
- `POST /api/v1/admin/auth/logout`
- `POST /api/v1/admin/auth/logout-all`
- `GET /api/v1/admin/auth/me`
- `POST /api/v1/admin/auth/mfa/setup`
- `POST /api/v1/admin/auth/mfa/confirm`
- `POST /api/v1/admin/auth/mfa/verify`
- `POST /api/v1/admin/auth/mfa/recovery`
- `POST /api/v1/admin/invitations/accept`

Admin management and invitation endpoints are protected by session authentication and server-side permissions.
