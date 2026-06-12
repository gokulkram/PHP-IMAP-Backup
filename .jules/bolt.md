## 2026-06-11 - IMAP Connection Reuse and Sequence Looping
**Learning:** Significant performance gains can be achieved in IMAP-based applications by reusing connections with `imap_reopen()` instead of full re-connection, and by bypassing `imap_fetch_overview()` when only message sequence numbers (1 to N) are needed for iteration.
**Action:** Always prefer `imap_reopen()` for folder switching and use direct sequence loops when message metadata is not required for the iteration logic.
