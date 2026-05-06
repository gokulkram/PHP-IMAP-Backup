## 2026-05-06 - Connection Reuse and Streaming
**Learning:** Reusing IMAP connections with `imap_reopen()` and streaming data directly to disk significantly reduces execution time and memory overhead compared to repeated `imap_open()`/`imap_close()` calls and large string concatenations.
**Action:** Always prefer `imap_reopen()` for switching folders and stream large payloads to files instead of loading them into memory.
