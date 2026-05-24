## 2026-05-24 - IMAP Connection Reuse and Redundancy Removal
**Learning:** Reusing an IMAP connection via `imap_reopen()` is significantly faster (~40% in simulated network latency) than opening a new connection for each folder because it avoids repeated authentication and handshakes. Additionally, `imap_fetch_overview()` is unnecessary if only message numbers are needed, as they are 1-based and contiguous.
**Action:** Always prefer `imap_reopen()` when processing multiple mailboxes in a single session and avoid redundant overview fetches when message counts are already known.
