## 2025-01-24 - Optimized IMAP Backup Performance
**Learning:** Reusing IMAP connections with `imap_reopen()` and avoiding redundant `imap_fetch_overview()` calls significantly reduces execution time by minimizing network round-trips and memory allocation.
**Action:** Always prefer `imap_reopen()` over `imap_close()`/`imap_open()` when processing multiple mailboxes on the same server. Use simple loops for message iteration when only sequence numbers are needed.
