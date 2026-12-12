# Room content publishing

Room editorial content uses `room_content_versions` for draft/published history. Publishing must validate media, policies, services, and related-room references atomically, then invalidate room-details caches. Mutable catalog capacity and price fields remain separate from editorial snapshots.

