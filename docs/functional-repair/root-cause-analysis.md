# Root cause analysis

The dashboard counts were not a database connection problem. The explicit demo seed inserted organizations with the default `draft` status and hotels with the default `pending` approval/`closed` booking status, while the public API did not consistently enforce those states. This produced organizations=3, active organizations=0, hotels=6, pending approvals=6.

The local demo seeder now performs a controlled activation/approval for only its clearly-named synthetic records. Public hotel and search queries require an active organization, approved/open/active hotel, and published/active room type.
