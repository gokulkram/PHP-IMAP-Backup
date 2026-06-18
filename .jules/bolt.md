## 2024-03-21 - [IMAP Optimization]
**Learning:** Reusing IMAP connections with `imap_reopen()` and bypassing redundant `imap_fetch_overview()` calls significantly reduces overhead in mail backup tasks. `imap_reopen()` avoids repeated authentication and SSL handshakes, while direct sequence looping eliminates unnecessary metadata round-trips.
**Action:** Always prefer `imap_reopen()` for multi-mailbox processing and avoid overview fetches when message numbers are sufficient.
