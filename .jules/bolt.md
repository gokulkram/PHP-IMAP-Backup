## 2026-06-01 - IMAP Connection Reuse and Redundant Overview Removal
**Learning:** Reusing the initial IMAP connection via `imap_reopen()` is significantly faster than opening a new connection for each folder as it avoids repeated authentication overhead. Furthermore, if only message numbers are needed, `imap_fetch_overview()` is a redundant network call that can be replaced by a simple loop.
**Action:** Always prefer `imap_reopen()` for multi-folder IMAP operations and audit for unnecessary metadata fetching like `imap_fetch_overview()` when only sequence numbers are required.
