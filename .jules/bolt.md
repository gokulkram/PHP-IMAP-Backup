## 2026-05-16 - IMAP Connection Reuse and Streaming
**Learning:** Reusing IMAP connections with `imap_reopen()` and streaming message data directly to disk significantly reduces execution time and memory overhead. Eliminating `imap_fetch_overview()` when only message numbers are needed saves unnecessary server round-trips.
**Action:** Always prefer `imap_reopen()` over `imap_open()` in loops when switching mailboxes on the same server, and stream large data directly to file handles rather than concatenating strings.
