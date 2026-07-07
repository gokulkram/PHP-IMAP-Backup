## 2025-05-15 - Initial Profiling
**Learning:** The current `backup.php` opens and closes a new IMAP connection for every folder, which is extremely inefficient due to the overhead of establishing a new SSL/TLS connection and authenticating every time.
**Action:** Use `imap_reopen()` to switch mailboxes on the same connection, significantly reducing connection overhead.
