# NODE-SQL-002: Escaped value concatenated into SQL instead of bound parameters (Node.js)

[Back to the rules catalog](index.md)

## What it detects

A value escaped with escape() is concatenated into the SQL text. Escaping only works if the value ends up inside quotes and the connection charset matches; a number or an unquoted fragment stays injectable. Bound parameters do not depend on the context.

## How to fix it

Use bound parameters: connection.query('... WHERE id = ?', [id]) or db.query('... WHERE id = $1', [id]). Escaping depends on the quotes and the context; parameters do not. Keep escapeId only for column or table names.

## Why it matters

This rule maps to [CWE-89](https://cwe.mitre.org/data/definitions/89.html) and to the OWASP Top 10:2025 category A05:2025 Injection.

## How to verify it

Check whether the query is built by joining text with user data. It should use bound parameters; confirm that no data reaches the query as text.

## Facts

| | |
|---|---|
| Severity | LOW |
| Confidence | MEDIUM |
| Category | SAST |
| Stack | Node.js and TypeScript |
| Languages | `javascript`, `typescript` |
| CWE | [CWE-89](https://cwe.mitre.org/data/definitions/89.html) |
| OWASP | A05:2025 Injection |
