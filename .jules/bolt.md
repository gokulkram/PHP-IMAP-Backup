## 2025-05-15 - Connection Reuse and Streaming
**Learning:** Opening a new IMAP connection for every folder is a major bottleneck due to repeated SSL/auth overhead. Additionally, concatenating large message parts in memory before writing to disk increases peak memory usage.
**Action:** Use `imap_reopen()` to switch mailbox contexts on an existing connection, and stream data directly to the file handle using sequential `fwrite()` calls.
