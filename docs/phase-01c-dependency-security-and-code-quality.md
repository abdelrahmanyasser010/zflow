# Phase 01C | Dependency security, code quality and runtime validation

15 December 2026 ? ZFlow Solutions ? `hossam-changes`

## Executive summary

**Ready for Phase 02 review.** One transitive npm patch cleared the only reported vulnerability. Both live audits returned zero findings. Pint passed all 56 files after formatting 29. PHP 8.4.28 and 8.5.4 each passed the complete PHP suite and the localized and CSRF checks. No release or Phase 02 work was performed.

## Starting point and security evidence

The initial checkout was clean at `1c5ca3d9f83b5ba7e7bc17c4c5d297aef96efce7`. The [engineering baseline](phase-00-release-assessment.md), [security closeout](phase-01a-security-remediation.md) and [Laravel upgrade](phase-01b-framework-upgrade.md) provided the comparison. Laravel stayed at 13.46.0. No project-specific Pint configuration or tracked CI runtime matrix was found.

WSL's live Composer request failed with curl error 7 (exit 100) and npm's endpoint request failed (exit 1). Those results provided no security verdict. Without changing networking, I used Windows HTTPS access to check the same lockfiles. Composer 2.10.3 ran with a temporary PHP CLI and a CA bundle, with certificate validation enabled.

| Live check | Before | Final |
|---|---|---|
| npm audit --json | 1 high, exit 1 | 0 across all severities, exit 0 |
| Composer | audit --locked returned 0 advisories, exit 0 | audit on installed packages returned 0 advisories, 0 abandoned, no filters, exit 0 |

The first temporary Composer check emitted a Git ownership warning for an ancestor outside the project. No Git trust setting was changed. Final checks used a process-only Git discovery boundary. Audits cover the registry data available at check time.

## Dependency remediation

