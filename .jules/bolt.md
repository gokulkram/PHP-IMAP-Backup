## 2025-05-14 - IMAP Backup Optimizations
**Learning:** Significant performance gains in IMAP operations can be achieved by:
1. Reusing the connection handle with `imap_reopen()` instead of `imap_open()`/`imap_close()` for each folder.
2. Avoiding `imap_fetch_overview()` when only message numbers are required, using a simple loop based on `$MC->Nmsgs`.
3. Streaming message parts (header, body) directly to the output file with `fwrite()` to minimize memory spikes from large string concatenations.
**Action:** Apply these patterns whenever dealing with batch IMAP operations or large data transfers in PHP.
