## 2025-01-24 - [IMAP Optimization]
**Learning:** IMAP connection reuse with `imap_reopen()` and bypassing metadata fetching like `imap_fetch_overview()` for sequential message processing can significantly reduce overhead and round-trips. In PHP 8+, `imap_reopen()` is sensitive to the state of the resource handle; if `$imap` is false, it throws a TypeError, requiring a pre-check.
**Action:** Always prefer `imap_reopen()` for multi-mailbox operations and check for handle validity before use.