`npm explain follow-redirects` and `npm ls follow-redirects` identified one instance through Axios 1.20.0. [GitHub advisory GHSA-mrwp-f3q8-3g9p](https://github.com/advisories/GHSA-mrwp-f3q8-3g9p) lists CVE-2026-116689 as high severity. Affected versions 1.16.0 and 1.16.1 can lose custom sensitive-header protections during cross-origin redirects. This was a dependency match. No incident involving this application was established.

| Component | Before | After |
|---|---|---|
| follow-redirects | 1.16.1 | **1.16.2**, first patched release |
| Axios | 1.20.0 | 1.20.0 |
| Inertia Vue / Vue | 3.7.1 / 3.5.43 | unchanged |
| Vite / Tailwind | 6.4.5 / 3.4.19 | unchanged |
| Laravel / PHPUnit / Pint | 13.46.0 / 12.5.48 / 1.32.4 | unchanged |

Axios permits ^1.16.0. Only the version, registry tarball location and integrity digest changed in `package-lock.json`. The downloaded tarball matched npm's SHA-512 integrity value. No override, direct dependency, forced audit fix, Composer update or manifest change was needed. A WSL `npm ci --offline` in an empty Linux checkout installed 165 packages using the verified cached artifacts. The working checkout's offline install changed one package. Both trees resolved just the patched instance. The live audits were performed separately from the offline install.

## Formatting and review

The standard Laravel preset reported 29 issues across 56 files (exit 1). `vendor/bin/pint` corrected them. `vendor/bin/pint --test` then passed all 56 (exit 0). No rules or tests were disabled. The repository files matched the formatted Linux test copy.

The review covered whitespace, braces, imports, statement boundaries and indentation. A comparison of parsed PHP with class names resolved and imports and comments excluded identified one further difference. Pint removed the unused $date capture from the booking transaction closure. The closure still uses the validated request data and service. English and Arabic translation arrays compared strictly equal to their originals. Existing migration definitions were formatted only.

### Files and commits

- `7536446` changed only `package-lock.json` for the security patch.
- `5b735e4` applied Pint to the 29 files below. No frontend source, Composer files or vendor sources were edited.
- The final documentation commit adds `docs/phase-01c-dependency-security-and-code-quality.md`. Its own hash is available from `git log -1 --format=%h -- docs/phase-01c-dependency-security-and-code-quality.md`.

```text
app/Console/Commands/SyncYoutubeVideos.php
app/Http/Controllers/BookingController.php
app/Http/Controllers/ContactController.php
app/Http/Controllers/NewsletterController.php
app/Http/Controllers/PageController.php
app/Http/Middleware/HandleInertiaRequests.php
app/Http/Middleware/SetLocale.php
app/Mail/NewContactInquiry.php
app/Models/ConsultationBooking.php
app/Models/ContactInquiry.php
app/Models/NewsletterSubscriber.php
app/Models/User.php
app/Models/YoutubeVideo.php
bootstrap/app.php
bootstrap/providers.php
config/auth.php
config/booking.php
config/mail.php
config/queue.php
database/factories/UserFactory.php
database/migrations/2025_01_01_000001_create_contact_inquiries_table.php
database/migrations/2025_01_01_000002_create_newsletter_subscribers_table.php
database/migrations/2025_01_01_000003_create_youtube_videos_table.php
database/migrations/2025_01_01_000004_create_consultation_bookings_table.php
lang/ar/site.php
lang/en/site.php
routes/console.php
tests/Feature/BookingTest.php
tests/Feature/ExampleTest.php
```

## Runtime evidence

**PHP.** The root requires ^8.4.1 and Laravel requires ^8.3. WSL had PHP 8.5.4 only. The Docker integration was unavailable and the Windows Docker engine was unreachable. For actual 8.4 execution I downloaded the [official Windows PHP build](https://windows.php.net/downloads/releases/releases.json), verified the archive SHA-256 against the published manifest and extracted PHP 8.4.28 NTS x64 into a temporary directory. No global runtime was changed. It ran the formatted source, same locked vendor tree and production assets. Both CLIs provided PDO SQLite, PDO MySQL, mbstring, DOM, XMLWriter, OpenSSL and curl. Composer platform checks passed on both. PHP parsing with TOKEN_PARSE passed 55 PHP files under app, bootstrap, config, database, lang, routes and tests on each interpreter.

**Node.** WSL Node 22.23.3 and npm 10.9.9 ran the clean build. [Node's release table](https://nodejs.org/en/about/previous-releases) lists Node 22 as LTS on the review date. This version satisfies the Vue plugin's Node ^20.19.0 or >=22.12.0 requirement and Vite's Node 22 range. Windows npm 11.16.0 provided the live audit. No global tooling was upgraded.

## Regression results

The test copies excluded the checkout environment and live database. Before migrations the harness checked the environment, SQLite in-memory connection, empty main database filename, array mail and synchronous queue. Session and cache were in memory. HTTP fakes and stray-request protection isolated external services. No real messages, live database activity or scheduled sync were initiated.

| Gate | Phase 01B | PHP 8.4.28 Windows | PHP 8.5.4 WSL |
|---|---|---|---|
| PHPUnit | 66 passed | 66 passed | 66 passed |
| Assertions | 358 | 358 | 358 |
| Reported PHP deprecations | 0 | 0 | 0 |
| EN/AR requests | 20/20 | 20/20 | 20/20 |
| CSRF rejection | 6/6 | 6/6 | 6/6 |
| Composer platform requirements | Pass | Pass | Pass |

`composer validate --strict`, `composer check-platform-reqs`, PHPUnit with warning and deprecation display, `npm test` (22 passed, zero skipped), and `npm run build` (665 modules and a generated manifest) succeeded. JavaScript totals and build module count matched Phase 01B. The Linux run also retained case-sensitive Inertia page discovery.

Each locale returned HTTP 200 and the expected document language for home, about, contact, resources, services, solutions, Zoho, CRM, Books and Creator. Outside PHPUnit's CSRF bypass, tokenless requests without same-origin proof returned 419 on contact, bookings and newsletter in each language. Tests covered lead persistence, validation, booking conflicts, rate limiting and simulated delivery failures. No browser or visual checks were performed.

## Repository status and remaining risks

The implementation tree was clean at `5b735e4`. With the documentation commit, the branch is nine ahead and zero behind the stored `origin/hossam-changes` at `f69e19e`. Live divergence was not refreshed because the repository access check did not succeed. Both remote directions matched the credential-free expected target. All five ignored portfolio files retained their original SHA-256 hashes. No public build artifacts or audit files were tracked. Diff checks and common credential signature checks found no issues. No push, merge or deployment occurred.

There are no known outstanding audit findings in this snapshot. The earlier GitHub CLI plaintext storage warning remains an operational concern. Authentication and networking were left unchanged. The 8.4 result covers Windows CLI. Linux 8.4, production database concurrency, browser rendering, proxy behavior and real delivery recovery remain outside this validation. Repeat live audits and run staging checks before release.

## Rollback

On a clean branch after reviewing subsequent work, revert `5b735e4` to undo only formatting. If a security rollback is explicitly authorized, revert `7536446` separately and reinstall from the restored lock with `npm ci`. That restores the known high vulnerability, so block release until a patched resolution passes. Repeat dependency audits, tests, build and smoke checks. No database rollback or framework downgrade is required.
