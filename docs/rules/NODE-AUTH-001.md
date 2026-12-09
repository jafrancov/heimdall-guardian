# NODE-AUTH-001: Session not regenerated at login (Express)

[Back to the rules catalog](index.md)

## What it detects

The session is not regenerated after checking the password: a session identifier set before login stays valid afterwards (session fixation).

## How to fix it

Call req.session.regenerate() right after the credentials are validated and store the user data in the new session (or use req.login() from Passport 0.6 or later, which regenerates it).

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
| Stack | Node.js and TypeScript |
| Languages | `javascript`, `typescript` |
| CWE | [CWE-384](https://cwe.mitre.org/data/definitions/384.html) |
| OWASP | A07:2025 Authentication Failures |
