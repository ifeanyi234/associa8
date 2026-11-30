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
- `db/associa8.sql` is the complete database (full schema plus sample data) in one file. There are no separate migration scripts.
- `inc/` contains the shared database connection, mailer, and public-site includes.
- `admin/` contains the admin portal, request handlers, and `admin/member/` member portal.
- `css/`, `js/`, `images/`, and `videos/` contain frontend assets.
- `vendor/` contains Composer-managed PHPMailer dependencies.

## Running With Docker

```bash
cp .env.example .env   # then set passwords, SMTP and Paystack keys
docker compose up -d --build
```

| Service    | URL                             | Notes                                                    |
| ---------- | ------------------------------- | -------------------------------------------------------- |
| App        | http://localhost:8091/associa8/ | `/` redirects here; PHP 8.2 + Apache                     |
| phpMyAdmin | http://localhost:8092/          | Sign in with `ASSOCIA8_DB_USER` / `ASSOCIA8_DB_PASSWORD` from `.env` |
| MariaDB    | internal only (`db:3306`)       | 10.11; data persists in the `db_data` volume             |

- `db/associa8.sql` is imported automatically the **first** time the database volume is created. To re-import from scratch: `docker compose down -v && docker compose up -d`.
- `docker-compose.yml` contains no secrets: it reads `.env` and refuses to start if a required database value is missing. Only the values the app needs are passed to the PHP container (not the database root password). Uploaded files persist in the `uploads_admin` and `uploads_profile` volumes.
- The image is a build of the source; after changing code run `docker compose up -d --build app`.
- Apache in the container refuses requests for `.sql`, `.md`, `db/`, `tests/`, `vendor/` and other repository internals.
- Change every password in `.env` before exposing the stack anywhere else.

## Plans And Subscription Billing

Each organisation subscribes to an Associa8 plan, billed monthly in naira through Paystack. Plans are defined in `inc/plans.php`:

| Plan | Price / month | Free trial |
| ---- | ------------- | ---------- |
| Basic | ₦2,500 | 30 days |
| Professional | ₦5,450 | none (activated by first payment) |
| Elite | ₦12,500 | none (activated by first payment) |

- Signup creates the organisation's subscription: Basic starts a free trial; other plans wait for the first payment.
- Admins have access while the trial or a paid month is running. Afterwards every admin page redirects to **Administration → Billing & Plan** (`admin/billing.php`); the member portal is not affected. The sidebar shows the plan and days left.
- Only the Super Admin can pay or change plan. Each successful payment adds one month from the later of now or the current end date, so paying early never loses days. Paying for a different plan switches to it.
- Payments are confirmed twice, safely: by the Paystack callback (`admin/billing-callback.php`, verified via the Paystack API) and by the signed webhook (`paystack-webhook.php`). Each reference is applied once; amount, currency, organisation and plan must match the order.
- **Paystack setup:** add the secret/public keys to `.env`, set `ASSOCIA8_APP_URL`, and set the webhook URL in the Paystack dashboard to `<ASSOCIA8_APP_URL>/paystack-webhook.php`.
- **Automatic renewal (optional):** create monthly NGN Plans in Paystack with the amounts above and put their codes in `ASSOCIA8_PAYSTACK_PLAN_BASIC/_PROFESSIONAL/_ELITE`. Checkout then subscribes the card and renewals arrive through the webhook. Without plan codes the Super Admin pays each month from the billing page.
- On import, every organisation in the file starts a 30-day trial counted from the moment of import.

## Local Setup (without Docker)

1. Put the project in the web server document root.
2. Create a local database named `associa8` and import `db/associa8.sql`.
3. Copy `inc/db.php.example` to `inc/db.php`, and `.env.example` to `.env` in the project root, then fill in the database, mail and Paystack values. `inc/env.php` loads `.env` (environment variables already set by Apache/PHP take precedence; a `.env` one level above the document root is also read for older setups).
4. Install PHP dependencies from the project root with `composer install` if dependencies need to be restored.
5. Set the `ASSOCIA8_MAIL_*` values in `.env` before trying email-dependent workflows.
6. Open the application through the local web server, for example `http://localhost/associa8/`.

