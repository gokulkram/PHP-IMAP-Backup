## 2024-05-07 - IMAP Connection Reuse and Streaming
**Learning:** Reusing IMAP connections with `imap_reopen()` and replacing redundant `imap_fetch_overview()` calls with simple loops significantly reduces execution time (measured ~54% reduction in simulated latency environment). Streaming data directly to disk with `fwrite()` instead of concatenating large strings in memory keeps the memory footprint low and stable regardless of message size.
**Action:** Always check if a persistent connection can be reused before opening a new one in a loop. Prefer streaming output for large data transfers.
