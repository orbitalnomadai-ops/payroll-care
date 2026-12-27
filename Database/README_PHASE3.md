# PayrollCare database setup and Phase 3 checks

## Clean installation

1. Create an empty `payrollcare_db` database and a dedicated MySQL/MariaDB account.
2. Execute `Database/schema-only.sql` against the empty database. This is the application's original schema with unique keys added for employee identifiers, HR email, salary grade, deduction type and one payslip per employee/month.
3. Configure `PAYROLLCARE_DB_HOST`, `PAYROLLCARE_DB_USER`, `PAYROLLCARE_DB_PASSWORD`, and optionally `PAYROLLCARE_DB_NAME` in the PHP runtime environment.
4. Create the first HR account using the CLI-only `tools/create-first-hr.php` utility. Supply `PAYROLLCARE_BOOTSTRAP_HR_USERNAME`, `PAYROLLCARE_BOOTSTRAP_HR_EMAIL`, and `PAYROLLCARE_BOOTSTRAP_HR_PASSWORD` for that one command. The password must contain at least 12 characters. Remove these environment variables after successful creation.
5. Configure employee salary grades and the `Taxes` and `Insurance` deduction rows before generating payslips.

The HR bootstrap tool refuses to run if an HR account already exists. It is not an HTTP endpoint and does not create a default password.

## Existing database upgrade

Do not re-run the clean-install schema against an existing database. First take a verified backup, then run `Database/PHASE3_PREFLIGHT.sql`. Resolve every duplicate row returned by the queries before adding unique constraints. The clean-install schema is not an automatic migration for an existing database.

## Decisions requiring owner confirmation

- The current schema enforces one sanction record per employee (`sanctionsinfo.empID` is unique), and the payroll generation code reads one sanction row. Confirm whether sanctions are a single current balance or a history of multiple separate events. Do not remove that uniqueness constraint until the business rule is decided and the payroll formula is updated accordingly.
- Monetary columns are integers in the original schema. Their currency, minor-unit policy and rounding rules are unknown. Do not convert them to DECIMAL until the currency and calculation policy are confirmed.
- `salaryMonth` is stored as text, while the UI accepts `YYYY-MM`. The code validates this format, but existing rows should be checked before narrowing the column type.
- Deleting employees currently attempts a hard delete. Decide whether historical payslips and sanctions must be retained (recommended) and introduce soft deletion or a retention policy before production.

## Validation limits

The provided environment did not include the MySQLi PHP extension or a MySQL/MariaDB server. Syntax checks and pure PHP calculation/security tests can run here; schema execution, account bootstrap and end-to-end payroll tests must run in a disposable database environment.
