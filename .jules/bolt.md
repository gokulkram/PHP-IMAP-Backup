## 2024-05-26 - XML Integrity with Loop Optimizations
**Learning:** When optimizing loops that generate structured output (like XML), using `continue` or early returns can bypass mandatory closing tags, resulting in corrupted output. Additionally, performing connection switches (like `imap_reopen`) after writing an opening tag is risky if the switch fails.
**Action:** Always ensure control flow logic accounts for mandatory closing tags. Move connection or state changes BEFORE writing any structural tags for that iteration to maintain data integrity on failure.
