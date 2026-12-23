# ZFlow Solutions | Phase 00 release assessment

15 December 2026 · Repository `zflow-solutions/zflow` · Engineering baseline only

**Hold production release.** Revoke the exposed GitHub credential first. Laravel 11 has passed security support, the lockfiles match high-severity advisories, and live notification recovery and deployment controls lack evidence. Passing local tests cannot close these gates. This report authorizes no implementation.

## 1. Repository snapshot

Verified before writing this report using Git status, branch, log, rev-parse and tracking information.

- `D:/zflow-solutions` on `hossam-changes` at `f69e19ea7ce073d288b2b46390f60ec94029e0fc`, matching the December 13 audit. Local `origin/hossam-changes` points at `90b8a87`. Five ahead, zero behind against that stored reference. Live divergence is unknown.
- No tracked or staged edits. The pre-existing untracked `docs/portfolio-audit/` directory contained five files. I left them out of the baseline and report commit. Their contents have no inferred publication approval.
- No tracked CI workflow or pipeline definition found. External checks and branch protections are unknown. README and the October 24 release checklist document local checks, not current production evidence.
- No fetch through the exposed remote, synchronization, push, deployment, dependency changes or production access. Recheck divergence using a sanitized remote before integrating any work.

## 2. Credential incident

**Verified exposure.** Both origin directions contain embedded HTTPS authentication. I ran an unfiltered remote inspection and printed the URL and credential into the tool transcript despite the redaction requirement. This is an additional exposure beyond the historical audit. Treat the value as compromised. I did not test it or change the remote. Revocation and any unauthorized activity remain unverified.

