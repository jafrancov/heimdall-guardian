# DJ-HDR-001: Response header or download name taken from the request (Django)

[Back to the rules catalog](index.md)

## What it detects

Request data is placed in a response header value or in a download file name without encoding it: an attacker can spoof the name of the downloaded file or the value of the header.

## How to fix it

Do not copy request data into headers. For download names, generate the name on the server or clean it with get_valid_filename() and encode it with urllib.parse.quote(); os.path.basename() is not enough.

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
| Stack | Python and Django |
| Languages | `python` |
| CWE | [CWE-113](https://cwe.mitre.org/data/definitions/113.html) |
| OWASP | A05:2025 Injection |
