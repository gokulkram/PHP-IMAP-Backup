## 2025-01-24 - IMAP Connection Reuse and Streaming
**Learning:** Establishing a full IMAP connection and authenticating for every folder is a major bottleneck. Reusing the connection with `imap_reopen()` and streaming message content directly to the file significantly reduces both execution time and peak memory usage.
**Action:** Always check if a connection can be reused before opening a new one in batch processes. Use streaming for large data transfers to minimize memory footprint.
