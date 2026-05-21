## 2025-01-24 - Efficient IMAP Backup Pattern
**Learning:** Reusing a single IMAP connection with `imap_reopen()` avoids the high overhead of repeated handshakes when backing up multiple folders. Additionally, streaming message headers and bodies directly to the file handle with `fwrite()` avoids large memory allocations compared to string concatenation.
**Action:** Always prefer `imap_reopen()` over `imap_open()` in loops when working with multiple mailboxes on the same server, and use streaming I/O for large data transfers.
