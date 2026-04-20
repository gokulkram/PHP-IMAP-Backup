## 2026-04-20 - Reusing IMAP connections with imap_reopen()
**Learning:** Reusing the initial IMAP connection handle and switching folders with `imap_reopen()` is significantly faster than opening and closing a new connection for every folder, as it avoids redundant authentication overhead.
**Action:** Always prefer `imap_reopen()` over repeated `imap_open()` calls when iterating through multiple mailboxes on the same server.
