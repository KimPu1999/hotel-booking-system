# Owner workspace architecture

Owner APIs are under `/api/v1/admin/owner`. `owner.access` validates an active, verified, MFA-enrolled user, resolves an organization from authenticated membership, and optionally resolves a hotel only when the user has direct hotel membership or an organization owner role. Client-supplied organization and hotel IDs never widen the server-side scope.
