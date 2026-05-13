## 2026-05-13 - IMAP Backup Optimization
**Learning:** Significant performance bottlenecks in IMAP operations are often caused by repeated connection establishment and redundant metadata fetching (imap_fetch_overview). Connection reuse via imap_reopen and direct streaming of data to disk can reduce execution time by over 50%.
**Action:** Always check if a connection can be reused (e.g., imap_reopen) and avoid fetching message overviews if only sequence numbers are needed for full body retrieval.
