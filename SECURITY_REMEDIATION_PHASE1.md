# PayrollCare — Phase 1 remediation notes

This repository snapshot includes the shared session/role helpers, selected HR/employee page and controller guards, prepared login/delete/password-change queries, employee-owned payslip PDF checks, environment-based database configuration, safer login messaging, and a PHP lint workflow.

**Unresolved before production:** server-authoritative payroll calculations, CSRF protection, complete authorization/output-escaping review, rate limiting/account lockout, schema/constraint work, initial HR bootstrap, automated functional/database tests, and an updated TCPDF version. Two bundled TCPDF barcode files fail PHP 8.4 syntax checks. See the bundle-level `SECURITY_REMEDIATION_REPORT.md` for the full findings and validation details.

No database-backed runtime test or deployment test has been performed. Do not use real payroll data in this snapshot.
