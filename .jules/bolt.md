## 2024-05-17 - Connection Reuse and Data Streaming in PHP-IMAP
**Learning:** Implementing IMAP connection reuse via `imap_reopen()` and streaming message headers/bodies directly to the output file handle significantly reduces execution time and memory overhead. In high-latency mock environments, this combination reduced execution time by over 50%.
**Action:** Use `imap_reopen()` instead of `imap_open()` in loops, and stream large data results directly to disk instead of using intermediate variables.
