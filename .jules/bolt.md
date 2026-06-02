## 2026-06-02 - IMAP Connection Reuse and Overview Bypass
**Learning:** Reusing an IMAP connection via `imap_reopen()` significantly reduces overhead by avoiding repeated handshakes. Additionally, `imap_fetch_overview()` is often redundant if only message sequence numbers are needed, as they are predictable (1 to N).
**Action:** Always prefer `imap_reopen()` with a fallback to `imap_open()` for multi-mailbox operations, and avoid `imap_fetch_overview()` if message metadata is not immediately required.
