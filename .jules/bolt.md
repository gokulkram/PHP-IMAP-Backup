## 2026-05-30 - IMAP Connection Reuse and Stream Management
**Learning:** Using `imap_reopen()` significantly reduces latency by avoiding re-authentication, but it's important to know that if `imap_reopen()` fails, PHP closes the IMAP stream entirely.
**Action:** Always implement a fallback to `imap_open()` if `imap_reopen()` fails to ensure the script can continue processing subsequent items in a loop.
