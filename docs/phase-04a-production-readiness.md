# Phase 04A | Production readiness and release engineering

15 December 2026 · ZFlow Solutions · hossam-changes

## Decision

**Conditional candidate for a controlled, non-public staging rehearsal. No production release.** The local build, regression and scoped database gates passed. No target infrastructure or release approval was supplied. Close the pre-staging gates in the [release checklist](production-release-checklist.md) before any rollout. The [deployment runbook](production-deployment-runbook.md) includes the environment matrix, database drill, worker commands and rollback procedure.

Reviewed the Phase 00 assessment, 01A incident report, 01B framework upgrade, 01C security and quality report, 02 reliability report, 03 portfolio and 03A stabilization reports. No push, merge, deployment, live database operation, real notification, network reconfiguration, credential change or external integration occurred.

## Consolidated release register

P0 blocks release to the affected environment. P1 must close before production. P2 is recommended and P3 optional. Checked evidence below is local unless a platform is named.

| Priority | Status and scope | Remaining gate and accountable role |
|---|---|---|
| P0 | Owner-dependent, before staging | Security and release leads confirm incident activity review and transcript restrictions, verify access and live branch divergence, select reviewed SHA and run hosted checks. Revocation is owner-reported. Local origin cleanup is verified. |
| P0 | Unverified, before staging | Platform owner supplies isolated hosting, test data, correct origin, HTTPS and trusted ingress, secure secret provisioning, private access, indexing block, capture-only mail and rollback owner. Verify isolation from production. |
| P0 | Unverified, production | Database owner chooses engine and version, verifies restore and rollback, accepted-slot preflight, schema, migration locking and races on the target. Local PostgreSQL and SQLite evidence is scoped. |
| P0 | Unverified, production | Delivery owner verifies supervised workers, sender and recipients, scheduler, controlled inbox delivery, alerting, retry reconciliation and outage recovery. No live mail evidence. |
| P0 | Owner-dependent, public collection | Owner and legal reviewer approve bilingual privacy notices, responsible entity, providers, WhatsApp handoff, retention, transfers and rights handling before public collection. |
| P1 | Owner-dependent | Approve service claims, contacts, attribution presentation, third-party links, neutral Dorar copy, anonymous parcel entry, consultation rules, timezone and handling of old leads. |
| P1 | Unverified | Validate FPM and real HTTPS headers, session and proxy behavior, cache exclusions, log redaction, CSP reporting, backup objectives, monitoring, escalation, staging acceptance and rollback under load. |
| P1 | Unverified | Verify actual font rendering, performance budgets, representative physical devices, keyboard and assistive technology, external destinations and production-origin SEO before indexing. Repeat live dependency audits on release SHA. |
| P2 | Recommended | Address the reported CLI plaintext storage warning in an authorized security session. Consider route-specific translation payloads beyond products, JS splitting and stricter nonce-based CSP after profiling. |
| P3 | Optional, publication hold | Additional gallery assets, social imagery, external portfolio destinations and CNC require separate permissions. They are absent and need not delay the current scope. |

**Completed locally.** The earlier Laravel upgrade, dependency fixes, pending-booking workflow, privacy routes, 18 bilingual entries and explicit portfolio resolver remain in place. Phase 04A added the technical controls and verification below. Approval of a policy or client asset cannot be inferred from passing tests.

## Runtime, security and configuration

