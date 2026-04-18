## 2025-05-14 - Optimized IMAP connection reuse and memory usage

**Learning:** Reusing an IMAP connection handle with `imap_reopen()` significantly reduces connection overhead compared to repeatedly opening and closing connections for each folder. Additionally, streaming message parts directly to a file handle using multiple `fwrite()` calls avoids the memory overhead of concatenating large strings (header + body) in memory.

**Action:** Prefer `imap_reopen()` for folder traversal in IMAP applications. Use streaming writes instead of string concatenation for large data blocks to minimize peak memory usage.
