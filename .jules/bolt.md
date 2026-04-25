## 2026-04-25 - Reusing IMAP connections with imap_reopen

**Learning:** Reusing the initial IMAP connection handle with `imap_reopen()` instead of calling `imap_open()` for every folder significantly reduces execution time by avoiding repeated authentication and TLS handshakes. In local benchmarks with simulated latency, this resulted in a ~60% reduction in execution time. Additionally, streaming large message parts directly to the output file with multiple `fwrite()` calls instead of concatenating them in memory reduces peak memory usage.

**Action:** Always check if a persistent connection can be reused before opening a new one in loops. When writing large data to files, use streaming writes instead of in-memory buffering.
