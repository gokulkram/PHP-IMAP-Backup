## 2025-05-14 - IMAP Connection Reuse and Overhead Reduction
**Learning:** Establishing new IMAP connections with `imap_open()` for each folder is a major bottleneck due to TCP/SSL handshake and authentication overhead. Additionally, `imap_fetch_overview()` is redundant if you only need sequential message numbers (1 to N).
**Action:** Use `imap_reopen()` with a fallback to `imap_open()` to reuse connections across folders. Replace `imap_fetch_overview()` with a simple `for` loop to eliminate an unnecessary network round-trip.
