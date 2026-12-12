# Permission Response Audit

`GET /api/v1/admin/auth/permissions` returns the canonical `data.permissions` string array. The admin client maps this response without an allow-all fallback. Empty, failed and unauthenticated responses are distinct at the API boundary.
