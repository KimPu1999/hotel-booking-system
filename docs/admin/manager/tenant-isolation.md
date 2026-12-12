# Manager tenant isolation

A manager request without `hotel_id` is rejected. The backend verifies that the authenticated user has a direct membership for that hotel and a Hotel Manager role assignment. Cross-hotel and cross-organization data is not selected by the manager controller.
