# Migration and validation

The migration started from `ayatamine/trisoline_main_chat` branch `develop` at `126dcfc4f72c6247109c3d3eb901d1f2a0e99810`. The application runs on PHP 8.4, Laravel 12, Filament 4 and Tailwind CSS 4. Installation steps are in [README.md](README.md).

The source was cloned read-only for this task. Database checks used empty MariaDB databases and generated records. Temporary uploads, generated caches, a standalone quotation PDF, a standalone unreferenced upload, and production integration identifiers were excluded. The source repository and production database were not modified.

## Changes verified

- Resolved and installed the Laravel 12 and Filament 4 dependency set. Updated the resource schemas, actions, plugin integrations and panel assets. Composer validates the manifest and reports that the runtime satisfies the platform requirements. Composer Audit found no security advisories and reported the abandoned transitive package `doctrine/annotations`.
- A separate empty MariaDB 10.11 database completed the entire migration sequence and settings seed. Historical migrations were corrected for a misspelled schema method, duplicate columns and ENUM values, invalid foreign key index names, and repeated permission table creation.
- Built the Vite application and Filament theme on Node.js 24, and compiled the Blade view cache successfully.
- Chromium login and navigation returned the expected admin dashboard, Orders, Quotations, Payments, Shipping, Containers, Roles and Employees lists, as well as the Order detail, Order creation, Role creation and Employee edit screens. The client dashboard, Orders, Quotations, Payments and Shipping lists also loaded.
- Chromium verified the Orders regression with synthetic records. Applying a date filter hid the older order. Selecting the newer record and removing the date indicator restored both rows, reset selection, and produced no JavaScript exception during the interaction. The Livewire regression test additionally verified moderator scoping.
- Chromium confirmed the Orders interface renders with Arabic translations and right-to-left direction. The local order PDF request returned HTTP 200, `application/pdf` and the PDF file signature. Exporting a selected order through the Filament bulk action downloaded an XLSX file with the requested filename.

- Chromium sent and rendered synthetic order discussion messages in both portals using the local database and log broadcasting.

## Automated suite

The full suite ran under PHP 8.4 with SQLite. 21 tests passed, including the new date-filter test. Five tests failed. The five failures are the legacy Breeze `ProfileTest` cases for `/profile`. The source does not register that route and uses a Filament profile instead. Password-reset screen rendering, reset request and token submission tests passed.

## Outstanding verification

Full order, quotation, payment, shipping, container, permissions and messaging lifecycles still need end-to-end checks with representative synthetic data. No production data snapshot or external integration credentials were used. Production data upgrade behavior, S3 attachments, real-time Pusher delivery, Firebase delivery and all document variations remain unverified. Review the existing PDF route authorization with representative client accounts before deploying.

## Dashboard and administrator update

The admin dashboard uses a responsive two-column layout with four summary cards, order/container charts, recent Orders and Payments, and a full-width calendar. Charts and activity tables check resource permissions. Dashboard cache keys include the user ID. Both historical super-admin role spellings are recognized. The panel middleware handles employee/client redirection within the respective panels.

Grant full access to an existing verified employee with `php artisan app:grant-admin employee@example.test`. This explicitly assigns the `super-admin` role, creates the configured Shield permission records, and grants registered web permissions to that role. Repeating the command preserves existing role membership. Sign out and back in after promotion.

For existing-data staging validation, take a read-only export of the source database and sanitize an isolated copy before import. Replace customer names, contact details, addresses and identifying free text, remove sessions and authentication/push tokens, reset copied passwords, and exclude private uploads. Preserve IDs, foreign keys, schema and financial values needed for reconciliation. Treat the sanitized copy as confidential and keep exports outside public directories and Git. Restrict staging access. Import into a separate database with a dedicated account after backing up the current staging database, then run pending migrations. Configure log mail/broadcasting, disabled Firebase, and sandbox storage/integrations before opening imported records.

The administrator grant tests passed, including repeat execution, rejection of client accounts, dashboard rendering and rendering of the summary, recent Orders/Payments and both chart widgets. The existing moderator/date-filter regression also passed. The frontend production build and Blade view compilation passed. The full suite before the additional widget assertions reported 23 passed and the same five legacy ProfileTest failures. The deployed dashboard still requires visual verification after the server pulls this update.
