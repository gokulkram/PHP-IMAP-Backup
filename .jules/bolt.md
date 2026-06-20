## 2026-06-20 - [IMAP Optimization: Connection Reuse and Direct Looping]
**Learning:** Reusing IMAP connections with `imap_reopen()` significantly reduces overhead compared to full `imap_open()` / `imap_close()` cycles for each mailbox. Additionally, since IMAP message numbers are sequential, `imap_fetch_overview()` is redundant for simple backups and skipping it avoids an extra server round-trip.
**Action:** Use `imap_reopen()` for mailbox switching and direct integer loops for message iteration when full overview data isn't required.
