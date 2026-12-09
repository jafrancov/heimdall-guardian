# PHP-PATH-001: Request data in a file path (PHP)

[Back to the rules catalog](index.md)

## What it detects

Request data (query string, form, cookies, uploaded file names, headers or body) is used as a file path in a read, write, delete, copy or folder operation. The visitor can walk out of the intended folder with ../ or pick another file.

## How to fix it

Do not build paths from request data. Map an id or a name from a fixed list to the file, or keep only the file name with basename() and join it to a fixed folder. If the folder must vary, check with realpath() that the result stays inside the allowed root.

## Why it matters

This rule maps to [CWE-22](https://cwe.mitre.org/data/definitions/22.html) and to the OWASP Top 10:2025 category A01:2025 Broken Access Control.

## How to verify it

Follow the parameter to the function that opens the file and confirm that the path is normalized and limited to a base directory. Try `../` in a test environment.

## Facts

| | |
|---|---|
| Severity | HIGH |
| Confidence | MEDIUM |
| Category | SAST |
| Stack | PHP and Laravel |
| Languages | `php` |
| CWE | [CWE-22](https://cwe.mitre.org/data/definitions/22.html) |
| OWASP | A01:2025 Broken Access Control |
