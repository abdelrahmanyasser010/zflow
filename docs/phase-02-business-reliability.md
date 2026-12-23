# Phase 02 | Business logic and operational reliability

15 December 2026 · ZFlow Solutions · hossam-changes

## Decision

**Local implementation complete. Hold production release** until the target database, delivery infrastructure and privacy terms have been reviewed. The website retains Laravel 13.46.0, Inertia, Vue, the service catalog, localized routes and pending consultation workflow. No CRM, new dependency, portfolio, deployment, push or production migration was introduced.

## Existing workflows and initial gaps

Reviewed the [engineering baseline](phase-00-release-assessment.md), [framework upgrade](phase-01b-framework-upgrade.md) and [security and quality checks](phase-01c-dependency-security-and-code-quality.md). The starting checkout was clean at `0faedda`, following `5b735e4`. The stored upstream was nine commits behind. Remote access could not be refreshed in WSL. Both effective remote directions matched the expected credential-free repository. No authentication or network settings changed.

- Localized web routes use session and request forgery middleware, locale selection and separate IP throttles. Validation is in controllers. Eloquent handles storage. There were no separate lead form requests, custom delivery jobs, events or listeners to replace.
- Inquiries and consultation requests were stored before queued mail, but replays could duplicate records. A failed dispatch left only logs that included recipients and exception messages. The existing mailables already specified three attempts and 30 seconds of backoff. The database queue and failed-job migrations already existed.
- An accepted booking excluded its start from availability. A lock on a query finding no matching row could not guarantee uniqueness. Lead-time checks did not extend across midnight.
- The footer used a unique email column and firstOrCreate, but different casing could bypass duplicate handling on case-sensitive databases. The website lacked policy pages and notices.

## Submission and scheduling decisions

**Contact.** Trimmed, validated submissions use a normalized lowercase email. The server fingerprints sorted, non-null model attributes including locale and preferred time. Identical submissions receive a success response without another lead or notification. I selected a ten-minute window from creation. A later identical submission can release the prior key transactionally. Changed content can be submitted immediately. The database unique constraint arbitrates simultaneous writes. Unexpected unique conflicts are checked against the expected key before reporting success.

**Consultations.** Server validation retains configured services, open days, strict date and time formats, the 13-day lookahead plus today, hourly grid and configured application timezone. Lead time now compares full timestamps. The current 30- and 60-minute services fit the 60-minute grid. Longer or overlapping services would require an interval-based rule.

I retained competing pending requests for different email addresses. One normalized email may have one active request per date and start time, irrespective of service or language. A repeat does not overwrite earlier details, queue mail again or reconstruct a prior customer's WhatsApp URL. Requests in other terminal states release their key on resubmission. A pending request is only a request. An accepted start rejects new submissions and the database prevents a second acceptance. No acceptance dashboard or automated approval was added. A staff tool must handle a unique conflict during approval.

**Interest list.** New submissions are trimmed and lowercased. Case-insensitive lookup preserves existing mixed-case entries and their original language. The original database unique key handles concurrent normalized inserts. Historical duplicates were not merged. Database LOWER semantics for non-ASCII addresses vary. The form validates email, rejects a filled honeypot, shows localized feedback and sends no messages.

**Abuse and privacy controls.** Public POST limits remain five contact, ten booking and five interest submissions per minute per IP. Availability has its own 30-per-minute limit. All three forms use honeypots. Only validated fields enter the workflow. Status, locale and recovery fields are controlled by the server. Internal hashes and delivery fields are hidden on model serialization. Lead subjects use record references instead of names and emails. Blade and Vue continue to escape user text. Dispatch logs contain operational identifiers, without raw recipient or transport exception text. Keep debugging off and protect worker logs, session data, failed jobs and backups.

## Notification design

The business row doubles as durable dispatch intent. A transaction stores the lead and pending notification state. An after-commit callback claims the row by conditional update, so a rollback discards the callback and a competing recovery process cannot claim the same pending state twice.

