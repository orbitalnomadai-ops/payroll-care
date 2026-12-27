# PayrollCare — Payroll and HR Management System

A PHP and MySQL web application. The source includes employee and HR account management, salary configuration, bonuses, deductions, sanctions, payslip generation, PDF output, and reporting pages.

## Technology

- PHP
- MySQL / MariaDB
- HTML, CSS, JavaScript and Bootstrap-based assets
- TCPDF for PDF generation
- npm package metadata for frontend build tooling

## Local setup (development)

1. Install a local PHP/MySQL environment such as XAMPP or an equivalent stack.
2. Create a database named `payrollcare_db`.
3. Import `Database/schema-only.sql` to create the database tables.
4. Set `PAYROLLCARE_DB_HOST`, `PAYROLLCARE_DB_USER`, `PAYROLLCARE_DB_PASSWORD`, and optionally `PAYROLLCARE_DB_NAME` in the web-server environment. Use an application database account with minimum necessary permissions; `db_connect.php` intentionally has no root/default-password fallback.
5. Place the project under your local web server document root and open it through the local server.
6. Create fresh test HR/employee accounts. No demo passwords are included in this repository.
7. The `vendor/` directory contains frontend assets used by the application. `tcpdf/` is included for PDF generation; its own Git metadata was removed.

## Privacy and database handling

The original archive contained employee names, dates of birth, email addresses, password hashes, payroll amounts, and salary records in SQL dumps, as well as a file listing demo login credentials. Those data and credentials were excluded. `Database/schema-only.sql` contains table definitions, indexes, and auto-increment definitions only; it has no employee or payroll rows.

Never commit real employee information, payslips, password hashes, database dumps, or credentials. The `.gitignore` blocks SQL dumps and local environment files while allowing the sanitized schema.

## Third-party notices

The project includes third-party assets and libraries. Keep their existing license and attribution files with the code. The included SB Admin 2 assets and TCPDF library have their own licensing terms; review those terms before redistributing or making a commercial release.

## Notes

This is a source-code snapshot prepared for version control. It has not been security-audited or deployment-tested as part of this packaging step. Review authentication, authorization, password reset/session handling, input validation, and database connection handling before exposing it to the internet.


## Security remediation — Phase 1

This branch adds centralized session handling, explicit HR/employee role checks to the reviewed pages and processing endpoints, parameterized delete operations, employee-owned payslip authorization, prepared authentication and password-change statements, login-message escaping, and environment-based database configuration. It also updates the sanitized schema's password column to `VARCHAR(255)` and adds a PHP syntax-check workflow.

Set the `PAYROLLCARE_DB_HOST`, `PAYROLLCARE_DB_USER`, `PAYROLLCARE_DB_PASSWORD`, and optional `PAYROLLCARE_DB_NAME` environment variables before opening the application. Do not use a database administrator account for the application. The account should have only the privileges needed by the application.

**Still required before production:** rate limiting and account lockout, a complete page-by-page authorization and output-escaping review, database migrations/constraints (including a unique employee/month payslip rule), automated database-backed functional tests, a secure first-HR-account bootstrap process, and a supported TCPDF upgrade tested against the chosen PHP runtime. The bundled TCPDF barcode files `datamatrix.php` and `pdf417.php` fail PHP 8.4 syntax checks; they are third-party files and have not been modified in this remediation. This is not a complete security audit.


## Phase 2 security work

- CSRF tokens are generated per session, included in POST forms and validated by POST-only handlers.
- Employee profile updates are bound to the authenticated email/session rather than a caller-supplied employee ID. Employees cannot change their own grade or employee type through this profile route.
- Removed an unused PDF upload handler that validated only the filename extension and wrote to a placeholder destination.
- The HR payslip report now uses bound search parameters and escapes output inserted into TCPDF's HTML renderer.
- Payslip financial totals are recalculated on the server using the current grade, tax/insurance configuration, sanction record and the overtime tiers in the original form; posted totals are not trusted.
- Employee and salary-grade identifiers used by the revised payslip workflows are validated and queried with prepared statements.
- Sanction assignment derives employee details from the database and uses the supplied schema's one-sanction-per-employee constraint. Confirm this policy before changing the schema.
- Basic salary totals are recalculated on the server from the validated work schedule and hourly payment.


### Security helper checks

Run `bash tests/security-smoke.sh` to verify CSRF token generation, valid-token acceptance, invalid-token rejection, and role-check rejection using the PHP CLI. These are helper smoke tests, not full application integration tests.

The server-side payslip calculator preserves the overtime tiers present in the original form and has standalone tests: run `php tests/payroll-calculation-smoke.php`. The existing sanction model is preserved (the supplied schema permits one sanction record per employee); confirm this policy before changing it.


## Phase 3 database and integration preparation

- The clean-install `Database/schema-only.sql` includes unique keys for employee code/email, HR email, salary grade, deduction type, and one payslip per employee/month.
- Run `Database/PHASE3_PREFLIGHT.sql` against a verified staging backup before applying `Database/migrations/002_add_business_unique_keys.sql` to any existing database.
- `tools/create-first-hr.php` creates the initial HR account from the command line only and refuses to run after an HR account exists.
- Automated tests now include schema contracts and a MySQL-backed test for the unique account and monthly-payslip constraints. The MySQL integration test is configured in `.github/workflows/php-ci.yml`; it was not run locally because MySQLi/MySQL are unavailable in the preparation environment.
- Read `PDF_LIBRARY_MIGRATION.md` before updating the bundled TCPDF 6.x tree.

## Repository maintenance

- Dependabot checks GitHub Actions and npm dependencies weekly. Major-version updates are intended for deliberate review because Bootstrap, Chart.js and the legacy theme may require code changes.
- Generated CSV/Excel/PDF reports and SQL dumps are excluded by `.gitignore`; the reviewed schema, preflight and migration SQL files remain included.
- Review `Database/PHASE3_PREFLIGHT.sql` before applying the unique-key migration to any existing database.
- See `SECURITY.md` and `PDF_LIBRARY_MIGRATION.md` before deployment.

## PDF dependency (Phase 5)

PayrollCare now uses Composer-managed TCPDF 7.0.12, a compatibility facade backed by `tc-lib-pdf`; the obsolete bundled TCPDF 6.3.2 source has been removed. Install dependencies with `composer install`, then run `php tests/pdf-library-smoke.php`. Review generated payslips and reports with synthetic data before deployment. See `PDF_LIBRARY_MIGRATION.md`.
