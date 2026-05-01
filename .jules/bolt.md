## 2025-05-15 - IMAP Connection Reuse and Streaming
**Learning:** Reusing IMAP connections with `imap_reopen()` and streaming large message parts directly to disk can reduce execution time by over 50% and significantly lower peak memory usage compared to full reconnections and string concatenation.
**Action:** Always check if a connection resource can be reused (e.g., `imap_reopen`, `mysql_ping`) and prioritize streaming output for large data transfers.
