# Frontend-to-backend API matrix

| Client surface | Current API usage | Auth/header state | Error/loading state | Integration |
|---|---|---|---|---|
| Mobile home | `GET /api/v1/home` via `HomeRepository` | Shared client available; repository wiring pending | Repository throws Dio errors; screen fallback is preview | PARTIAL |
| Mobile rooms | `GET /api/v1/room-types` via `RoomRepository` | Shared client available; repository wiring pending | No typed API error mapping | PARTIAL |
| Mobile room details | Room details repository uses V1 room endpoints | Shared client available; repository wiring pending | No cancellation/error contract audit | PARTIAL |
| Mobile auth | `POST /api/v1/auth/login` via `AuthRepository` | Token stored securely; shared client available | Non-2xx payload mapping pending | PARTIAL |
| Mobile booking/payment | Screens exist; no complete repository/client wiring found | Not verified | Preview UI | UNVERIFIED |
| Mobile notifications/support | Screens exist; no repository wiring found | Not verified | Preview UI | UNVERIFIED |
| Admin login | `POST /api/v1/admin/auth/login`, logout | Sanctum/session cookies and request ID | Structured API errors now preserved | PARTIAL |
| Admin modules | Navigation routes only; no CRUD API services | No admin permission middleware | Preview/empty state | NOT INTEGRATED |

The shared mobile client is at `mobile/lib/core/network/api_client.dart`; repositories should receive its `dio` instance rather than constructing competing clients.
