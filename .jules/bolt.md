## 2026-04-22 - Reuse IMAP connection and stream message writes
**Learning:** Reusing the initial IMAP connection handle with `imap_reopen()` significantly reduces execution time by avoiding repeated authentication overhead for every folder. Additionally, streaming message parts directly to the output file using `fwrite()` minimizes peak memory usage compared to string concatenation.
**Action:** Always prefer `imap_reopen()` for folder iteration and use direct file streaming for large data transfers in PHP.
