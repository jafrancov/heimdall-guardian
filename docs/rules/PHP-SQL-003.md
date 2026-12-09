# PHP-SQL-003: Escaped value concatenated into SQL instead of bound (PHP)

[Back to the rules catalog](index.md)

## What it detects

The result of an escaping function (mysqli_real_escape_string, addslashes, quote and similar) is pasted into the text of a SQL query. Escaping is a weaker practice than binding parameters: it depends on quoting and on the connection charset.

## How to fix it

Bind the values instead of pasting them: $stmt = $db-&gt;prepare('SELECT * FROM t WHERE name = ? AND id = ?'); $stmt-&gt;bind_param('si', $name, $id); $stmt-&gt;execute(). Escaping breaks in numeric contexts without quotes, depends on the connection charset, and escaping twice stores extra backslashes.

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
| Stack | PHP and Laravel |
| Languages | `php` |
| CWE | [CWE-89](https://cwe.mitre.org/data/definitions/89.html) |
| OWASP | A05:2025 Injection |
