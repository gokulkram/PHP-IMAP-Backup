## 2026-05-05 - IMAP Connection Reuse and Streaming
**Learning:** Reusing an IMAP connection with `imap_reopen()` instead of repeatedly calling `imap_open()` significantly reduces execution time by avoiding redundant handshakes. Streaming large message bodies directly to the filesystem instead of concatenating them in memory reduces peak memory usage.
**Action:** Always check if a connection can be reused in long-running IMAP tasks and prefer streaming data to disk for large payloads.
