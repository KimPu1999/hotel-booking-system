# API Integration

Customer API calls use `VITE_API_BASE_URL`. Hotel discovery calls `GET /api/v1/hotels`, hotel detail calls `GET /api/v1/hotels/{slug}`, and date search calls `POST /api/v1/availability/search`. Laravel remains the single backend and PostgreSQL remains unchanged.
