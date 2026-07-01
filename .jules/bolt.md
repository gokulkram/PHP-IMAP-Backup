## 2026-07-01 - IMAP Connection Reuse and Overhead Reduction
**Learning:** Opening and closing IMAP connections for each folder is a significant performance bottleneck due to the overhead of TLS negotiation and authentication. Additionally, calling `imap_fetch_overview` just to get message numbers adds an unnecessary network round-trip when message numbers are predictable (1 to N).
**Action:** Use `imap_reopen()` to switch folders on an existing connection and iterate directly through message sequence numbers for bulk operations.
