# NODE-INF-001: Internal error details sent to the client (Node.js)

[Back to the rules catalog](index.md)

## What it detects

The error caught here (its message, stack or the whole object) is sent to the client. It can reveal paths, queries, library versions or the structure of the system.

## How to fix it

Log the error on the server (logger or console.error) and answer a generic message with the proper HTTP status, for example res.status(500).json({ error: 'internal' }). With Express, delegate with next(err) to a central handler that does not return the stack.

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
| Stack | Node.js and TypeScript |
| Languages | `javascript`, `typescript` |
| CWE | [CWE-209](https://cwe.mitre.org/data/definitions/209.html) |
| OWASP | A02:2025 Security Misconfiguration |
