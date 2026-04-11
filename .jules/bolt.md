## 2026-04-11 - Connection reuse and output safety
**Learning:** Reusing IMAP connections with `imap_reopen()` significantly reduces connection overhead. However, when refactoring logic that affects structured output (like XML), ensure that failure modes (e.g., failed folder access) don't result in malformed output. Also, avoid redefining global functions in mocks to prevent fatal errors in environments where the extension is already loaded.
**Action:** Always verify output integrity during error conditions and check `function_exists()` before mocking global functions.
