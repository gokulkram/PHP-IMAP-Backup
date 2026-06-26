## 2025-05-14 - IMAP Connection Reuse and Overhead Reduction
**Learning:** Reusing IMAP connections with `imap_reopen()` instead of opening new ones with `imap_open()` for each folder significantly reduces connection overhead. Additionally, avoiding `imap_fetch_overview()` when only message numbers are needed saves memory and time by skipping unnecessary metadata retrieval.
**Action:** Always check if a persistent connection can be reused for sequential tasks involving different mailboxes/folders, and favor direct loops over metadata fetching functions if the indices are already known.
