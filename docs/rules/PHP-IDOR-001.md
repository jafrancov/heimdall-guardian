# PHP-IDOR-001: Record fetched by a request id without an ownership check (PHP)

[Back to the rules catalog](index.md)

## What it detects

An id taken from the request is used to fetch a record, and the function never refers to the logged-in user or to an owner. If the record belongs to someone else, changing the id may expose it (insecure direct object reference). This is a review point: the check may live in the caller, in a global scope or in the query.

## How to fix it

Check that the record belongs to the current user before returning or changing it: add the owner to the query (WHERE id = ? AND user_id = ?) or load it through the user's own relation, and answer 404 or 403 otherwise.

## Why it matters

This rule maps to [CWE-639](https://cwe.mitre.org/data/definitions/639.html) and to the OWASP Top 10:2025 category A01:2025 Broken Access Control.

## How to verify it

Test with two different accounts in a test environment: account A asks for the identifier of one of B's records and should get 403 or 404.

## Facts

| | |
|---|---|
| Severity | LOW |
| Confidence | LOW |
| Category | ACCESS CONTROL |
| Stack | PHP and Laravel |
| Languages | `php` |
| CWE | [CWE-639](https://cwe.mitre.org/data/definitions/639.html) |
| OWASP | A01:2025 Broken Access Control |
