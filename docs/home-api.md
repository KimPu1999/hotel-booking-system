# Home API

`GET /api/v1/home` returns `{success,message,data,meta}` with `version`, `locale`, and ordered `sections`. The initial implementation bounds sections to 20 and uses a locale-specific Redis/cache key. Private personalization is intentionally not embedded in this shared response.

