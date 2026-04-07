## 2025-04-07 - Optimized IMAP backup memory and connection reuse
**Learning:** Reusing IMAP connections with `imap_reopen()` and streaming large data chunks directly to disk using multiple `fwrite()` calls significantly reduces peak memory usage and slightly improves performance compared to opening new connections and concatenating large strings.
**Action:** Always favor streaming over string concatenation for large data processing in PHP to maintain a low memory footprint.
