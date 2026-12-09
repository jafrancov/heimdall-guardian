"""Copied libraries that nothing loads: dead weight that still gets flagged by other scanners.

A recognized `elfinder.full.js` next to the `elfinder.min.js` the pages load is never served,
yet a scanner that reads every file reports its issues. This adapter only reads text files
under the analyzed folder (P1, P2) and needs no external tool.
"""

from __future__ import annotations

from .. import __version__
from ..core.finding import Category, Confidence, Finding, Severity
from ..core.fingerprint import fingerprint
from ..core.profiles import Module
from ..core.vendored import unreferenced
from ..i18n import msg, texts_of
from .base import Adapter, AdapterResult, ScanContext

RULE_ID = "VEND-001"
_OWASP = "A03:2025 Software Supply Chain Failures"


class VendoredUnusedAdapter(Adapter):
    name = "vendored_unused"
    modules = frozenset({Module.DEP})

    def applies(self, ctx: ScanContext) -> bool:
        return Module.DEP in ctx.modules and bool(ctx.vendored)

    def is_available(self) -> bool:
        return True

    def version(self) -> str | None:
        return __version__

    def invoke(self, ctx: ScanContext) -> AdapterResult:
        findings: list[Finding] = []
        for lib in unreferenced(ctx.root, ctx.files, ctx.vendored):
            params = {"name": lib.name, "version": lib.version, "file": lib.file}
            component = f"{lib.package}@{lib.version}"
            findings.append(
                Finding(
                    # The language never enters the fingerprint: path and component only.
                    fingerprint=fingerprint(RULE_ID, lib.file, component.lower()),
                    source=self.name,
                    rule_id=RULE_ID,
                    category=Category.DEPENDENCIES,
                    severity=Severity.LOW,
                    confidence=Confidence.MEDIUM,
                    file=lib.file,
                    line_start=1,
                    line_end=1,
                    snippet=component,
                    texts=texts_of(
                        title=msg("adapter.vendored_unused.title", **params),
                        description=msg("adapter.vendored_unused.description", **params),
                        recommendation=msg("adapter.vendored_unused.recommendation", **params),
                    ),
                    owasp=_OWASP,
                    module=Module.DEP,
                )
            )
        return AdapterResult(findings=findings)