- Clean WSL2 export from 8ec0992 with no checkout environment. Cached archives supported fresh locked Composer installs with and without dev packages, plus npm ci offline. PHP 8.5.4, Node 22.23.3, Laravel 13.46.0. Verified optimized production autoload, Vite manifest entries and files, no public/hot and successful config, route, view and event caching. The isolated production-mode kernel used debug off and disposable SQLite, with a loopback PHP test server for browser transport. It does not validate FPM capacity.
- The local template now defaults to debug off, daily warning logs, encrypted sessions, explicit HTTP-only and SameSite controls, array mail and blank notification addresses. It retains local HTTP cookies. HTTPS deployments must override secure cookies, origin, environment, cache prefix, stores and delivery transport. The application uses an explicit SMTP timeout. No real environment file was edited.
- Non-local host trust uses the exact APP_URL host. Outside local development the proxy list defaults empty. Individual IPs are configurable. A wrong Host returned 400. A kernel simulation trusted a loopback proxy and generated HTTPS canonical links, ignored forwarded protocol from an unlisted address and verified Secure, HttpOnly and Lax on the configured session cookie. Real TLS termination and edge errors require staging checks.
- Added nosniff, DENY framing, strict-origin-when-cross-origin and a limited CSP for base URI, objects and framing. Staging, health, availability and error responses receive X-Robots-Tag where middleware executes. This does not restrict script sources. Review inline bootstrap, dynamic styles, Google fonts and video hosts before tightening policy. Apply equivalent edge controls for static and early error responses.
- Public writes retain CSRF, validated input, honeypots and limits of 5 contact, 10 booking and 5 interest requests per minute per IP. Availability allows 30. Reviewed form handling, fillable fields, explicit server-set status, parameter binding, constant SQL expressions, escaped Blade and Vue output and safe JSON-LD. No new dynamic SQL or raw HTML sink was identified in reviewed paths. No external penetration testing. Worker and web exception stores can contain private data even where application logs use record IDs.
- WSL live Composer and npm audits failed with exits 100 and 1. Windows Composer against the byte-matched lock returned 0 with no advisories or abandoned packages. npm audit on the checkout returned 0 with zero findings. No dependency updates.

## Database, delivery and scheduler

Reviewed both Phase 02 migrations. The first rejects conflicting historical acceptances, then enforces one accepted date and start using a partial unique index on PostgreSQL/SQLite or a composite index with a nullable generated marker on MySQL/MariaDB. Pending requests may compete. Current 30/60 minute services fit hourly starts. Overlapping durations require another design. The second migration adds unique nullable submission hashes, indexed delivery state and an attempt counter to both lead tables. Historical nulls are excluded from replay.

Status and booking date/time indexes remain. Email uniqueness plus lowercase normalization and legacy lookup protect new newsletter signups. Historical case conflicts and collation differences require target review. Identical contact content deduplicates for ten minutes. An active booking is keyed by normalized email, date and start. Transactions persist lead and pending intent together. After-commit dispatch and a conditional claim protect against rollback and concurrent handoff.

**PostgreSQL rehearsal.** Found Windows PostgreSQL 18.1 tooling and PHP 8.4.28 with PDO pgsql. Created authenticated loopback-only disposable clusters with randomized data paths and databases, separate from the existing service. In a temporary export adapted the SQLite-only race harness to verify the temporary PostgreSQL name and driver and use independent kernels. Normal migrations passed. Identical contact and booking submissions produced one row and one claim per type. Concurrent acceptance yielded one winner and one constraint conflict. Two later submissions both received slot_taken. Race test passed 30 assertions.

The first worker run correctly stopped on its SQLite-only guard. A separate test copy targeted both database queue and failed jobs at the same isolated PostgreSQL database, checking its generated name. Reran the race and four rollback, outage, exhausted dispatch and worker retry tests. **Five tests, 67 assertions passed** using fakes and array mail. Temporary servers were stopped. The checked-in test guard requires isolated in-memory SQLite. This rehearsal exercised the unchanged Phase 02 business code, not the entire suite on PostgreSQL. MySQL and MariaDB remain untested. No target version or production isolation level has been confirmed.

**Queue semantics.** Three dispatch failures lead to blocked state. Workers use encrypted jobs, three attempts and 30-second backoff. New SQLite coverage simulated a worker abandoning a reserved job before transport. The lease prevented immediate duplicate work, scheduled recovery created no second job and the same job completed after expiry. The scheduler lists five-minute recovery with overlap protection and hourly YouTube sync. Neither task was launched against external services. Worker timeout 60 seconds is below the database retry interval of 90 seconds. Validate provider and supervisor timing under load.

