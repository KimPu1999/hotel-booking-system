# Authentication API

Customer endpoints: `POST /api/v1/auth/register`, `POST /api/v1/auth/login`, `POST /api/v1/auth/logout`, `POST /api/v1/auth/logout-all`, `GET /api/v1/auth/me`, `POST /api/v1/auth/change-password`, `GET /api/v1/auth/email/verify/{id}/{hash}`, `POST /api/v1/auth/email/resend`, `POST /api/v1/auth/forgot-password`, and `POST /api/v1/auth/reset-password`.

Admin session endpoints: `POST /api/v1/admin/auth/login`, `POST /api/v1/admin/auth/logout`, and `GET /api/v1/admin/auth/me`. Responses retain `{success,message,data,meta}` for success and add stable `code`, `errors`, and `request_id` fields for errors.

