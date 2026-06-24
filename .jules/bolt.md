## 2026-06-24 - IMAP Connection Reuse and Overview Fetch Elimination
**Learning:** Reusing an IMAP connection with `imap_reopen()` significantly reduces connection overhead, especially in high-latency environments. Additionally, for sequential message processing, `imap_fetch_overview()` is redundant as message numbers can be iterated directly.
**Action:** Always check if a persistent connection can be reused for sequential tasks involving different mailboxes/folders.
