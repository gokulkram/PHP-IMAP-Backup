## 2025-05-15 - IMAP Connection Reuse and Streaming
**Learning:** Reusing IMAP connections with `imap_reopen()` significantly reduces overhead compared to `imap_open()` per folder. Additionally, streaming large message contents directly to file via multiple `fwrite()` calls avoids high peak memory usage from string concatenation.
**Action:** Always prefer `imap_reopen()` for multi-folder operations and stream large data directly to output handles.
