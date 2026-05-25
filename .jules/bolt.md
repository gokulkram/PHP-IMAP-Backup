## 2025-05-15 - IMAP Optimization via Connection Reuse and Reduced Metadata Fetching
**Learning:** Reusing an IMAP connection with `imap_reopen()` avoids the high cost of repeated handshakes and authentication. Additionally, replacing `imap_fetch_overview()` with a simple loop when only message numbers are needed eliminates an unnecessary IMAP command and reduces memory overhead.
**Action:** Always check if a connection can be reused (reopened) in a loop, and avoid fetching metadata if only sequence numbers are required.
