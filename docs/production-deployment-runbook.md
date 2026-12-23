# ZFlow deployment and recovery runbook

For an approved release window only. No host, production database, DNS entry or provider is selected here. The release lead records the target, release SHA, previous artifact, operators, restore point and stop conditions in the [checklist](production-release-checklist.md). Rehearse on private staging first.

## 1. Platform and build

Use a supported patched Linux stack with Laravel 13.46.0 from composer.lock, PHP 8.4.1 or newer within the tested 8.4/8.5 lines, FPM and matching CLI, Composer 2, OPcache and a supervised worker with pcntl. Include PDO plus the selected driver, ctype, DOM, fileinfo, filter, hash, iconv, JSON, libxml, mbstring, OpenSSL, PCRE, session, tokenizer, XML, XMLWriter and SimpleXML for RSS. Enable cURL and a current CA store. Use Node 22 and npm 10 in the builder. Node and Vite servers are unnecessary at runtime.

Use a fresh checkout of the approved SHA. Exclude local environment files, credentials, Git metadata, internal documentation, tests, private previews and audit material from the delivery artifact. Keep application configuration and translations. Build and test in a separate disposable workspace first. Require the CI checks on this exact revision. In the clean artifact builder run:

~~~sh
composer validate --strict
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
composer check-platform-reqs --no-dev
npm ci --no-audit
npm run build
test ! -e public/hot
test -s public/build/manifest.json
~~~

Check each manifest file and stylesheet exists, including imported CSS. Package public/build with the matching code. Do not ship node_modules, developer cache files or build-time config caches. Record artifact checksum and dependency audit results. Keep the last known good release immutable.

## 2. Environment requirements matrix

Use separate restricted runtime secret stores and separate databases, queues, sessions and cache namespaces per environment. The example file is a local template. Never put secrets in client variables, CI output, process arguments, screenshots or tickets.

| Setting | Required deployment decision and validation |
|---|---|
| APP_NAME, APP_ENV, APP_DEBUG | Use ZFlow Solutions, staging or production as appropriate, and false. Confirm generic errors from outside the app. |
| APP_URL, TRUSTED_PROXIES | One HTTPS origin without path. Only the configured hostname is trusted outside local/tests. Direct connections leave proxy list empty. Otherwise use comma-separated individual proxy IPs, never a wildcard. The local default trusts loopback. |
| APP_KEY, APP_PREVIOUS_KEYS | Provision strong Laravel-compatible keys through an approved secret manager once per environment. Match web, scheduler and workers. Back up separately. Preserve decryption of existing sessions and jobs during planned rotation. Never regenerate on deploy. |
| APP_TIMEZONE, APP_LOCALE, APP_FALLBACK_LOCALE | Confirm appointment timezone, including daylight transitions. Example uses Africa/Cairo. Keep en default/fallback and test both /en and /ar. |
| DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD | Select pgsql, mysql or mariadb after rehearsal. Use private connectivity and verified TLS appropriate to the driver, UTF-8, explicit collation/timezone and least privilege. Separate schema-change and runtime access. Review DB_URL precedence and never inherit production settings in tests. |
| SESSION_DRIVER, SESSION_DOMAIN, SESSION_PATH, SESSION_LIFETIME | Shared database or validated shared store, host-only null domain, / path, owner-approved lifetime. Avoid cookie collisions. |
| SESSION_ENCRYPT, SESSION_SECURE_COOKIE, SESSION_HTTP_ONLY, SESSION_SAME_SITE | true, true, true, lax for same-origin HTTPS. Check the session cookie separately from the JS-readable XSRF cookie. |
| CACHE_STORE, CACHE_PREFIX, APP_MAINTENANCE_DRIVER | Use a shared database cache or provisioned Redis for rate limits, locks and restart signals. Unique environment prefix. File maintenance is per node. Coordinate web nodes or configure a shared maintenance store. |
| QUEUE_CONNECTION, DB_QUEUE_RETRY_AFTER, QUEUE_FAILED_DRIVER | Use supervised asynchronous database workers, 90 seconds visibility with 60 seconds worker timeout and database-uuids failures. Revalidate timings on another backend. |
| MAIL_MAILER, MAIL_SCHEME, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_TIMEOUT | Hostinger Email uses Laravel SMTP with `MAIL_MAILER=smtp`, `MAIL_SCHEME=smtps`, `MAIL_HOST=smtp.hostinger.com`, `MAIL_PORT=465`, username `info@zflow-solutions.com`, a locally provisioned `MAIL_PASSWORD`, and a 20 second timeout. Laravel's SMTP transport honors the `smtps` scheme on port 465. Check `MAIL_URL` is unset because it overrides individual connection fields. Never enable logging fallbacks. |
| MAIL_FROM_ADDRESS, MAIL_FROM_NAME, ZFLOW_LEADS_EMAIL | Set sender and booking/contact recipient to `info@zflow-solutions.com`. The sample environment contains the non-secret values; provision the SMTP password only in the local or deployment secret environment. Private staging uses a capture sink and allowlisted test recipients only. Array mail deliberately leaves leads pending outside PHPUnit. |
| LOG_CHANNEL, LOG_STACK, LOG_LEVEL, LOG_DAILY_DAYS | Restricted stack with daily rotation or managed equivalent. Example warning and 14 days are local defaults. Agree on retention, encrypted forwarding, access and deletion. |
| FILESYSTEM_DISK, WHATSAPP_NUMBER, YOUTUBE_CHANNEL_ID, YOUTUBE_API_KEY | Keep local data private. Confirm messaging destination and handoff text. Leave integrations unset until authorized. Restrict API keys. Review scheduled RSS or API egress before enabling cron. |

