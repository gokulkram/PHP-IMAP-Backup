
## 2026-05-24 - IMAP Connection Reuse and Data Streaming
**Learning:** Reusing an IMAP connection via `imap_reopen()` significantly reduces overhead compared to full `imap_open()` calls for each folder, especially when simulating network latency. Additionally, streaming data directly to disk with `fwrite()` instead of string concatenation reduces peak memory usage.
**Action:** Always prefer `imap_reopen()` for switching mailboxes in a loop and use streaming for large data transfers in PHP.
