# PHP-INF-001: Internal error details sent to the client (PHP)

[Back to the rules catalog](index.md)

## What it detects

Internal error details (database error text, exception message or trace, phpinfo output) are written to the response: they reveal queries, paths and versions to whoever triggers the error.

## How to fix it

Write the detail to the server log (error_log($e-&gt;getMessage())) and answer the client with a generic message and, if useful, an error identifier. Remove phpinfo() from deployed code.

## Why it matters

This rule maps to [CWE-209](https://cwe.mitre.org/data/definitions/209.html) and to the OWASP Top 10:2025 category A02:2025 Security Misconfiguration.

## How to verify it

Cause an error in a test environment and check whether the response shows paths, queries or traces. Production should only show a generic message.

## Facts

| | |
|---|---|
| Severity | MEDIUM |
| Confidence | MEDIUM |
| Category | SAST |
| Stack | PHP and Laravel |
| Languages | `php` |
| CWE | [CWE-209](https://cwe.mitre.org/data/definitions/209.html) |
| OWASP | A02:2025 Security Misconfiguration |
