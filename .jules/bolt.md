# Bolt's Journal - Performance Learnings

## 2025-05-15 - IMAP Backup Optimization
**Learning:** Reusing the initial IMAP connection via `imap_reopen()` significantly reduces connection overhead compared to repeatedly calling `imap_open()` and `imap_close()` for each folder. Additionally, replacing `imap_fetch_overview()` with a simple `for` loop and streaming message parts (header and body) directly to the file via `fwrite()` reduces peak memory usage and avoids unnecessary metadata fetches.
**Action:** Always prefer `imap_reopen()` for folder iteration and stream large data chunks directly to the output handle instead of concatenating in memory.
