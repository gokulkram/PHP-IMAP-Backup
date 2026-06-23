## 2025-05-14 - IMAP Connection Reuse and Loop Optimization
**Learning:** Significant performance gains in IMAP scripts can be achieved by reusing connections with `imap_reopen()` instead of `imap_open()` for each folder. Additionally, bypassing `imap_fetch_overview()` when only message numbers are needed reduces redundant metadata fetching.
**Action:** Always check if a persistent connection can be reused across different mailbox contexts in IMAP-related tasks.
