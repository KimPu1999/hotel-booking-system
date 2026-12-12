# Home and discovery

The customer Home API is a single bounded request at `GET /api/v1/home?locale=en|my`. Published home versions determine section order; disabled and unknown sections are excluded from the Flutter registry. Discovery endpoints expose only published hotels, active categories/destinations/amenities, and currently valid published offers.

