# DOCKER-CONF-001: Unpinned apt package in a Dockerfile

[Back to the rules catalog](index.md)

## What it detects

apt-get install without a pinned package version: the build is not reproducible and can pull a different package than the one that was reviewed.

## How to fix it

Pin each package (package=1.2.3) and refresh the pins on a schedule; a script that reads the candidate version from the base image (apt-cache policy) makes that easy. Pin the base image tag too.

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
