## 2025-05-19 - IMAP Connection Reuse and Streaming
**Learning:** Reusing IMAP connections with `imap_reopen()` instead of full `imap_open()`/`imap_close()` cycles significantly reduces latency during multi-folder backups. Additionally, streaming message data directly to disk using `fwrite()` avoids high memory peaks associated with string concatenation of large email bodies.
**Action:** Always prefer `imap_reopen()` for mailbox context switching and use direct streaming for large data transfers to maintain low memory footprint.
