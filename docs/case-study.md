# Case study: a legacy PHP system

This page follows a real system, anonymized: a PHP web application in production for twelve
years, with a Python service beside it, delivered to an IT office that reviews code
with a commercial taint-analysis scanner before it accepts a system. The development team
used Heimdall Guardian between those reviews. The page shows what each tool reported, what the
team fixed, and what Heimdall learned from the comparison.

## Starting point

The first review of the external scanner on the delivered package reported **312 findings**:
77 critical, 90 high, 109 medium and 36 low. The largest groups:

| Category (external scanner) | Findings |
|---|---|
| SQL injection, including "poor validation" (escaped values pasted into the SQL text) | 113 |
| Database access control (a request id reaching a query) | 60 |
| Path manipulation | 44 |
| Object injection (`unserialize` of client data) | 24 |
| Header manipulation, cookie security, session fixation | 25 |
| Reflected and DOM XSS | 14 |
| Others (information leaks, passwords in code, Dockerfile, uploads, weak hashes) | 32 |

## Remediation

The team worked in short phases, each with its own tests:

- all queries moved to a single prepared-statement method, and the old escape helpers were
  deleted;
- file names and folders are built from the session, the database or literals, never from
  the request;
- client round-trip data went from `serialize` to JSON;
- report filters are cast to integers before they reach the views;
- session cookies got `HttpOnly`, strict mode and a new id at login;
- the web container stopped running as root, and system packages got pinned versions;
- copies of third-party libraries that no page loaded were deleted.

The fourth review reported 30 findings. After one more round, the expected result was
**0 critical, 0 high and 0 medium**, with 18 low findings justified (the upload feature
itself, the prepared-statement methods, and legacy password hashes wrapped in bcrypt).

## What Heimdall saw, before and after

Both versions of Heimdall analyzed the **same version of the system** that the external
scanner reviewed first, with the `standard` profile:

| | Heimdall 1.1.0 | Heimdall 1.3.0 |
|---|---|---|
| Findings | 81 (28 high) | 121 (39 high) |
| Same system after remediation | — | 8 |

The 40 new findings fall in the categories that 1.1.0 did not cover:

| Gap | New rule | Before remediation | After |
|---|---|---|---|
| Escaped value pasted into the SQL text | PHP-SQL-003 | 23 | 0 |
| Request data in file paths | PHP-PATH-001 | 9 | 1 |
| Request data in download names | PHP-HDR-001 | 2 | 1 |
| Login without a new session id | PHP-AUTH-003 | 1 | 0 |
| `unserialize` inside a helper | PHP-DES-002 | 1 | 0 |
| Unpinned packages in Dockerfiles | DOCKER-CONF-001 | 2 | 0 |
| Unminified library copy that no page loads | VEND-001 | 1 | 0 |

The last row is the one that mattered most in the fourth review. That review's three
critical findings sat in an unminified copy of a file-manager library. The pages loaded the
minified copy. Deleting the unused file closed them, and VEND-001 now points at such copies
directly.

## What still differs, by design

- **Database access control.** The external scanner reports every request id that reaches a
  query, even through a prepared statement. Heimdall's PHP-IDOR-001 only looks inside
  functions that never mention the session user, so it stays quiet on this system. The
  endpoint inventory (AUTHZ) covers the access question instead.
- **Settings that are missing.** The external scanner reports cookies and sessions without
  hardening even when the code never sets them. Heimdall reports insecure values that are
  written down (PHP-CONF-003, NET-CONF-004), not defaults that are absent.
- **Counting.** The external scanner counts each source-to-sink flow. Heimdall counts one
  finding per rule, file and code fragment, so the same fix shows as fewer findings.
- **Escaping.** The external scanner treats escaped SQL as an injection. Heimdall reports it
  apart, as low (PHP-SQL-003, NODE-SQL-002), and keeps PHP-SQL-001/002 for values that reach
  the query without any treatment.

## Lessons for your own project

- Run Heimdall before each delivery and compare runs: a fix that disappears from the list is
  only proof together with a test that exercises it.
- Accept a risk only with a justification and a review date (see
  [Reviewing findings](reviewing.md)); the same text answers the external reviewer.
- Delete what nothing loads. Unused copies are cheap to remove and expensive to justify.
