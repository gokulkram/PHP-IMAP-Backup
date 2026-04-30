## 2025-05-15 - IMAP Connection Reuse
**Learning:** Reusing an existing IMAP connection with `imap_reopen()` avoids the high overhead of establishing new TCP/TLS connections and re-authenticating for each folder. In a simulated high-latency environment, this, combined with eliminating redundant metadata fetches (`imap_fetch_overview`), reduced execution time by over 50%.
**Action:** Always check if a persistent connection can be reused via `reopen` or similar mechanisms when iterating over multiple partitions (folders, databases, etc.) in a remote service.
