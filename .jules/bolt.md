## 2024-05-20 - IMAP Connection Reuse and Streaming
**Learning:** Reusing IMAP connections with `imap_reopen()` significantly reduces overhead compared to repeated `imap_open()`/`imap_close()` cycles. Additionally, streaming message parts directly to disk using `fwrite()` instead of concatenating large strings reduces memory peak usage and improves I/O performance.
**Action:** Always prefer `imap_reopen()` when iterating over multiple mailboxes on the same server, and use streaming for large data transfers.