1. The owner should [revoke the credential in GitHub](https://github.com/settings/tokens) immediately, review account and organization security events, and restrict or redact retained transcripts and previous logs where possible. Review any dependent automation before replacing access.
2. Remove user information from fetch and push configuration. Use the machine's existing GitHub CLI helper. Check only whether user information remains, suppressing all URL output. Never place a replacement in the URL.
3. Windows lacked `gh`. In WSL, `gh auth status` exited 0 and GitHub CLI helper entries exist. `gh repo view zflow-solutions/zflow --json nameWithOwner` exited 1 with network unreachable. Recheck both after revocation and restore the owner's CLI session via web login only if needed. Confirm read access, then fetch and compare histories. No assumption that CLI access survives revocation.

## 3. Runtime and dependency baseline

| Layer | Verified from CLI, manifests or locks | Operational consequence |
|---|---|---|
| WSL | PHP CLI 8.5.4, Composer 2.10.3, Node 22.23.3, npm 10.9.9 | PHP and Composer unavailable on Windows PATH. Windows Node 24.18.0 and npm 11.16.0 supplied an independent audit. |
| PHP extensions | PDO, pdo_sqlite, sqlite3, pdo_mysql, mysqli, curl, OpenSSL, mbstring, DOM, XML, SimpleXML, XMLReader/Writer, fileinfo, sodium, bcmath, zip, pcntl and OPcache present | No pdo_pgsql. Verify the chosen driver on web, worker and CI images. Local CLI cannot establish server parity. |
| PHP packages | Laravel 11.56.1, inertia-laravel 3.4.0, Tinker 2.11.1, Carbon 3.14.1 | Root PHP ^8.2 and README 8.3+ both understate the locked minimum. Symfony clock, css-selector, event-dispatcher, string, translation and dev yaml require >=8.4.1. Pint 1.32.1 needs ^8.3.0. |
| Client | Inertia Vue 3.7.1, Vue 3.5.43, Vite 6.4.5, Tailwind 3.4.19, PostCSS 8.5.28, Axios 1.20.0 | Adapter accepts Vue ^3.0.0. Plugin Vue 6.0.9 accepts Vue ^3.2.25 and Vite 6, requires Node ^20.19.0 or >=22.12.0. Laravel Vite plugin 1.3.0 accepts Vite 5/6. README's generic Node 20+ is insufficient. |

**Recommendation.** Use the newest patched PHP 8.4 release (at least 8.4.1) during transition and test PHP 8.5 on Laravel 12/13. Pin a patched Node 24 build environment and validate a clean install. Current PHP 8.5 is outside Laravel 11's published range even if platform checks pass. [Laravel support table](https://laravel.com/docs/13.x/releases#support-policy) lists security end dates of March 12, 2026 for 11, February 24, 2027 for 12 and March 17, 2028 for 13. Use 12 as a short migration step.

## 4. Staged upgrade feasibility

**Feasible by declared constraints.** No resolver run against modified requirements, installation or upgrade was performed. The following comparisons use the lockfile, official guides and published [framework](https://packagist.org/packages/laravel/framework), [Tinker](https://packagist.org/packages/laravel/tinker) and [PHPUnit](https://packagist.org/packages/phpunit/phpunit) metadata. Sample versions illustrate constraints. Choose patched versions again at implementation time.

1. **[11 to 12](https://laravel.com/docs/12.x/upgrade).** Change the framework root from `^11.31` to `^12.0`. Carbon 3.14.1 meets 12.77.0's ^3.8.4. PHPUnit 11.5.56 and Tinker 2.11.1 fit this stage. Re-resolve transitives including the PHP 8.4 polyfill requirement, accounting for packages that provide it. No Pest dependency. Local disk root is already explicitly private. No direct HasUuids or nested request merge use surfaced. Test localized route precedence, booking date boundaries and durations, request validation, media handling and database migrations.
2. **[12 to 13](https://laravel.com/docs/13.x/upgrade).** Set framework `^13.0`, align PHP with the chosen deployment floor (framework minimum ^8.3), Tinker `^2.9` to `^3.0` and PHPUnit `^11.0.1` to `^12.0`. Tinker 2.11.1 caps Illuminate at 12. Tinker 3.2.0 allows 12/13 and the locked PsySH 0.12.24. PHPUnit 12 is a guide-directed test tooling change with new coverage and Sebastian dependencies. Review XML migration and test warnings. Framework 13.46.0 requires Prompts ^0.3.25, above locked 0.3.24. Its Symfony 7.4/8 allowance permits remaining on patched 7.4 components. Re-resolve all related dependencies together.
3. **Keep compatible integrations.** inertia-laravel 3.4.0 declares Illuminate ^11.35, ^12 or ^13. Pail 1.2.7 and Sail 1.68.0 include 13. Collision 8.9.5 excludes framework <11.48 or >=14 and PHPUnit <11.5.50 or >=14. No forced Vue, Inertia, Vite or Tailwind major upgrade emerged. Test actual Inertia redirects, partial reloads, validation errors and language switches at both stages.
4. **Configuration and behavior.** Replace both legacy MySQL SSL constant references in `config/database.php` with `Pdo\Mysql::ATTR_SSL_CA` once the PHP 8.4 floor is explicit. Check request origin/CSRF handling behind the actual proxy on all three POST forms. No explicit legacy CSRF alias surfaced. Review cache class allowlisting and session JSON serialization separately, planning for session invalidation. Exercise YouTube HTTP retries under fakes, scheduler registration, throttles, queue retries and mail serialization. No direct custom queue contracts or MySQL upsert requirement surfaced.
5. **Gate each step.** In an approved follow-up, inspect Composer prohibitions and a dry-run resolution with dependencies, review the lock diff, rebuild cleanly, run both audit tools, isolated migrations and all tests, warm caches in staging, smoke-test EN/AR and roll back to a known artifact in rehearsal. Keep milestones independently reversible. Avoid shipping the intermediate version by default.

## 5. Reproducible baseline

**Isolation verified before migrations.** In WSL, `git archive HEAD | tar -x -C "$d"` exported tracked code to an empty mktemp directory. `cp -r vendor node_modules "$d/"` supplied installed dependencies. All 111 Composer names and versions matched the lock, as did direct npm versions. This did not prove a clean registry installation. No live .env, cached configuration, Git metadata, existing database or working-tree build was copied. An early readiness check exited 1 during copying, before any tests. The subsequent run waited for build completion.

For PHP tests, start with `env -i`, a minimal PATH, temporary HOME, a fresh ephemeral application key and testing environment. Set DB_CONNECTION=sqlite, DB_DATABASE=:memory:, CACHE_STORE=array, SESSION_DRIVER=array, MAIL_MAILER=array and QUEUE_CONNECTION=sync. Reviewed phpunit.xml, TestCase, feature fakes and database configuration. A bootstrapped check verified testing mode, resolved SQLite memory configuration, absent database URL, array mail and sync queue. SQLite PRAGMA database_list returned a single main database with an empty filename. The smoke harness checked this again before migration and prevented stray HTTP requests. No real messages or external notifications were sent.

| Command or check | Exit | Observed result |
|---|---:|---|
| `npm test` | 0 | 22 passed, zero failures, skips or cancellations |
| `npm run build` | 0 | Vite 6.4.5, 665 modules, manifest and bundles generated only in temporary copy, no build warnings |
| `composer check-platform-reqs` | 0 | All 18 reported platform entries succeeded |
| `vendor/bin/phpunit --testsuite Unit --display-warnings --display-deprecations` | 0 | 1 passed, 1 assertion. The only unit case is an example. |
| `vendor/bin/phpunit --testsuite Feature --display-warnings --display-deprecations` | 1 | 65 run, 59 passed, 6 failures, 299 assertions, 4 deprecations |
| `vendor/bin/pint --test` | 1 | 55 files checked, 29 style issues. No fixes applied. |
| `composer audit --locked --format=json` | 100 | WSL curl error 7 contacting Packagist and advisory endpoint. Cached data warning. No valid CLI audit result. |
| `npm audit --json` in WSL | 1 | Audit endpoint request failed, no reliable result |
| `npm.cmd audit --json` in Windows checkout | 1 | Registry returned one high advisory, see §6 |
| `php` via stdin, isolated kernel smoke harness | 0 | In-memory Artisan migrate and 20 GET requests. All returned 200. |
| `git diff --check` before report | 0 | No tracked whitespace errors |

**Baseline is red.** 60 of 66 PHP tests passed with 300 assertions across the two unmodified runs. All failures were file-existence checks in AssertableInertia. ContactTest line 47 failed for Contact, ExampleTest lines 22 and 33 for English and Arabic Home, ExampleTest line 43 for Solutions before Zoho, and ResourcesTest lines 16 and 29 for English and Arabic Resources.

**Cause confirmed.** The installed Inertia test finder defaults to `resources/js/pages`. The actual directory and app.js glob use `resources/js/Pages`. No project Inertia config overrides the default. Only in the temporary Linux export, `ln -s Pages resources/js/pages` followed by `vendor/bin/phpunit` exited 0 with 66 tests, 358 assertions and four deprecations. This diagnostic run does not replace the baseline. In the next approved phase add `config/inertia.php` with the correct `pages.paths` and preserve the adapter's other page options. Keep file checks enabled. Require 66 passing cases on a fresh case-sensitive checkout without an alias.

**Deprecations.** PHP 8.5 reports PDO::MYSQL_ATTR_SSL_CA at lines 61 and 81 of both project and vendor Laravel database configuration. Fix the project references as described in §4 and verify the framework update clears vendor notices. Never patch vendor directly.

**Raw HTML.** For each of en and ar the harness requested the locale root, about, contact, resources, services, solutions, zoho and zoho/{crm,books,creator}. Every initial head had one canonical and three hreflang links, zero titles and zero description meta tags. Vue Head declarations do not fill this gap for clients reading only the response. No browser, visual, accessibility, live integration, concurrency or infrastructure verification was performed.

**Historical comparison.** December 13 reported 20 successful requests, 22 JavaScript passes, 66 discovered PHP cases with feature execution outstanding and 29 formatting issues. This run confirms those counts and establishes Linux failures. The older checklist's 65 PHP cases, touched-file Pint pass and 19 browser checks describe an earlier run.

## 6. Advisory evidence

**npm.** The Windows registry audit reported one high issue, zero critical, moderate, low or informational. Axios 1.20.0 depends on `follow-redirects` ^1.16.0. Locked 1.16.1 falls in the reported 1.16.0–1.16.1 range for [GHSA-mrwp-f3q8-3g9p](https://github.com/advisories/GHSA-mrwp-f3q8-3g9p), concerning handling of sensitive headers across redirects. Verify Node-side use separately from the browser bundle. Resolve a patched compatible release and audit again. The checklist's three moderate findings do not describe this run.

**PHP.** A separate Windows GET to the [Packagist security advisory API](https://packagist.org/apidoc#list-security-advisories) covered 111 locked package names including development dependencies. Matching the structured affected ranges using Composer's Semver library yielded **61 matches across 12 packages** (5 high, 46 medium, 10 low). See the appendix. This comparison does not evaluate Composer policy exceptions, abandonment or application reachability.

- Three high Laravel matches concern numeric validation, JSON processing and email validation. Public forms process untrusted input and validate email. Treat these as urgent. The other high matches concern Symfony HTTP Kernel fragment handling and dev-only Symfony YAML parsing.
- Review mail transport and MIME patches before enabling delivery. Validate URL generation against the intended origin and proxy topology. Bootstrap currently trusts loopback addresses. The deployment proxy arrangement remains unknown.
- Update to supported patched releases, including development tools, rerun clean audits, and document any remaining exception with applicability, mitigation, owner and expiry. No automatic fixes or exploitation tests were run.

## 7. Portfolio architecture proposal

**Observed architecture.** `routes/web.php` restricts locale to en/ar. SetLocale sets application locale and removes that route parameter before controller dispatch. PageController checks a product allowlist in `config/products.php` (crm, books, creator). Product data also lives in Vue data modules and localized strings. HandleInertiaRequests shares locale, direction, the whole site translation tree, product slugs, booking configuration, WhatsApp and flash data. The eager Vue page resolver supplies AppLayout with Navbar, Footer, WhatsAppButton and BookingModal. LanguageSwitcher replaces just the locale prefix. The footer consumes navLinks, while desktop and mobile links are individually rendered. The sitemap loops through static paths and published product slugs.

**Recommended design, pending approval**

- Put a small, version-controlled registry in `config/portfolio.php`. Key records by stable lowercase ASCII slug with digits and single hyphens. Include publication state, category IDs, verified technology IDs, featured rank, ordered image paths and dimensions, and optional approved HTTPS URL. Keep evidence and rights approvals in restricted review records. Never expose repository credentials, client details or draft records in props.
- Keep shared UI labels in each `site.php`. Put project copy in separate locale-specific `portfolio.php` files keyed by slug, with title, summary, challenge, implemented solution, image alt text and metadata. Validate both files directly without translation fallback. Fail CI for incomplete published records, duplicate ranks, invalid taxonomy, missing media or unapproved domains.
- A PortfolioCatalog service selects published entries and returns explicit localized projections. Expose only cards and filter labels on the listing, one full entry on detail, and a bounded ordered card subset on Home. Keep galleries and project text out of globally shared props. No new database, admin panel, runtime GitHub calls or parallel client registry.
- Add `/{locale}/portfolio` and `/{locale}/portfolio/{slug}` inside the existing locale group. Unknown or unpublished slugs return 404. Use one stable query key `?category=` with allowlisted IDs and an all-project reset. Normalize invalid values to the listing. Preserve selection across language switches and history. Canonicalize filters to the base listing.
- Reuse AppLayout, Section, Container, SectionHeading, useI18n, Link, existing theme tokens and consultation CTA. Use responsive local images with intrinsic dimensions, localized captions, lazy loading below the fold and keyboard controls. Preserve RTL order and visible focus. Show external links only after approval, with safe link attributes. Hide the homepage section when empty. Describe consultation submissions as pending requests.
- Generate page-specific Blade metadata and Inertia navigation updates from one localized payload. Prevent duplicate titles, descriptions and canonical links. Include social image/URL, reciprocal en/ar and x-default. Feed the same published slug set into the sitemap. Exclude drafts, query variants and external products. Verify raw HTML and client navigation independently.

## 8. Proposed file map

Paths below are planning estimates. Brace groups enumerate individual files. Actual asset names and migration timestamps depend on approvals. No listed implementation was started.

| Work | Expected paths |
|---|---|
| Platform and CI | `composer.json`, `composer.lock`, `package-lock.json`, `config/database.php`, `README.md`, `RELEASE_CHECKLIST.md`, new `.github/workflows/ci.yml`. Review `phpunit.xml`, `bootstrap/app.php`, `config/{cache,session}.php` for conditional changes. |
| Lead reliability | `app/Http/Controllers/{BookingController,ContactController}.php`, `app/Models/{ConsultationBooking,ContactInquiry}.php`, `resources/js/Components/booking/BookingModal.vue`, new `app/Jobs/DispatchLeadNotification.php`, `app/Console/Commands/RetryLeadNotifications.php`, `routes/console.php`, proposed migrations `database/migrations/<timestamp>_add_booking_idempotency_key.php` and `database/migrations/<timestamp>_create_lead_notifications_table.php`, `tests/Feature/{BookingTest,ContactTest,LeadNotificationTest}.php`. |
| Privacy | `routes/web.php`, `app/Http/Controllers/PageController.php`, new `resources/js/Pages/Privacy.vue`, `resources/js/Components/{ContactForm,Footer,booking/BookingModal}.vue`, `lang/{en,ar}/site.php`, new `tests/Feature/PrivacyTest.php`. |
| Portfolio backend | `routes/web.php`, `app/Http/Controllers/PageController.php`, new `app/Http/Controllers/PortfolioController.php`, `app/Services/PortfolioCatalog.php`, `config/portfolio.php`, `lang/{en,ar}/portfolio.php` and approved files under `public/images/portfolio/<slug>/`. |
| Portfolio client | `resources/js/Pages/Home.vue`, new `resources/js/Pages/Portfolio/{Index,Show}.vue`, `resources/js/Components/portfolio/{ProjectCard,ProjectFilters,ProjectGallery}.vue`, `resources/js/Components/home/FeaturedProjects.vue`. |
| Discovery | `resources/js/data/navigation.js`, `resources/js/Components/{Navbar,layout/MobileMenu}.vue`, `lang/{en,ar}/site.php`, `resources/views/{app,sitemap}.blade.php`, new `app/Support/PageMetadata.php`, `resources/js/Layouts/AppLayout.vue`, `app/Http/Middleware/HandleInertiaRequests.php`, existing Head calls in `resources/js/Pages/{Home,About,Services,Solutions,Zoho,Product,Resources,Contact}.vue`. |
| Regression tests | `tests/Feature/{SitemapTest,ContentAccuracyTest,PortfolioTest,PageMetadataTest}.php`, new `tests/Unit/PortfolioCatalogTest.php` and `resources/js/portfolio.test.js`. |

## 9. Prioritized backlog and acceptance criteria

| Priority | Evidence and action | Acceptance gate |
|---|---|---|
| P0 immediate | Credential incident in §2 | Owner confirms revocation and activity review, clean remote checks succeed, helper authentication verified and tracking refreshed. |
| P0 release | Unsupported framework and advisory matches | Complete §4 in stages. Two clean installs from locks, all checks pass on supported PHP, no unresolved high/critical issues, and lower findings remediated or explicitly accepted. |
| P0 release | Test repeatability | CI rejects non-isolated database configuration before migrations, blocks external delivery, tests both locales and builds from locks. Record full Pint debt separately, prevent new violations and bring the full check to green in a dedicated change. |
| P0 release | BookingController checks only accepted conflicts under a lock. New rows are pending. No unique retry key. | Same submission replayed serially or concurrently creates one pending record and one logical notification. Distinct requests follow the approved slot policy. Test acceptance races on the chosen production database engine in isolation. Never present a pending request as confirmed. |
| P0 release | Both lead controllers save first, then queue mail. A missing recipient or dispatch exception logs a problem without a durable retry record. | Persist dispatch intent with each lead, monitor failures, retry safely and reconcile missing dispatches. Verify outage, restoration and duplicate handling under fakes, then obtain authorized staging inbox evidence and worker recovery logs. Minimize personal data in logs. |
| P0 release | No privacy route or collection notices found. Contact, booking and interest signup collect personal data. Booking can put personal details into a WhatsApp link. | Owner-approved EN/AR privacy pages and notices before submission, explicit external handoff information, retention and deletion process tested, no implied newsletter delivery. Review third-party fonts and video embeds. |
| P0 release | Production infrastructure unverified | Document domain, HTTPS, proxy trust, debug off, secret management, DB driver, backup restore, worker supervision, failed-job alerts, scheduler, cache warmup, mail authentication, monitoring and rollback rehearsal. Validate approved WhatsApp destination and opt-in video sync separately. |
| P1 before indexing | Missing initial page metadata | Every indexable URL returns one localized title, description and canonical, valid alternates and social tags before JavaScript. Client navigation stays consistent. Sitemap URLs resolve and match publication state. |
| P2 after approval | Bilingual portfolio | Rights and technology evidence signed off per record. Both locales, theme modes, desktop/mobile, keyboard, filters, history, gallery, 404, homepage ordering and sitemap tests pass. No unpublished content in payloads or assets. |

## 10. Owner decisions

- Confirm incident closure, permitted repository access and reviewer for the later upgrade. Approve runtime, database engine, CI provider, maintenance window and rollback owner.
- Decide whether competing pending requests may share a slot, what constitutes a retry, who accepts requests, and which team monitors missed notifications. Designate approved staging recipients and integration test channels.
- Approve privacy text, retention, third-party disclosures and the release domain. Assign responsibility for production evidence and remaining advisory exceptions.
- Approve portfolio scope and navigation placement, project permissions, screenshots, technology evidence, bilingual copy, categories, external destinations and featured order before publication. The reference site is future design input. No reference assets or claims were adopted.

## Appendix | Locked PHP advisory matches

Registry titles and severities from the structured Packagist response. Entries reflect package versions, including development tools. They do not establish exploitability.

| Package and version | Advisory | Severity | Registry title |
|---|---|---|---|
| guzzlehttp/guzzle 7.15.5 | PKSA-3vmw-783p-b41f | low | Response header lines misread as separate headers in guzzlehttp/guzzle |
| guzzlehttp/guzzle 7.15.5 | PKSA-qbjw-g7cw-56zd | low | Proxy credentials disclosed to tunneled origins by the stream handler in guzzlehttp/guzzle |
| guzzlehttp/guzzle 7.15.5 | PKSA-3rbx-zm6m-g9fw | medium | Malformed proxy URL can silently bypass the configured proxy in guzzlehttp/guzzle |
| guzzlehttp/guzzle 7.15.5 | PKSA-ts7w-qjfc-3p2g | medium | Malformed bracketed host can bypass host-based checks in guzzlehttp/guzzle |
| guzzlehttp/guzzle 7.15.5 | PKSA-w3q2-571g-f8mk | low | URI fragments disclosed in stream handler request targets in guzzlehttp/guzzle |
| guzzlehttp/psr7 2.13.1 | PKSA-hrz5-55gq-w5ft | medium | Host Confusion via Incomplete Bracketed Host Validation in guzzlehttp/psr7 |
| laravel/framework v11.56.1 | PKSA-t3j2-z489-s8s7 | medium | Operator injection in the two-argument form of whereRelation(), wherePivot() and whereNot() |
| laravel/framework v11.56.1 | PKSA-3hwq-8887-7jyg | medium | TrustProxies accepts non-path X-Forwarded-Prefix values, allowing generated URLs and password reset links to point to another host |
| laravel/framework v11.56.1 | PKSA-5dj2-fd25-jhbd | medium | Memory exhaustion in validation message formatting via placeholders in wildcard array keys |
| laravel/framework v11.56.1 | PKSA-wc5q-4dzj-9kcd | medium | Unvalidated X-Forwarded-Prefix from trusted proxies allows URL injection into generated URLs and password-reset mail |
| laravel/framework v11.56.1 | PKSA-xdzw-wz88-g4fr | medium | Unescaped Vite asset tag attributes with trusted X-Forwarded-Prefix allow HTML injection in framework |
| laravel/framework v11.56.1 | PKSA-h3t8-9js4-fnmt | medium | Open redirect bypass in RedirectResponse::enforceSameOrigin() via backslash URL parser mismatch |
| laravel/framework v11.56.1 | PKSA-8xww-thk8-8pd2 | medium | Distinct validation rule bypass with invalid UTF-8 array keys |
| laravel/framework v11.56.1 | PKSA-72qz-99bg-gc1h | medium | Denial of Service using the `distinct` validation rule |
| laravel/framework v11.56.1 | PKSA-9k58-88tz-n56v | medium | Input validation bypass using `distinct` empty keys |
| laravel/framework v11.56.1 | PKSA-7567-ypy7-f3yn | high | Numeric validation can exhaust resources via extreme exponent input |
| laravel/framework v11.56.1 | PKSA-sgm8-1xcp-bj7c | low | Cross-Origin Auth Token Leakage Through Broadcasting JSONP Callback |
| laravel/framework v11.56.1 | PKSA-ckqv-7yzv-gvdp | medium | Sanctum guard can resolve the lowest-ID user when evaluated inside an eager-loaded Eloquent relation definition |
| laravel/framework v11.56.1 | PKSA-sr9t-nhyt-2gqs | medium | Fluent Rule::exists() and Rule::unique() where() values can be interpreted as reserved predicates instead of literal values |
| laravel/framework v11.56.1 | PKSA-16fm-tg19-kz9f | medium | Quadratic regex backtracking in the decimal validation rule can cause denial of service |
| laravel/framework v11.56.1 | PKSA-4zx3-v5y3-4kd2 | medium | File validation bypass via empty input field colliding with an upload in Request::all() |
| laravel/framework v11.56.1 | PKSA-c3qv-pyjx-rn63 | medium | XSS via unescaped Stringable values in Blade component attribute bag |
| laravel/framework v11.56.1 | PKSA-zqv1-wb2k-m778 | medium | Unbounded $ref chain resolution in Illuminate\JsonSchema\Deserializer allows denial of service |
| laravel/framework v11.56.1 | PKSA-nrwf-drgv-dtyn | medium | Validation exists rule can be bypassed with integer or boolean input on MySQL/MariaDB |
| laravel/framework v11.56.1 | PKSA-3x2y-3rbt-8qtd | medium | Unescaped bound attributes on Blade dynamic components that resolve to class-based components |
| laravel/framework v11.56.1 | PKSA-zz6c-99qn-3hnd | low | Markdown secured encoding bypassed when Blade views are cached |
| laravel/framework v11.56.1 | PKSA-2jm5-zg8t-gmsk | medium | IP Spoofing via Host Header in TrustProxies Middleware Forge/Vapor Auto-Detection |
| laravel/framework v11.56.1 | PKSA-qvhs-ry2j-51w5 | medium | Eloquent mass-assignment guard bypass via attribute-name normalization mismatch |
| laravel/framework v11.56.1 | PKSA-nbbk-znnv-3y2b | medium | Empty array key validation bypass |
| laravel/framework v11.56.1 | PKSA-ttj4-387d-f4dg | medium | Temporary signed URL expiration bypass |
| laravel/framework v11.56.1 | PKSA-z7tc-rpn4-1cc2 | medium | Temporary signed URL expiration bypass via unencoded numeric-keyed route parameters |
| laravel/framework v11.56.1 | PKSA-6gnv-zb3x-x4nv | medium | Nested sometimes validation rules skipped when value is __missing__ |
| laravel/framework v11.56.1 | PKSA-xggw-63vc-6cjz | medium | Denial of service in email validation via oversized Unicode domains |
| laravel/framework v11.56.1 | PKSA-yxbx-3c9s-cjt9 | low | Task Output Injection - Concurrency Process |
| laravel/framework v11.56.1 | PKSA-273f-gxck-7gpy | high | Denial of service via crafted JSON request body |
| laravel/framework v11.56.1 | PKSA-d5tc-s1qs-h781 | low | XSS in Debug Page Information |
| laravel/framework v11.56.1 | PKSA-7fhc-d1t3-wccc | medium | `in` / `Rule::in` validation rule bypass via loose comparison |
| laravel/framework v11.56.1 | PKSA-4wqj-2k6d-zyg3 | medium | Storage Signed URL Mode Confusion |
| laravel/framework v11.56.1 | PKSA-gzfy-jkc7-87gz | medium | SQL Injection in Laravel PostgreSQL Query Grammar |
| laravel/framework v11.56.1 | PKSA-m5cs-t1y6-qpcs | medium | Temporary Signed URL Path Confusion |
| laravel/framework v11.56.1 | PKSA-mdq4-51ck-6kdq | high | Laravel CRLF injection in default email rule |
| league/commonmark 2.10.3 | PKSA-2bmm-q557-5vc9 | medium | Inefficient regular expressions allow denial of service, especially with PCRE JIT disabled |
| league/commonmark 2.10.3 | PKSA-m1cp-gj4q-vmzp | low | `max_delimiters_per_line` undercounted long delimiter runs |
| league/commonmark 2.10.3 | PKSA-r8hh-2rbv-9n38 | medium | Excessive backtracking in AttributesExtension attribute list parsing |
| nesbot/carbon 3.14.1 | PKSA-f7y1-63y2-26n7 | medium | isoFormat() and translatedFormat() take quadratic time in the length of the format string |
| nesbot/carbon 3.14.1 | PKSA-4m8w-st5d-6d84 | medium | CarbonInterval::fromString() takes quadratic time in the number of parts (CPU exhaustion from a long duration string) |
| symfony/http-foundation v7.4.19 | PKSA-nxjs-s6hn-vb6m | medium | The "private_ranges" Trusted Proxies Shortcut Trusts Clients Presenting an IPv4-Mapped, 6to4, Teredo or NAT64 Address as Reverse Proxies |
| symfony/http-foundation v7.4.19 | PKSA-7b9s-mkdg-qfhs | medium | CVE-2026-133748: NoPrivateNetworkHttpClient With Custom Subnets Lets IPv4-Mapped Addresses Through |
| symfony/http-foundation v7.4.19 | PKSA-qgp8-6q73-5w6n | medium | CVE-2026-135802: Generated URLs Can Point to a Host Chosen by the Client |
| symfony/http-foundation v7.4.19 | PKSA-mfk7-7n9q-vfyt | low | CVE-2026-135801: Path Rules Enforced in Front of PHP Can Be Bypassed by Appending the Path to the Script Name |
| symfony/http-foundation v7.4.19 | PKSA-24ph-xkrh-y79j | medium | CVE-2026-118514: HEAD Requests Bypass the methods Option of security.access_control Rules and Firewalls: Incomplete Fix for CVE-2026-45075 |
| symfony/http-kernel v7.4.19 | PKSA-k1tg-4k6j-w4xf | high | CVE-2026-133743: Inline Fragments Let Untrusted Forwarded Headers Change the URLs of asset() and absolute_url(): Incomplete Fix for CVE-2026-123339 |
| symfony/http-kernel v7.4.19 | PKSA-3gxv-7xhq-mgmz | low | Inline Fragments Let Untrusted Forwarded Headers Set the Host, Scheme and Port of the URLs Generated for the Main Request |
| symfony/mailer v7.4.19 | PKSA-vqxj-j8fm-1q3k | medium | CVE-2026-133751: Mailer's require_tls Can Be Bypassed by a Man in the Middle |
| symfony/mailer v7.4.19 | PKSA-9r8k-3vgs-8f3v | medium | CVE-2026-133755: Mailer Trusts Replies That a Man in the Middle Injects Right After STARTTLS |
| symfony/mime v7.4.19 | PKSA-wtxr-p26d-nn42 | medium | CVE-2026-45070: Email Header Injection via Non-Token Characters in Mime Parameter Names |
| symfony/routing v7.4.18 | PKSA-pbtx-4qgh-mmkh | medium | CVE-2026-133746: UrlGenerator Can Still Generate URLs to Another Host: Incomplete Fix for CVE-2026-45065 |
| symfony/routing v7.4.18 | PKSA-2vy6-qchn-f13r | medium | CVE-2026-133754: UrlGenerator Lets Host Placeholder Values Send Generated URLs to Another Host |
| symfony/routing v7.4.18 | PKSA-y8c5-1b7f-r1gj | medium | CVE-2026-118516: Host Placeholders Can Match the Start of the Path in Compiled URL Matchers, Bypassing Path-Based Access Control |
| laravel/pint v1.32.1 | PKSA-dsy9-9bhh-pkx6 | medium | Arbitrary file write outside the project |
| symfony/yaml v8.1.6 | PKSA-nktx-f1n1-b4yd | high | Exponential and Quadratic Parse Times in the YAML Parser Let a Single Document Hold a Process |
