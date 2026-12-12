# Route Inventory

The unified entry serves Customer routes at `/` and Admin routes at `/admin/*`. Customer discovery, search, hotel detail, authentication, account fallback pages, and information pages remain routed by the existing React application. Admin uses `BrowserRouter basename="/admin"`.
