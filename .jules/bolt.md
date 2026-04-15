## 2026-04-15 - Optimizing IMAP connections and data streaming
**Learning:** Re-authenticating for every folder with `imap_open` is a major bottleneck. Reusing the connection with `imap_reopen` is significantly faster. Also, streaming data to disk using multiple `fwrite` calls instead of concatenating strings reduces peak memory usage for large emails.
**Action:** Always check if a connection can be reused (e.g., `imap_reopen`) and prefer streaming to memory-heavy string operations when writing large data sets.
