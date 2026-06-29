## 2026-06-29 - IMAP Connection Reuse and Redundancy
**Learning:** Closing and reopening IMAP connections for each folder adds significant overhead (handshakes, auth). Additionally, `imap_fetch_overview()` is often redundant if only sequence numbers are needed for fetching headers/bodies, saving an extra round-trip per folder.
**Action:** Use `imap_reopen()` to switch mailboxes on a persistent connection. Iterate using direct message numbers for simple fetch tasks to avoid `imap_fetch_overview()` overhead.
