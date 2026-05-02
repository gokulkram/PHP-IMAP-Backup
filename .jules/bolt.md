## 2026-05-02 - Reusing IMAP connections and removing redundant overview fetch

**Learning:** Repeatedly calling `imap_open()` and `imap_close()` for every folder adds significant overhead due to repeated TLS handshakes and authentication, especially over high-latency networks. Additionally, `imap_fetch_overview()` is redundant when only message numbers are needed for iterating and fetching full content.

**Action:** Use `imap_reopen()` to switch mailbox context on an existing connection and use a simple `for` loop from 1 to `$MC->Nmsgs` instead of `imap_fetch_overview()`.
