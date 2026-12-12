# Root causes

The zero active/pending counts were caused by demo records retaining schema defaults (`draft`, `pending`, `closed`). Public discovery also did not consistently enforce approval/open/active organization state. These paths now use controlled local activation and state-aware queries.
