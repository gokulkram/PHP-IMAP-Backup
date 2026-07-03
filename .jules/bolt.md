## 2025-05-14 - IMAP Connection Reuse and Streaming
**Learning:** Reusing IMAP connections with `imap_reopen()` and streaming message content directly to disk instead of concatenating in memory significantly reduces execution time and memory pressure. In this codebase, avoiding redundant metadata fetches via `imap_fetch_overview()` when only sequence numbers are needed further eliminates unnecessary round-trips.
**Action:** Always prefer `imap_reopen()` for multi-mailbox operations and use direct streaming to files for large data transfers to maintain performance and scalability.
