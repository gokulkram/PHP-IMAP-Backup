## 2026-06-15 - IMAP connection reuse
**Learning:** Reusing an IMAP connection with `imap_reopen()` instead of full `imap_open()` for each mailbox significantly reduces connection overhead, especially in high-latency environments.
**Action:** Always prefer `imap_reopen()` when iterating through multiple mailboxes on the same server.
