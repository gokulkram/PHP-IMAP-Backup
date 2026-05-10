## 2026-05-10 - IMAP Connection Reuse and Streaming
**Learning:** Reusing an IMAP connection with `imap_reopen()` instead of repeatedly calling `imap_open()` significantly reduces overhead. Additionally, streaming message parts directly to a file handle using `fwrite()` and avoiding `imap_fetch_overview()` when only message sequence numbers are needed can greatly reduce peak memory consumption.
**Action:** Always prefer `imap_reopen()` for switching mailboxes and stream large data chunks directly to disk instead of buffering in memory.
