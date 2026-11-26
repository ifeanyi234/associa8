# Associa8

Associa8 is a PHP and MySQLi membership-management portal for organizations. Its intended product combines organization administration, member self-service, admissions, and computer-based assessments in one application.

The repository is an active prototype, not a production-ready release. Several end-to-end flows are implemented, but other visible modules remain static or have controls without handlers. Multi-organization data isolation and authorization still need a full pass. See [PRODUCT-READINESS.md](PRODUCT-READINESS.md) for the current workflow map and [TODO.md](TODO.md) for the sequenced finish-line checklist.

## Current Capabilities

- Public marketing pages, organization signup, and admin/member login screens.
- Admin workflows for member, title, zone, document, admission, CBT, suspension, and portal-setting records, with varying levels of completion.
- Applicant CBT flow: email a code, verify it, take an assessment, score it, and display a result.
- Member pages for profile, documents, attendance history, events, messages, and transactions; some read from the database, while their related write actions are incomplete.
- PHPMailer integration for assessment and admission emails.

The admin dashboard figures are loaded from association-scoped records; seed records and controls without a POST handler remain demo content until their underlying workflow is verified.

## Stack And Layout

- PHP 8.x with MySQLi, MySQL or MariaDB, and Apache (XAMPP is suitable locally).
- `associa8.sql` contains the schema and sample/test data.
- `inc/` contains the shared database connection, mailer, and public-site includes.
- `admin/` contains the admin portal, request handlers, and `admin/member/` member portal.
- `css/`, `js/`, `images/`, and `videos/` contain frontend assets.
- `vendor/` contains Composer-managed PHPMailer dependencies.

## Running With Docker

```bash
cp .env.docker.example .env   # optional: change passwords, add SMTP/Paystack keys
docker compose up -d --build
```

| Service    | URL                             | Notes                                                    |
| ---------- | ------------------------------- | -------------------------------------------------------- |
| App        | http://localhost:8091/associa8/ | `/` redirects here; PHP 8.2 + Apache                     |
| phpMyAdmin | http://localhost:8092/          | Sign in with `DB_USER` / `DB_PASSWORD` (default `associa8` / `associa8_dev_password`) |
| MariaDB    | internal only (`db:3306`)       | 10.11; data persists in the `db_data` volume             |

- `associa8.sql` is imported automatically the **first** time the database volume is created. To re-import from scratch: `docker compose down -v && docker compose up -d`.
- The container reads all configuration from environment variables (`ASSOCIA8_DB_*`, `ASSOCIA8_MAIL_*`, `ASSOCIA8_PAYSTACK_*`), set from `.env` by `docker-compose.yml`. Uploaded files persist in the `uploads_admin` and `uploads_profile` volumes.
- The image is a build of the source; after changing code run `docker compose up -d --build app`.
- Apache in the container refuses requests for `.sql`, `.md`, `tests/`, `migrations/`, `vendor/` and other repository internals.
- The defaults are for local development. Change every password in `.env` before exposing the stack anywhere else.

## Local Setup (without Docker)

1. Put the project in the web server document root.
2. Create a local database named `associa8` and import `associa8.sql`.
3. Copy `.env.example` to a `.env` file one level above the web server document root and fill in the database, mail, and Paystack settings you use. The shared loader reads that file when the database, mail, or Paystack configuration is loaded; environment variables already provided by Apache/PHP take precedence. For local development only, if no database environment variables are set, `inc/db.php` can use the ignored `inc/db.local.php` file. Restart Apache after changing Windows environment variables.
4. Install PHP dependencies from the project root with `composer install` if dependencies need to be restored.
5. Set the SMTP values in `.env` or the Apache/PHP environment before trying email-dependent workflows. The sender values are optional.
6. Open the application through the local web server, for example `http://localhost/associa8/`.

The actual `inc/db.php`, `inc/db.local.php`, and `inc/mail-config.php` files are intentionally ignored local configuration; do not commit them or put credentials in the example templates. On a live server, configure environment variables in the hosting environment or secret manager rather than reusing local development credentials. Rotate credentials if real values were ever committed. The SQL dump contains sample data and should not be imported as production customer data. There is no migration runner documented yet; schema changes must be planned and applied consistently to existing databases.

### Local finance and attendance demo data

