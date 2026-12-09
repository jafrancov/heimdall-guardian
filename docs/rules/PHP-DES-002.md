# PHP-DES-002: Deserialization through a function parameter (PHP)

[Back to the rules catalog](index.md)

## What it detects

A parameter of this function or method reaches unserialize() without restricting the classes. Whoever calls it with data a client can change (a cookie, a form field, an API body) can instantiate arbitrary objects and may reach remote code execution.

## How to fix it

Exchange data with json_decode(). If unserialize() is essential, pass ['allowed_classes' =&gt; false] as the second argument and sign the content (for example with hash_hmac) before reading it.

## Why it matters

This rule maps to [CWE-502](https://cwe.mitre.org/data/definitions/502.html) and to the OWASP Top 10:2025 category A08:2025 Software or Data Integrity Failures.

## How to verify it

Identify where the deserialized data comes from. If it is not fully trusted, use a simple data format (JSON) with schema validation.

## Facts

| | |
|---|---|
| Severity | HIGH |
| Confidence | MEDIUM |
| Category | SAST |
| Stack | PHP and Laravel |
| Languages | `php` |
| CWE | [CWE-502](https://cwe.mitre.org/data/definitions/502.html) |
| OWASP | A08:2025 Software or Data Integrity Failures |
