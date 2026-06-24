## 2025-05-15 - IMAP Optimization: Connection Reuse and Overview Removal
**Learning:** Reusing an IMAP connection via `imap_reopen()` significantly reduces execution time by avoiding repeated authentication handshakes. Additionally, `imap_fetch_overview()` is often redundant if only sequence numbers are needed, as they are guaranteed to be 1:N.
**Action:** Always check if a persistent connection can be used across folder/mailbox operations in IMAP or similar protocols. Remove redundant metadata fetches if sequential processing is sufficient.
