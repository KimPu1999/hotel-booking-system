# Front desk architecture

Front desk APIs use `/api/v1/admin/front-desk` and `frontdesk.access`. Access requires an active, verified, MFA-enrolled receptionist with direct membership in the selected hotel. The existing reservation, hold, pricing, inventory and payment engines remain authoritative.
