## 2026-06-09 - [Optimizing IMAP Folder Traversal and Message Fetching]
**Learning:** Reusing an IMAP connection with `imap_reopen()` is significantly faster than performing a full `imap_open()` handshake for each folder. Additionally, calling `imap_fetch_overview()` just to retrieve message numbers introduces unnecessary network and memory overhead; iterating directly by sequence numbers is more efficient for full-mailbox backups.

**Action:** Always prefer `imap_reopen()` for switching mailboxes on an active stream. Avoid fetching metadata overviews if the goal is a full sequential backup, and use explicit string casting for `imap_fetchheader` and `imap_body` to handle potential failures gracefully in PHP 8+.
