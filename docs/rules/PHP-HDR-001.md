# PHP-HDR-001: Request data in a response header (PHP)

[Back to the rules catalog](index.md)

## What it detects

Request data (query string, form, cookies, headers or body) is written into a response header. Modern PHP rejects line breaks in headers, so this is not header splitting, but the visitor can still spoof a download file name, a content type or another header value.

## How to fix it

Do not copy request data into headers. For a download name, build it from a fixed list or strip it to a safe character set (letters, digits, dot, dash, underscore) and use rawurlencode() in the filename* form. Pick content types from a fixed list.

## Why it matters

This rule maps to [CWE-113](https://cwe.mitre.org/data/definitions/113.html) and to the OWASP Top 10:2025 category A05:2025 Injection.

## How to verify it

Find where the header value comes from. A download name or header taken from the request should be encoded (`rawurlencode`, `encodeURIComponent`, `Uri.EscapeDataString`) or replaced by a name the server decides.

## Facts

| | |
|---|---|
| Severity | LOW |
| Confidence | MEDIUM |
| Category | SAST |
| Stack | PHP and Laravel |
| Languages | `php` |
| CWE | [CWE-113](https://cwe.mitre.org/data/definitions/113.html) |
| OWASP | A05:2025 Injection |