## 3. Edge and runtime

- Point the virtual host **only** at public/. Serve real assets, route other requests to public/index.php with the query intact, and permit PHP execution only for the front controller. Deny dotfiles, backup files, directory listings and private paths. Keep writable areas outside the web root. Never serve the repository root.
- Validate DNS and certificate chain, renewal alerts and a single HTTPS canonical origin. Reject unexpected hosts at the edge, normalize alternate hosts and trailing slashes, restrict origin access to trusted ingress and replace incoming forwarded headers including host, port, prefix, client IP and scheme. Verify generated canonical links, client-IP limits and secure sessions. Use [Laravel proxy and host controls](https://laravel.com/docs/13.x/requests) with the actual topology.
- Restrict staging with authentication or network policy. Add noindex at the edge for all staging responses. Bypass public caching for session HTML, X-Inertia responses, forms, availability, cookies and errors. Preserve Vary headers. Cache only fingerprinted assets long term and retain old assets through cutover. Enable compression.
- Apply consistent edge headers to static assets and errors. Review HSTS after complete HTTPS coverage. Current CSP restricts base, objects and framing. Test additional script, style, font, image, frame and connect policies in report-only mode first. Inventory the inline theme bootstrap, Inertia state, JSON-LD, dynamic styles, Google fonts, thumbnails and YouTube embeds. Use nonces or hashes where needed. Redact report URLs.
- Use an unprivileged runtime account. Code is read-only after activation. Grant only required write access to storage and bootstrap/cache, keep logs and cached configuration private, share persistent application data deliberately and keep config caches release-specific. Never grant world write. See [Laravel deployment guidance](https://laravel.com/docs/13.x/deployment).

## 4. Database and change sequence

1. Provision a separate rehearsal database. Record engine version, isolation level, timezone, collation, DDL privileges, lock budget and restore objectives. Encrypt backups, retain off-host copies and rehearse restoration into a separate database. Validate schema, counts, sample integrity and key availability. Keep restored queue consumers and outbound delivery disabled.
2. Inventory migrations with `php artisan migrate:status`. Before Phase 02 on an existing database run the following restricted aggregate. Stop on any result and have the owner resolve the collision.
~~~sql
SELECT booked_date, booked_time, COUNT(*) AS occupied
FROM consultation_bookings
WHERE status = 'accepted'
GROUP BY booked_date, booked_time
HAVING COUNT(*) > 1;
~~~
3. Rehearse migrations in order and verify unique_accepted_slot, unique nullable submission hashes, indexed notification states, dispatch counters, newsletter email uniqueness, jobs, failed_jobs, sessions, cache and cache_locks. Old leads with null delivery state must remain out of recovery. Review legacy mixed-case email duplicates separately. MySQL family generated-column DDL needs a version-specific rehearsal and may partially commit.
4. Run the database drill below. Stop on lock timeouts, unexpected conflicts, lost records, duplicate acceptances or incorrect delivery state. Obtain owner approval for scheduling rules and database choice.
5. During an approved cutover gate ingress, pause submissions and cron, drain or reconcile queued work, stop old workers gracefully and verify a fresh restorable backup. Use coordinated maintenance across nodes. If required and approved, run `php artisan migrate --force` exactly once from the candidate artifact. Do not use fresh/reset or automatic down migrations. Check schema and compatibility before switching code.
6. Inject final runtime configuration before warming caches as the runtime account. Run `php artisan config:cache`, `route:cache`, `view:cache` and `event:cache` with the same artisan prefix. Verify route and schedule lists, then atomically activate the artifact, reload FPM and start the matching workers. Confirm old processes exit. Reopen traffic gradually after smoke checks. Resume the single scheduler only when outbound tasks have approval.

### Disposable database drill

Use an isolated local server bound to loopback with a unique empty test database and test-only credentials. Ensure no DB_URL, cached config, live provider, production connection or shared queue can be reached. Verify the resolved driver and database name in each process before writes. Run normal migrations only against this disposable database. Keep the checked-in PHPUnit guard intact.

- For the SQLite baseline run `vendor/bin/phpunit --filter 'ConcurrentLeadTest|LeadReliabilityTest|InterruptedDeliveryTest'` in the isolated CI environment.
- For another engine use a separate harness with the same payloads and barriers as tests/Support/submit.php and ConcurrentLeadTest. In a disposable export replace the SQLite file check with a strict driver, loopback, randomized test-name and current-database check. Use a dedicated test bootstrap with the same mail/cache/session isolation, transaction cleanup and blocked HTTP. Use the selected engine for both queue and failed-job connections. Never point the normal suite at a deployed database.
- Freeze the application clock at 2030-01-06 00:00 local time. Start two independently booted HTTP kernels with Mail::fake, wait until both signal ready, then release together. POST the identical synthetic contact twice and repeat for general consultation on 2030-01-07 at 09:00. Require two successful responses, one row and one dispatch claim per type.
- Add a second pending email at that start. In two transactions simultaneously update different rows to accepted. Expect one commit and one unique violation. Submit two more emails to that start and require two slot_taken results with no additional records. Repeat under the selected isolation and across date boundaries.
- Roll back an outer transaction and require no lead or job. Simulate a broken queue connection, restore it and invoke recovery twice. Require one handoff. With local array transport and a failing MessageSending listener exercise three worker attempts, one failed UUID and a reconciled retry after removing the listener. Verify sent state and no sensitive exception text. Record engine, counts and timing without customer data.

## 5. Delivery and scheduler operations

Run a supervised, unprivileged worker from the current release directory. Enable restart on exit, bound memory, capture restricted logs and allow graceful shutdown beyond the longest valid job. Run the second command once per minute on one designated scheduler node. Booking notifications are queued after the lead transaction commits, with independent internal and customer delivery states; set `QUEUE_CONNECTION=database`, run all booking migrations, supervise this worker, and schedule `leads:recover` as described below so dispatch failures are retried. A persisted queue row is not evidence of delivery. Do not use synchronous transport as a substitute for a running worker.

~~~sh
php artisan queue:work database --queue=notifications,default --tries=3 --backoff=30 --timeout=60
php artisan schedule:run
~~~

Use `php artisan queue:restart` through shared cache on routine releases. Verify supervisor PIDs, release paths and draining workers. Confirm mail timeouts stay below worker timeout and worker timeout below retry_after as described in [Laravel queues](https://laravel.com/docs/13.x/queues). Confirm hourly YouTube sync and five-minute leads:recover in `php artisan schedule:list`. Recovery uses a ten-minute overlap lock and batches of 100 per type, and reports each consultation email channel separately. Monitor successful runs and backlog drain.

**Delivery is at least once.** One committed business record can generate duplicate mail after an ambiguous interruption. A sent state records a transport receipt, never inbox delivery. Investigate with restricted access to provider receipts, record IDs, queue reservation age and worker logs. Never resubmit customer forms to retry delivery.

| State or event | Operator action |
|---|---|
| pending | Check recipient, transport and queue. Correct the cause, then run `php artisan leads:recover` or wait for cron. |
| dispatching or queued beyond expected window | Check process, reserved job, failed jobs and provider. Allow expired leases to recover before intervening. Never blindly reset a handoff. |
| blocked | Three dispatch failures. After reconciling every affected record, `php artisan leads:recover --retry-blocked` resets both lead types. Require operator approval for this broad action. |
| failed | Inspect `php artisan queue:failed` privately. Reconcile provider acceptance before `php artisan queue:retry <uuid>` for the exact job. Confirm completion and resolve the alert. |
| Provider accepted but local receipt uncertain | Pause affected processing, preserve evidence and involve the delivery owner. A crash after acceptance may replay the job. No automatic resend or bulk retry. |

## 6. Verification, observability and rollback

- Verify /up and actual localized pages through the public edge. A 200 on /up verifies application boot only. Independently verify database and cache connectivity, correct artifact hashes, worker heartbeat, scheduler freshness, SMTP sink receipt and absence of debug details. Test CSRF with same-origin cookies on staging, including missing-token rejection, and verify privacy pages, both languages, mobile menu, portfolio, sitemap and unknown routes.
- Monitor TLS expiry, 5xx, 419 and 429 rates, latency, saturation, DB locks, disk space, backup age and restore evidence. Monitor `php artisan leads:recover --status`, failed-job growth, oldest queue item, missing schedules and nonterminal leads. Page the assigned operator on failed or blocked work, worker outage, missed schedules, unusual duplicates or loss of accepted bookings. Agree on thresholds and escalation targets before cutover.
- Rotate and restrict web, application, supervisor and cron logs. Do not log request bodies, session cookies, authorization headers, customer addresses, WhatsApp query strings, SMTP conversations or raw failed payloads. Protect encrypted jobs, exception records and backups. Test retention and deletion across all copies.
- On failed health, lost writes, elevated errors, misdelivery or suspected disclosure stop rollout. Pause writes and affected jobs, preserve redacted evidence and notify the assigned incident lead. Isolate the affected service and use the approved credential incident procedure where necessary.
- Reconcile writes, schema and in-flight jobs first. Switch back to the prior compatible artifact, restore its configuration and assets, warm caches and reload FPM and workers. Retain additive schema where compatible. If data recovery is required, restore to a separate instance, reconcile intervening writes and delivery receipts, verify collections and get approval before switching. Never replay restored jobs blindly. Repeat acceptance checks, document impact, notify responsible privacy contacts and record corrective actions.
