# Hotel search verification

Implemented the customer search form with destination, dates and adults. It rejects missing dates in the UI and sends the criteria to `POST /api/v1/availability/search`. The endpoint is an alias of the existing canonical search implementation and only selects published, active, non-deleted hotels/room types.

Live test on 2026-12-12: HTTP 200 with an empty result set for sanitized future dates, proving the endpoint responds without fabricating inventory.
