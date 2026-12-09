# PHP-CONF-003: Session cookie without HttpOnly, Secure or strict mode

[Back to the rules catalog](index.md)

## What it detects

The session cookie is configured without HttpOnly, without Secure or without strict mode (or a cookie that looks like a session, token or login cookie is set without HttpOnly). Script injected in the page can read the cookie, it can travel over plain HTTP, or an attacker can plant a known session id.

## How to fix it

Set session.cookie_httponly=1, session.cookie_secure=1, session.use_strict_mode=1 and session.use_only_cookies=1 (in php.ini or with session_set_cookie_params and 'httponly' =&gt; true, 'secure' =&gt; true, 'samesite' =&gt; 'Lax'). Pass 'httponly' =&gt; true to setcookie() for session, token and login cookies.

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
| Stack | PHP and Laravel |
| Languages | `regex` |
| CWE | [CWE-1004](https://cwe.mitre.org/data/definitions/1004.html) |
| OWASP | A02:2025 Security Misconfiguration |
