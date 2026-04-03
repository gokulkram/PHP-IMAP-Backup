## 2025-05-15 - [Efficient IMAP Folder Iteration]
**Learning:** Reusing an existing IMAP connection with `imap_reopen()` is significantly faster than opening a new connection for each folder, as it avoids repeated SSL handshakes and authentication.
**Action:** Always prefer `imap_reopen()` for iterating through multiple mailboxes in a single session.

## 2025-05-15 - [Streaming to Files]
**Learning:** Writing message parts directly to a file handle instead of concatenating them into a large string significantly reduces peak memory usage.
**Action:** Use multiple `fwrite()` calls for large chunks of data rather than string concatenation.
