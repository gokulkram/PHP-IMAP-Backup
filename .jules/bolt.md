## 2026-06-18 - IMAP Connection Reuse and Loop Optimization
**Learning:** Reusing an IMAP connection via `imap_reopen()` and skipping `imap_fetch_overview()` for direct sequence looping significantly reduces network round-trips and connection overhead. In a mock environment with simulated latency, this led to a ~33% performance improvement.
**Action:** When working with IMAP, prioritize connection persistence across mailboxes and avoid fetching message overviews if only the sequence numbers are needed for streaming content.