Delivery is at least once. A process can stop after provider acceptance and before recording sent, or during handoff with dispatching state. Reservation expiry cannot determine whether the provider accepted a message. Reconcile provider evidence and queue state before replay. A returned transport receipt does not establish inbox delivery.

## Discoverability, browser and accessibility

Initial titles and descriptions for 22 non-portfolio URLs previously depended on Vue. Reused localized copy in server props and removed duplicate page Head blocks. Shared metadata now covers all public page types before JS and during Inertia visits. Added WebSite, AboutPage, ContactPage and WebPage JSON-LD where applicable and retained portfolio CreativeWork. No unapproved social image. Filtered listings retain noindex and unfiltered pagination uses distinct canonicals. Normalized home breadcrumbs and fragment links.

- Verified 60 unique sitemap pages, 38 portfolio URLs including 36 details. Automated initial HTML checks covered 200 responses, localized direction, titles and descriptions, canonicals, language alternatives, robots, Open Graph and headers. All 60 offline-rendered pages had a single heading, title and description and matching canonical. The final check matched 164 distinct internal path/fragment destinations to rendered targets. It did not crawl third-party links or validate every query combination.
- /up, /robots.txt and /sitemap.xml returned 200. Unknown routes and CNC returned 404. Synthetic missing-component input produced a named resolver error. In both languages, portfolio detail → contact → portfolio preserved the document and updated metadata without duplicate tags. Production checks observed no unexpected page errors or Vue warnings. Production compilation omits many diagnostics. Development warning evidence comes from Phase 03A.
- Chromium covered English desktop and Arabic mobile offline pages plus both locales in interactive navigation, search, filtering, pagination, tab controls, Escape and focus restoration. Firefox headless rendered Arabic portfolio and English contact at 390 × 844. Its short controls prompted a minimum 44 px form height. Linked validation errors and improved initial Shift+Tab containment. Final Chromium checks with encrypted file sessions verified field labels and size, first invalid focus, dialog containment and return focus. Array sessions had discarded redirect errors, demonstrating the need for persistent sessions. No valid lead was submitted to a live destination.
- Reduced-motion emulation and prior portfolio contrast samples were retained. No full contrast audit, screen reader, WebKit, physical device, external font or WCAG certification. Real gallery content remains excluded.

## Local performance sample

Automatic approval review hit a usage limit before the combined live browser performance crawl. Used a separate offline fixture replay with all network traffic disabled. Captured 60 initial HTML responses from the isolated production kernel. Chromium used built files, desktop 1366 × 850 for the following English samples, reduced motion, one load per page and a 1.2 second observation window after mount. Numbers reflect local rendering order and machine load. They exclude network, external fonts and populated live video feeds.

| Page | LCP ms | CLS | Long-task excess ms | Local requests | HTML bytes | Total body bytes | Image bytes |
|---|---:|---:|---:|---:|---:|---:|---:|
| Home | 288 | 0 | 49 | 4 | 37583 | 463567 | 0 |
| Services | 132 | 0 | 0 | 4 | 36482 | 462466 | 0 |
| Solutions | 92 | 0 | 0 | 4 | 36331 | 462315 | 0 |
| Contact | 96 | 0 | 0 | 4 | 36081 | 462065 | 0 |
| Zoho CRM | 116 | 0 | 0 | 5 | 47033 | 473781 | 764 |
| Portfolio | 108 | 0 | 0 | 4 | 36875 | 462859 | 0 |
| EduBridge | 96 | 0 | 0 | 4 | 37957 | 463941 | 0 |

Body sizes are uncompressed. Long-task excess sums time over 50 ms and is not Lighthouse TBT. No Lighthouse installation or real-user Core Web Vitals data was available. Performance, accessibility, SEO and best-practice scores remain unmeasured. Google font CSS remains external with display swap. Check request waterfalls, compression, cache hits, actual layout shifts and real content on staging.