- Missing recipients, log transports, log fallbacks and non-test array mailers leave work pending. The scheduler revisits up to 100 pending rows per lead type every five minutes. Queue handoff failures return to pending until the third dispatch failure sets blocked.
- Encrypted queued mail uses the existing notifications queue, three worker attempts and 30 seconds of backoff. A worker success records sent, meaning the configured transport returned a receipt. Inbox delivery is unverified. Exhaustion records failed and uses the existing database-uuids failed-job mechanism.
- Recovery acts on existing rows. It does not resubmit a business form. Delivery remains at least once. A process interruption during handoff or after transport acceptance can leave ambiguous state. Reconcile before manual retries. No exactly-once email guarantee is implied.

## Database changes and release sequence

1. Back up and rehearse restore on the chosen database. Pause writers and drain existing notification jobs. Check for multiple accepted records per booked_date and booked_time. The first migration stops on such conflicts and does not modify the records. Have the owner resolve them before retrying.
2. `2026_12_15_000001_protect_accepted_slots.php` adds a filtered unique start index on SQLite and PostgreSQL. MySQL/MariaDB uses a nullable generated marker and composite unique index. Confirm generated-column indexing, migration privileges, locking and online DDL behavior on the exact server version.
3. `2026_12_15_000002_track_lead_submissions.php` adds nullable unique submission_hash, indexed nullable notification_state and dispatch_attempts to both lead tables. Existing rows keep null keys and delivery state. No automatic historical deduplication or notification replay occurs. Review older unnotified leads separately.
4. In an approved release window apply reviewed migrations before activating new HTTP handlers, workers and schedules. Verify schema and rebuild caches. Do not assume multi-statement DDL is atomic on MySQL. For rollback pause workers and submissions, reconcile queued work and restore the previous application artifact. Retain additive columns until delivery metadata is preserved and removal has been separately reviewed.

**Engine limits.** Independent processes used a private file-backed SQLite database. Both duplicate contact and booking races produced one row and one dispatch attempt. Two pending records raced for acceptance, one succeeded and one hit the unique constraint. Two simultaneous submissions for that reserved time both returned slot_taken. A separate in-memory migration rehearsal preserved both conflicting historical records, then excluded historical rows from recovery after a simulated resolution. MySQL, MariaDB and PostgreSQL were not executed. Repeat these races on the selected staging engine with its actual transaction isolation and deadlock behavior before release.

## Production worker requirements

- Configure an approved lead recipient, authenticated non-logging transport and validated sender. Match the application key across workers and web processes for encrypted jobs. Protect key continuity during rotation. Confirm the application timezone with the owner.
- Use a supervised asynchronous queue. For the existing database queue, an example worker command is `php artisan queue:work database --queue=notifications,default --tries=3 --backoff=30 --timeout=60`. Keep timeout below retry_after (default 90 seconds) and transport timeouts below the worker timeout. Confirm jobs and failed_jobs tables, restart workers after releases and monitor backlog and age.
- Run `php artisan schedule:run` every minute with shared locking where applicable. The existing hourly YouTube task remains registered. The new recovery task runs every five minutes. Neither external sync nor real mail was run for this phase.
- Inspect `php artisan leads:recover --status` and `php artisan queue:failed`. Alert on persistent pending, dispatching, queued, blocked or failed states. After correcting configuration, `php artisan leads:recover` handles pending work. Use `--retry-blocked` only after reconciling all blocked handoffs. It resets blocked rows for both lead types. For terminal worker failures reconcile the specific job, then use `php artisan queue:retry <uuid>`. Do not retry ambiguous deliveries blindly.
- Verify inbox receipt, outage alerts, worker restarts and replay handling with authorized staging recipients before production. Restrict access to queue payloads and exception records.

## Privacy inventory and approvals

The localized policy pages at `/en/privacy` and `/ar/privacy` are linked from the footer, sitemap and form notices. Policy text is supplied only on that page. Notices appear before the form actions and policy links open separately to preserve entered values.

| Collection point | Data and purpose | Storage or destination |
|---|---|---|
| Contact and discovery requests | Name, email, optional phone, company, service, message and preferred time for response | contact_inquiries and configured internal notification mailbox |
| Consultation | Name, email, service, requested date/time, duration, optional phone, company, employee range and notes for review | consultation_bookings and internal notification mailbox |
| Footer | Email and language for interest registration | newsletter_subscribers. No marketing service or confirmation mail |
| Web operation | Language, timestamps, status, request fingerprints, session identifiers, IP throttling, possible browser/session metadata and browser theme preference | Database, configured session/cache/queue stores and browser |
| External handoffs | Contact can include name, company and message. Booking may open a link with name, service, date and time. Data enters the WhatsApp URL before a message is sent. Fonts, thumbnails and video playback may contact external hosts | WhatsApp, Google Fonts, video hosts and YouTube. URL history and third-party handling require review |

