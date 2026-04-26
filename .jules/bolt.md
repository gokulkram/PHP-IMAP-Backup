## 2026-04-26 - Reusing IMAP connections with imap_reopen
**Learning:** Establishing a new IMAP connection for every mailbox folder in a loop is a significant performance bottleneck due to redundant authentication and handshake overhead. `imap_reopen()` allows switching mailbox context within an existing connection.
**Action:** Use `imap_reopen()` when iterating through multiple folders on the same IMAP server.
