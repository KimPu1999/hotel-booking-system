# Content publishing

Home content uses immutable-ish numbered versions with draft/published status and publisher metadata. Publishing must validate referenced resources and invalidate locale/scope-specific cache keys after commit. Draft previews must never share public cache keys.