No fixed lead deletion schedule was found. Deduplication expiry does not delete the inquiry. **Owner and legal approval required before publication** for the final privacy language, responsible entity and privacy contact, purposes and lawful basis, retention and deletion across mailboxes and backups, actual providers and international transfers, rights handling and WhatsApp handoff choices. No legal compliance, certification or retention promise is asserted.

## Verification

| Check | Phase 01C | Phase 02 |
|---|---|---|
| PHP tests / assertions | 66 / 358 | 81 / 534, no failures or reported deprecations |
| JavaScript | 22 | 23 passed, zero skipped |
| Existing localized GET checks | 20 | 20 HTTP 200 with correct language, plus both privacy pages in feature tests |
| CSRF | 6 | 6 HTTP 419 responses outside PHPUnit bypass |
| Pint | 0 issues | 68 files, 0 issues |
| Production build | 665 modules | 667 modules, manifest generated |
| Composer and npm | 0 findings | 0 findings each |

WSL PHP 8.5.4 used an isolated case-sensitive export without the checkout environment, an ephemeral key, array sessions/cache/mail, sync or isolated database queues and in-memory SQLite except the dedicated race database. A local array transport with a simulated sending exception exercised real worker retries, failed-job recording and successful recovery without sending externally. Test coverage also includes an outer transaction rollback, missing recipients, log fallback protection, exhausted dispatch, duplicate timing, mass assignment, cross-midnight rules, translated validation, newsletter throttling and a simulated storage error. The privacy tests check localized content, notices, sitemap entries and absence of sample lead and recipient details.

Passed `composer validate --strict`, `composer check-platform-reqs`, `vendor/bin/phpunit --display-warnings --display-deprecations`, `vendor/bin/pint --test`, `npm test`, `npm run build`, route registration and schedule listing. WSL live Composer and npm requests failed (exit 100 and 1). Windows live `composer audit --locked --format=json` on the matching lock and `npm audit --json` both exited 0. No dependency change. No browser, visual, new PHP 8.4 or production infrastructure checks were performed.

## Local implementation record

- `5f8aa96` introduced submission protection, delivery recovery, migrations, UI feedback and reliability tests.
- `c1ccd88` added localized privacy content, routing, notices and their tests.
- `97fe374` added Arabic validation, conflict safeguards and retry exhaustion coverage.
- The documentation commit adds this report. Its hash is available via `git log -1 --format=%h -- docs/phase-02-business-reliability.md`.

Files changed by the three implementation commits follow.

```text
app/Console/Commands/RecoverLeadNotifications.php
app/Http/Controllers/BookingController.php
app/Http/Controllers/ContactController.php
app/Http/Controllers/NewsletterController.php
app/Http/Controllers/PageController.php
app/Mail/NewConsultationBooking.php
app/Mail/NewContactInquiry.php
app/Mail/TracksLeadDelivery.php
app/Models/ConsultationBooking.php
app/Models/ContactInquiry.php
app/Services/LeadNotifications.php
database/migrations/2026_12_15_000001_protect_accepted_slots.php
database/migrations/2026_12_15_000002_track_lead_submissions.php
lang/ar/privacy.php
lang/ar/site.php
lang/ar/validation.php
lang/en/privacy.php
lang/en/site.php
resources/js/Components/CollectionNotice.vue
resources/js/Components/ContactForm.vue
resources/js/Components/Footer.vue
resources/js/Components/booking/StepDetails.vue
resources/js/Pages/Privacy.vue
resources/js/privacy.test.js
resources/views/sitemap.blade.php
routes/console.php
routes/web.php
tests/Feature/ConcurrentLeadTest.php
tests/Feature/LeadReliabilityTest.php
tests/Feature/PrivacyTest.php
tests/Support/submit.php
```

The five internal portfolio files retained their hashes and remain ignored. No application dependency, production configuration or internal portfolio content was changed. No later phase has started.
