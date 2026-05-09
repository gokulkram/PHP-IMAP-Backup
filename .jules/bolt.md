## 2026-05-09 - IMAP Connection Reuse and Streaming
**Learning:** Reusing IMAP connections with `imap_reopen()` significantly reduces overhead from SSL handshakes, and streaming large data directly to disk via sequential `fwrite()` calls prevents memory spikes.
**Action:** Always prefer `imap_reopen()` for multi-mailbox operations and avoid in-memory concatenation of large blobs like email bodies.