Previously every page received all product translations. The redundant chapter group measured 27,956 English and 39,031 Arabic bytes serialized with unescaped Unicode. Non-product pages now omit it and individual products receive only their own chapter plus UI copy. No duplicated page metadata renderer remains. The eager JS bundle is still the largest local asset. Final build JS 361.96 kB (107.90 gzip), CSS 63.74 + 0.29 kB (10.40 + 0.17 gzip). These are build estimates, not observed wire transfer sizes.

## Regression and automation

| Check | Phase 03A | Phase 04A |
|---|---|---|
| PHPUnit | 86 / 2,458 | 89 / 3,808 on both WSL PHP 8.5.4 and Windows PHP 8.4.28 |
| JavaScript | 23 | 24 passed, zero skipped |
| Pint | 74 clean | 78 clean |
| Localized smoke / missing CSRF | 20 / 6 | 20 HTTP 200 and six HTTP 419 outside test bypass |
| Portfolio details / sitemap | 36 / 38 | 36 / 38 |
| Production build | passed | passed, 672 modules |
| Composer strict validation and platform | passed | passed |

Windows PHP reused matching installed packages after an offline install miss. WSL installs were clean from cache. No Linux PHP 8.4 result. Negative testing confirmed the new test bootstrap rejects a non-memory path before RefreshDatabase. No previous test assertion was removed.

No existing workflow was found. The new CI YAML was parsed locally. It uses read-only contents, no persisted checkout credentials, full action commit pins verified via the public API, no deployment and no repository secret requirements. The PHP 8.4/8.5 matrix validates locks and platform, installs dependencies, checks Pint, runs JS and PHP tests, builds assets and audits dependencies on the 8.5 leg. The hosted workflow has not run.

## Repository and implementation record

Started clean on hossam-changes at 8ec0992fc4c074dfeb8914cadbaf606ed0ee8279, 22 ahead of stored f69e19e. Fetch and push directions matched credential-free origin. WSL gh auth status succeeded but repository verification failed. No fetch or networking changes. Live divergence is unknown. Common tracked credential signatures and artifact path checks returned zero matches. Both private directories remain ignored. The original five SHA-256 checksums match.

| Commit | Scope |
|---|---|
| 89a4543 | Environment, trust boundary, security headers and SMTP timeout |
| a488281 | Metadata, localized navigation, payload reduction and HTTP tests |
| cc897a0 | Form and dialog accessibility |
| 82a6883 | CI, isolated test guard and interrupted job coverage |
| 913aee4 | Operations runbook and release checklist |

Clean at 913aee4, 27 ahead of the stored upstream. This report is the sixth local commit, bringing the stored comparison to 28 ahead. Resolve the final report SHA with `git log -1 --format=%H -- docs/phase-04a-production-readiness.md`. No subsequent phase started.

### Files changed

~~~text
.env.example
.github/workflows/ci.yml
app/Http/Controllers/PageController.php
app/Http/Middleware/HandleInertiaRequests.php
app/Http/Middleware/SecurityHeaders.php
bootstrap/app.php
config/mail.php
config/trustedproxy.php
docs/production-deployment-runbook.md
docs/production-release-checklist.md
resources/css/app.css
resources/js/Components/ContactForm.vue
resources/js/Components/Footer.vue
resources/js/Components/PageMetadata.vue
resources/js/Components/booking/BookingModal.vue
resources/js/Pages/About.vue
resources/js/Pages/Contact.vue
resources/js/Pages/Home.vue
resources/js/Pages/Privacy.vue
resources/js/Pages/Product.vue
resources/js/Pages/Resources.vue
resources/js/Pages/Services.vue
resources/js/Pages/Solutions.vue
resources/js/Pages/Zoho.vue
resources/js/contact.test.js
resources/js/data/navigation.js
tests/Feature/InterruptedDeliveryTest.php
tests/Feature/PublicPageTest.php
tests/TestCase.php
docs/phase-04a-production-readiness.md
~~~
