# PHP-AUTH-003: Session id not renewed at login (session fixation)

[Back to the rules catalog](index.md)

## What it detects

The login checks a password and then stores the user in the session without calling session_regenerate_id(). The session id stays the same before and after login, so an attacker who planted a known id (session fixation) shares the victim's authenticated session.

## How to fix it

Call session_regenerate_id(true) right after the credentials are verified and before (or just after) storing the user in $_SESSION.

## Why it matters

This rule maps to [CWE-384](https://cwe.mitre.org/data/definitions/384.html) and to the OWASP Top 10:2025 category A07:2025 Authentication Failures.

## How to verify it

Read the login code: after the password check succeeds, the session id must be renewed (`session_regenerate_id(true)`, `req.session.regenerate`) before the user is stored in the session.

## Facts

| | |
|---|---|
| Severity | MEDIUM |
| Confidence | MEDIUM |
| Category | ACCESS CONTROL |
| Stack | PHP and Laravel |
| Languages | `php` |
| CWE | [CWE-384](https://cwe.mitre.org/data/definitions/384.html) |
| OWASP | A07:2025 Authentication Failures |
