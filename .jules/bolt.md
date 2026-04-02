## 2026-04-02 - Reuse IMAP connections for mailbox switching
**Learning:** Establishing a new IMAP connection for every mailbox folder is highly inefficient due to redundant TCP, SSL/TLS, and authentication overhead. Reusing a single connection with `imap_reopen` provides significant performance gains but requires careful error handling to prevent data corruption.
**Action:** Always prefer `imap_reopen` when switching folders on the same IMAP server. Ensure you check the return value of `imap_reopen` before proceeding to avoid operations on the previous mailbox's state.
