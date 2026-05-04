## 2025-05-15 - Reusing IMAP connections and streaming message parts
**Learning:** Reusing an IMAP connection with `imap_reopen()` instead of opening new ones with `imap_open()` for each folder significantly reduces connection overhead. Additionally, streaming message headers and bodies directly to the output file with `fwrite()` avoids large string concatenations and reduces peak memory usage.
**Action:** Always check if connections can be reused and data can be streamed when dealing with I/O intensive tasks like backups.
