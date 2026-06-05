## 2026-06-05 - IMAP Connection Reuse and Overview Optimization
**Learning:** Reusing an IMAP connection via `imap_reopen` instead of closing and opening a new one for each folder significantly reduces overhead from handshakes and authentication. Additionally, bypassing `imap_fetch_overview` when only message numbers are needed saves unnecessary metadata fetching and network roundtrips.
**Action:** Always check if a connection can be reused or if metadata fetching can be avoided when processing sequential items in a list.
