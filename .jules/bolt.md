## 2025-05-24 - IMAP Connection Reuse and Streaming
**Learning:** Reusing IMAP connections with `imap_reopen()` and streaming message content directly to the file system significantly reduces network overhead and memory usage during bulk backups. Replacing `imap_fetch_overview()` with a direct sequence loop also eliminates redundant API calls since IMAP message numbers are contiguous.
**Action:** Always prefer `imap_reopen()` for multi-mailbox operations and avoid intermediate string aggregations for large data transfers.
