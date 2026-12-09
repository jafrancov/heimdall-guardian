# DOCKER-CONF-003: Unpinned pip or global npm package in a Dockerfile

[Back to the rules catalog](index.md)

## What it detects

Package installed without a pinned version (pip without == or npm -g without @version): the build is not reproducible and can pull a different package than the one that was reviewed.

## How to fix it

Pin each package (pip install package==1.2.3, npm install -g package@1.2.3) or install from a requirements file with hashes, and refresh the pins on a schedule. Pin the base image tag too.

## Why it matters

This rule maps to [CWE-494](https://cwe.mitre.org/data/definitions/494.html) and to the OWASP Top 10:2025 category A03:2025 Software Supply Chain Failures.

## How to verify it

Check what is downloaded and how it is verified. The code or file should be checked against a pinned checksum or signature before it is used.

## Facts

| | |
|---|---|
| Severity | LOW |
| Confidence | HIGH |
| Category | CONFIGURATION |
| Stack | Dockerfile |
| Languages | `dockerfile` |
| CWE | [CWE-494](https://cwe.mitre.org/data/definitions/494.html) |
| OWASP | A03:2025 Software Supply Chain Failures |
