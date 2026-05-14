## 2026-05-14 - Connection Reuse and Streaming in IMAP Backup
**Learning:** Reusing IMAP connections with `imap_reopen()` and replacing redundant `imap_fetch_overview()` calls with a simple `for` loop significantly reduces network overhead. Streaming data directly to disk using multiple `fwrite()` calls improves memory efficiency.
**Action:** Always check for `imap_reopen()` success before proceeding and prefer streaming over large string concatenation.
