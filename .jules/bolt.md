## 2026-04-09 - [Memory Optimization via Streaming]
**Learning:** Concatenating large strings (like email headers and bodies) before writing to a file can lead to peak memory usage that is multiple times the size of the data itself. Sequential `fwrite` calls significantly reduce peak memory.
**Action:** Prefer multiple `fwrite` calls over string concatenation when writing large amounts of data to a file.