To populate the local `associa8` database with clearly labeled sample records, run `php tests/seed_demo_finance_attendance.php` from the project root. The script refuses non-CLI execution and non-local databases. It adds synthetic `DEMO-FIN-*` members, finance transactions, and general attendance records under organization ID 1; its SQL is safe to rerun and does not overwrite existing rows. Remove only those demo records with `php tests/cleanup_demo_finance_attendance.php`. Do not load these fixtures into a shared or production database.

### Applying a database migration

For a **new local or production database**, import `associa8.sql` only; it already contains the current schema. Do not run the upgrade scripts after importing that dump.

For an **existing database that already contains Associa8 data**, back it up and run the scripts in `migrations/` in date/name order before deploying code that depends on them. Some migrations are safe to re-run where their guards allow it; do not assume every script is repeatable. The unique-results script reports duplicates instead of trying an index operation that would fail. The CBT-code migration revokes any old plaintext codes; affected applicants must request a fresh code. These scripts are compatible with the supported MySQL/MariaDB setup, including the local MariaDB 10.4 version.

For the scoped-admin rollout, apply `migrations/20261021_scoped_admin_invitations.sql` before `migrations/20261022_admin_role_reduction.sql`. The second migration promotes existing Manager/Staff accounts and pending invitations to Admin. Apply both before deploying the updated role checks. A Super Admin is scoped to their own Association; Admin, Zonal Admin, and Sub-zonal Admin access is also limited to that Association, with zonal roles limited to their assigned member areas.

CBT rate limits currently allow 20 access-code requests per IP per hour, 20 code verifications per IP per 15 minutes, and 5 code verifications per applicant per 15 minutes. Counters retain hashed subjects and are eligible for cleanup after one day.

Member and admin login's “Remember Me” option stores a hashed, revocable browser token for 30 days. Existing databases need the one-time `migrations/20261013_member_remember_me.sql` and `migrations/20261013_admin_remember_me.sql` schema updates before using the respective options. Accounts without Remember Me use the normal browser session, and logout revokes a remembered browser token.

Zones and sub-zones can each have optional annual dues. A member's annual total is the sum of the dues for their assigned zone and sub-zone. Successful membership-dues payments with a `paid_at` timestamp in the current Africa/Lagos calendar year count toward the total; outstanding dues are the remainder, never a negative amount. Existing databases need `migrations/20261016_annual_zone_dues.sql`.

Organization administrators can also create one-time levies for all active members, a zone, or a sub-zone. The eligible-member list and amount are snapshotted at creation; audited offline levy payments are linked to an assigned obligation and cannot exceed its remaining balance. The member payment page shows each assigned levy and its balance. Existing databases need `migrations/20261019_one_time_levies.sql`; fresh installs already include this schema in `associa8.sql`. Back up existing databases before applying migrations, and do not apply this migration after importing the current SQL dump.

Members can pay annual dues, assigned one-time levies, and paid event bookings online through Paystack. Configure `ASSOCIA8_PAYSTACK_SECRET` in the Apache/PHP environment to enable checkout. If the host cannot expose environment variables to PHP, the app can instead read `associa8-paystack.php` from the directory immediately above PHP's document root. That private file must return an array with a `secret` entry and an optional `public` entry. Keep it outside the web root and out of source control; never put gateway credentials in application source files. Admins can continue recording payments received offline. Existing databases also need `migrations/20261023_event_booking_fee.sql` and `migrations/20261024_admin_notifications.sql`; the SQL dump includes these schemas for fresh installs.

The admin notification bell tracks unread state independently for each admin and reports new admissions, admission status changes, and recorded payments. User Control accepts existing member emails and derives names and zone assignments from the member record; applicant CSV imports are available from Admission Management.

Messaging is an in-app private conversation between a member and the member's Association. Active admins share the inbox and can reply; email/SMS delivery is not part of this workflow. Existing databases need the one-time `migrations/20261013_messages_workflow.sql` schema update before using messaging.

CBT scores give every question equal weight. Unanswered questions count as incorrect; the score is the percentage correct rounded to the nearest whole number, and an applicant passes when that rounded score is greater than or equal to the exam pass mark. Results are saved together with the admission's `cbt_completed` state in one database transaction. Correct-answer fields are loaded only by the submission handler and are not sent to the applicant's assessment page.