**All secrets live in `.env`** (database, SMTP, Paystack). No PHP file contains credentials: `inc/db.php` and the mail settings read only the environment, and the old `inc/db.local.php` / `associa8-paystack.php` fallbacks have been removed. `.env` and `.env.*` are git-ignored (only `.env.example` is committed), and `.htaccess` refuses web requests for dotfiles, `.sql`/`.md` files and the `inc/`, `db/`, `tests/` and `vendor/` folders. On a live server, upload the production `.env` next to `index.php` rather than reusing local development credentials. Rotate credentials if real values were ever committed. The SQL dump contains sample data and should not be imported as production customer data.

### Local finance and attendance demo data

To populate the local `associa8` database with clearly labeled sample records, run `php tests/seed_demo_finance_attendance.php` from the project root. The script refuses non-CLI execution and non-local databases. It adds synthetic `DEMO-FIN-*` members, finance transactions, and general attendance records under organization ID 1; its SQL is safe to rerun and does not overwrite existing rows. Remove only those demo records with `php tests/cleanup_demo_finance_attendance.php`. Do not load these fixtures into a shared or production database.

### Database

`db/associa8.sql` is the single source of truth for the database. It contains the full current schema and the sample data, so deployment is one import:

```bash
mysql -u <user> -p <database> < db/associa8.sql
```

When the schema changes, update `db/associa8.sql` itself (re-export it) rather than adding separate upgrade scripts. Back up any database holding real data before replacing it; the file includes sample data and is not meant to overwrite a live customer database.

CBT rate limits currently allow 20 access-code requests per IP per hour, 20 code verifications per IP per 15 minutes, and 5 code verifications per applicant per 15 minutes. Counters retain hashed subjects and are eligible for cleanup after one day.

Member and admin login's “Remember Me” option stores a hashed, revocable browser token for 30 days. Accounts without Remember Me use the normal browser session, and logout revokes a remembered browser token.

Zones and sub-zones can each have optional annual dues. A member's annual total is the sum of the dues for their assigned zone and sub-zone. Successful membership-dues payments with a `paid_at` timestamp in the current Africa/Lagos calendar year count toward the total; outstanding dues are the remainder, never a negative amount.sql`.

Organization administrators can also create one-time levies for all active members, a zone, or a sub-zone. The eligible-member list and amount are snapshotted at creation; audited offline levy payments are linked to an assigned obligation and cannot exceed its remaining balance. The member payment page shows each assigned levy and its balance.sql`.

Members can pay annual dues, assigned one-time levies, and paid event bookings online through Paystack. Set `ASSOCIA8_PAYSTACK_SECRET` (and `ASSOCIA8_PAYSTACK_PUBLIC`) in `.env` to enable checkout. Admins can continue recording payments received offline.

The admin notification bell tracks unread state independently for each admin and reports new admissions, admission status changes, and recorded payments. User Control accepts existing member emails and derives names and zone assignments from the member record; applicant CSV imports are available from Admission Management.

Messaging is an in-app private conversation between a member and the member's Association. Active admins share the inbox and can reply; email/SMS delivery is not part of this workflow.sql` schema update before using messaging.

CBT scores give every question equal weight. Unanswered questions count as incorrect; the score is the percentage correct rounded to the nearest whole number, and an applicant passes when that rounded score is greater than or equal to the exam pass mark. Results are saved together with the admission's `cbt_completed` state in one database transaction. Correct-answer fields are loaded only by the submission handler and are not sent to the applicant's assessment page.

CBT result review is read-only: the recorded score and pass/fail status are calculated automatically from the exam answers and pass mark. Admins can view the result details, but there is no manual score override or separate result approval state. The admission workflow continues separately after CBT completion.

