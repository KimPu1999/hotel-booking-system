# Hotel Manager architecture

Manager APIs live under `/api/v1/admin/manager`. `manager.access` requires an active, verified, MFA-enrolled user with an explicit hotel membership and the Hotel Manager role. Every request requires a hotel context and resolves organization, hotel timezone, currency and business date server-side.