CBT result review is read-only: the recorded score and pass/fail status are calculated automatically from the exam answers and pass mark. Admins can view the result details, but there is no manual score override or separate result approval state. The admission workflow continues separately after CBT completion.

CBT exams created in the admin area start as drafts. Admins can add or remove questions while an exam is a draft and unused; a review page shows the full question set and correct answers before activation. Activation requires at least one complete question and locks the question set. Scheduling and access-code requests also reject active exams with missing or incomplete questions. There are currently no exam edit or delete actions.

CBT appointment times are entered in Africa/Lagos time and stored in UTC. Response deadlines, attempt start/expiry checks, and new result submission timestamps use UTC in the database; staff see appointment and result-submission times in Africa/Lagos time. Applicants cannot request an access code before the saved appointment time. The 36-hour response window starts at that time; the exam timer itself starts when the applicant enters the code. Existing databases need the `20261007_persist_cbt_schedule_time.sql` migration. Older results retain their original database-generated `taken_at` values and may reflect the database server timezone used at the time.

## Important Limitations

- Organization IDs exist in parts of the schema and many admin queries, but organization scoping is not complete across all tables and workflows.
- Admin login verifies a separate password hash per account; protected admin pages and handlers enforce the account's active state, organization, and preset role.
- Association User Control is available only to that Association's Super Admin, who assigns Admin, Zonal Admin, or Sub-zonal Admin access. Invitees set their own password using a 48-hour invitation link; invitation tokens are stored hashed. Zonal roles see a member-only dashboard and actions for their assigned area. Existing databases need `migrations/20261008_staff_user_control.sql`, `migrations/20261008_staff_invitations.sql`, `migrations/20261021_scoped_admin_invitations.sql`, and `migrations/20261022_admin_role_reduction.sql` in date order. Invitation mail requires the configured SMTP settings. Password reset email and admin-account audit history are not yet implemented.
- The finance page reads organization-scoped transaction records, supports administrator-recorded offline payments with an activity-log entry, and shows annual zone/sub-zone dues and one-time levy obligations. Levy creation snapshots eligible active members, and levy payments are checked against the member's remaining balance. Paystack checkout/webhooks, refunds, receipts, export, reconciliation, and browser end-to-end testing are not implemented end to end.
- Admin attendance uses a list page and a separate add-attendance page, with organization-scoped manual records and filtering. Attendance is not yet linked to events, and pagination/export/correction workflows remain unfinished.
- Events now have organization-scoped admin creation/cancellation and member bookings with capacity limits, waitlisting, cancellation, and waitlist promotion. Existing databases need `migrations/20261008_events_tenant_scope.sql`; it leaves pre-existing events unassigned intentionally, so map each legacy event to its correct organization before making it visible. Also apply `migrations/20261008_fix_unlimited_event_capacity.sql` to normalize legacy zero-capacity events to unlimited and promote members who were incorrectly waitlisted. Event editing, staff event-attendance capture, notifications, and browser end-to-end testing remain incomplete.
- Messaging, member settings, and several admin actions have incomplete write paths.
- The contact form points to a handler that is not present in the repository, and the separate `admin/signup.php` form is a nonfunctional shell.
- No automated test suite or CI workflow was found during the repository review. The application has not been verified end to end against a clean database in this documentation update.

## Contributor Notes

- Read [PRODUCT-READINESS.md](PRODUCT-READINESS.md) before extending a workflow; it records the current route chain and known gaps.
- Scope every read and write to the authenticated user's organization and, where applicable, member/zone ownership. Enforce this in the server-side handler, not only in the UI.
- Every value that reaches SQL must be a bound parameter. Use `db_query()`, `db_fetch_one()` or `db_fetch_all()` from `inc/db-query.php` (or `mysqli_prepare`), never string interpolation or `mysqli_real_escape_string`. Use `db_like()` for `LIKE` searches. Table/column names cannot be bound: pass them through `db_identifier()` or an allow-list.
- Validate uploads by content as well as extension, escape rendered output, and add CSRF protection to state-changing forms.
- UI styling: `css/theme.css` is the design-system layer (tokens, sidebar, header, cards, tables, forms, buttons, auth pages). It loads after `dashboard.css`/`styles.css` on every page. Change the look there rather than adding inline styles.
- Update the schema and its setup/migration instructions with any data-model change.
- Do not commit real credentials, production data, or unredacted mail configuration.