CBT exams created in the admin area start as drafts. Admins can add or remove questions while an exam is a draft and unused; a review page shows the full question set and correct answers before activation. Activation requires at least one complete question and locks the question set. Scheduling and access-code requests also reject active exams with missing or incomplete questions. There are currently no exam edit or delete actions.

CBT appointment times are entered in Africa/Lagos time and stored in UTC. Response deadlines, attempt start/expiry checks, and new result submission timestamps use UTC in the database; staff see appointment and result-submission times in Africa/Lagos time. Applicants cannot request an access code before the saved appointment time. The 36-hour response window starts at that time; the exam timer itself starts when the applicant enters the code. Older results retain their original database-generated `taken_at` values and may reflect the database server timezone used at the time.

## Important Limitations

- Organization IDs exist in parts of the schema and many admin queries, but organization scoping is not complete across all tables and workflows.
- Admin login verifies a separate password hash per account; protected admin pages and handlers enforce the account's active state, organization, and preset role.
- Association User Control is available only to that Association's Super Admin, who assigns Admin, Zonal Admin, or Sub-zonal Admin access. Invitees set their own password using a 48-hour invitation link; invitation tokens are stored hashed. Zonal roles see a member-only dashboard and actions for their assigned area. Invitation mail requires the configured SMTP settings. Password reset email and admin-account audit history are not yet implemented.
- The finance page reads organization-scoped transaction records, supports administrator-recorded offline payments with an activity-log entry, and shows annual zone/sub-zone dues and one-time levy obligations. Levy creation snapshots eligible active members, and levy payments are checked against the member's remaining balance. Paystack checkout/webhooks, refunds, receipts, export, reconciliation, and browser end-to-end testing are not implemented end to end.
- Admin attendance uses a list page and a separate add-attendance page, with organization-scoped manual records and filtering. Attendance is not yet linked to events, and pagination/export/correction workflows remain unfinished.
- Events now have organization-scoped admin creation/cancellation and member bookings with capacity limits, waitlisting, cancellation, and waitlist promotion. Event editing, staff event-attendance capture, notifications, and browser end-to-end testing remain incomplete.
- Messaging, member settings, and several admin actions have incomplete write paths.
- The contact form points to a handler that is not present in the repository, and the separate `admin/signup.php` form is a nonfunctional shell.
- No automated test suite or CI workflow was found during the repository review. The application has not been verified end to end against a clean database in this documentation update.

## Contributor Notes

- Read [PRODUCT-READINESS.md](PRODUCT-READINESS.md) before extending a workflow; it records the current route chain and known gaps.
- Scope every read and write to the authenticated user's organization and, where applicable, member/zone ownership. Enforce this in the server-side handler, not only in the UI.
- Every value that reaches SQL must be a bound parameter. Use `db_query()`, `db_fetch_one()` or `db_fetch_all()` from `inc/db-query.php` (or `mysqli_prepare`), never string interpolation or `mysqli_real_escape_string`. Use `db_like()` for `LIKE` searches. Table/column names cannot be bound: pass them through `db_identifier()` or an allow-list.
- Validate uploads by content as well as extension, escape rendered output, and add CSRF protection to state-changing forms.
- UI styling has two layers that share one brand (ink + brass, Fraunces headings, Manrope UI):
  - `css/site.css`: public site, signup, sign-in, staff invitation and applicant CBT pages. Shared partials: `inc/site-head.php`, `inc/site-header.php`, `inc/site-footer.php`, `inc/auth-art.php`; behaviour in `js/site.js`.
  - `css/theme.css`: admin and member portals. It loads after `dashboard.css` and restyles its components (tokens, dark sidebar with the tenant's name, header, cards, tables, forms, buttons, charts).
- Plans and organisation types are defined once in `inc/plans.php` and `inc/org-types.php` (used by the homepage, pricing, signup and contact pages).
- The contact form posts to `proc-contact.php`, which emails `ASSOCIA8_CONTACT_EMAIL` (or the configured mail sender) using the SMTP settings.
- Update `db/associa8.sql` with any data-model change.
- Do not commit real credentials, production data, or unredacted mail configuration.
