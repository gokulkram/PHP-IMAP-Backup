## 2025-05-14 - IMAP Connection Reuse and Streaming
**Learning:** Reopening an IMAP connection with `imap_reopen()` is significantly faster than opening a new one for each folder, as it avoids repeated TCP/TLS and authentication overhead. Furthermore, streaming message parts directly to file with `fwrite()` prevents memory spikes when handling large emails.
**Action:** Always prefer `imap_reopen()` for multi-folder operations and use direct streaming for I/O intensive tasks to maintain a low memory footprint.
