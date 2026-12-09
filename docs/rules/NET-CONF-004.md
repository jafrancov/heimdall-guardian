# NET-CONF-004: Cookie without HttpOnly or Secure (.NET)

[Back to the rules catalog](index.md)

## What it detects

Cookie without the HttpOnly or Secure flag (or with SameSite=None and no Secure): scripts can read it and it can travel over unencrypted connections.

## How to fix it

Mark session and authentication cookies with HttpOnly = true and Secure = true (CookieSecurePolicy.Always), and use SameSite = Lax or Strict; SameSite = None requires Secure.

## Why it matters

This rule maps to [CWE-1004](https://cwe.mitre.org/data/definitions/1004.html) and to the OWASP Top 10:2025 category A02:2025 Security Misconfiguration.

## How to verify it

Check the session cookie's attributes: it should carry `HttpOnly` so that scripts on the page cannot read it.

## Facts

| | |
|---|---|
| Severity | LOW |
| Confidence | MEDIUM |
| Category | CONFIGURATION |
| Stack | .NET |
| Languages | `csharp` |
| CWE | [CWE-1004](https://cwe.mitre.org/data/definitions/1004.html) |
| OWASP | A02:2025 Security Misconfiguration |
