## 2025-01-24 - [IMAP connection reuse and message retrieval]
**Learning:** Reusing IMAP connections with `imap_reopen()` and replacing redundant `imap_fetch_overview()` calls with a direct message sequence loop significantly reduces execution time.
**Action:** Use connection reuse and direct indexing for sequential message processing in IMAP applications to minimize round-trip overhead.
