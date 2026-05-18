## 2026-05-18 - Optimized IMAP Backup with Connection Reuse and Streaming
**Learning:** Reusing IMAP connections with `imap_reopen()` and streaming message data directly to disk significantly reduces execution time and memory overhead compared to repeated `imap_open()` calls and in-memory string concatenation.
**Action:** Always prefer `imap_reopen()` for switching mailboxes and use direct streaming to files for large data transfers in PHP.
