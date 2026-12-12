# Search engine

`POST /api/v1/search/hotels` validates ISO dates, per-room guest allocations, bounded room count, and stay length before candidate filtering. Results are explicitly non-guaranteed and do not reserve inventory. `GET /api/v1/search/suggestions` returns published destination and hotel suggestions only.

