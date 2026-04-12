## 2025-05-15 - Reuse IMAP connections with imap_reopen
**Learning:** Establishing a new IMAP connection for every folder is extremely expensive due to multiple round-trips for TCP, TLS, and authentication. Reusing an existing connection with `imap_reopen` is significantly faster.
**Action:** Always prefer `imap_reopen()` over `imap_open()` when iterating through multiple mailboxes on the same server.
