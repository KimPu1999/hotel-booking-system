# API contract

Every API response uses `{ success, message, data, meta }`. Validation returns HTTP 422, unauthenticated requests return 401, forbidden requests return 403, missing resources return 404, conflicts return 409, and unexpected errors return 500 without stack traces in production.

Implemented public endpoints: `GET /api/v1/health`, `GET /api/v1/ready`, `GET /api/v1/version`, `POST /api/v1/auth/register`, and `POST /api/v1/auth/login`. Authenticated endpoints: `POST /api/v1/auth/logout` and `GET /api/v1/auth/me`.

