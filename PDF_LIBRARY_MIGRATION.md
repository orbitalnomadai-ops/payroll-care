# PDF engine migration (Phase 5)

PayrollCare no longer ships the legacy TCPDF 6.3.2 source tree. The project now declares `tecnickcom/tcpdf` 7.0.12 in `composer.json` and loads it through Composer's autoloader.

TCPDF 7 is a compatibility facade over the modern `tc-lib-pdf` engine. It is a migration bridge, not the final long-term API: the upstream project recommends migrating new PDF functionality directly to `tecnickcom/tc-lib-pdf`.

## Setup

1. Install PHP 8.2 or newer with `curl` and `mbstring` extensions.
2. Install Composer 2.
3. From the PayrollCare project root run `composer install`.
4. Run `php tests/pdf-library-smoke.php`.
5. Exercise both the payslip and report PDF screens with synthetic data and compare page layout, fonts, images, output/download behavior and non-ASCII employee names.

## Compatibility notes

- The existing `TCPDF` class calls are retained through the v7 facade, but visual output may differ from TCPDF 6.
- Do not deploy until the generated PDFs have been reviewed against representative synthetic payslips and reports.
- Commit the generated `composer.lock` after running `composer update`/`composer install` in a Composer-enabled environment and reviewing the resolved dependency tree. CI runs `composer audit` to detect known advisories.
- The old vendored `tcpdf/` directory has been removed to prevent accidental loading of the unsupported 6.3.2 implementation.

Upstream references: https://github.com/tecnickcom/TCPDF and https://github.com/tecnickcom/tc-lib-pdf.
