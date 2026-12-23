# Phase 01B | Laravel upgrade implementation

15 December 2026 ? Ubuntu WSL2 ? `hossam-changes`

## Executive summary

**Laravel 13.46.0 passed the local upgrade gates.** The Linux Inertia failure was corrected before the first framework change. Laravel 12.77.0 passed independently before work on 13 began. A second, clean installation from the final lockfile reproduced all 66 PHP passes. Composer reports zero known advisories. One high npm advisory and 29 existing formatting issues remain. Ready for Phase 01C review. Production approval is still pending.

## Security closeout and repository

The [Phase 01A closeout](phase-01a-security-remediation.md) records the original network failure and successful recheck. Both Git addresses matched the expected credential-free target. WSL GitHub CLI status, identity, repository access and `git fetch origin` succeeded. The tracked signature scan found no common credential patterns, with only the example environment file tracked among environment files. Pattern checks cannot prove absence of confidential data. The owner-reported plaintext CLI storage warning remains a local security concern. No authentication or networking changes were made.

Starting HEAD was `fe46605`, one ahead of fetched `origin/hossam-changes` at `f69e19e`, zero behind. The existing ignore rule and remediation document were committed separately. All five internal documents stayed ignored and untracked. No portfolio work, deployment, merge or push occurred.

## Versions and compatibility

| Package | Starting lock | Laravel 12 gate | Final lock |
|---|---|---|---|
| laravel/framework | 11.56.1 | 12.77.0 | 13.46.0 |
| laravel/tinker | 2.11.1 | 2.11.1 | 3.2.0 |
| phpunit/phpunit | 11.5.56 | 11.5.58 | 12.5.48 |
| laravel/prompts | 0.3.24 | 0.3.29 | 0.3.29 |
| inertiajs/inertia-laravel | 3.4.0 | 3.8.0 | 3.8.0 |
| laravel/pail | 1.2.7 | 1.3.0 | 1.3.0 |
| laravel/pint | 1.32.1 | 1.32.4 | 1.32.4 |
| laravel/sail | 1.68.0 | 1.72.0 | 1.72.0 |
| nunomaduro/collision | 8.9.5 | 8.9.6 | 8.9.6 |
| nesbot/carbon | 3.14.1 | 3.15.2 | 3.15.2 |
| guzzlehttp/guzzle | 7.15.5 | 7.18.0 | 8.7.0 |
| symfony/console, http-foundation, mailer | 7.4.19 | 7.4.26 | 8.2.1 |
| league/commonmark | 2.10.3 | 2.10.12 | 2.10.12 |

Faker 1.24.1 and Mockery 1.6.15 remained unchanged. Frontend manifests and lockfile stayed unchanged, including Vue 3.5.43, Inertia Vue 3.7.1, Tailwind 3.4.19 and Vite 6.4.5.

**PHP runtime.** Tested on PHP 8.5.4, Composer 2.10.3, Node 22.23.3 and npm 10.9.9. Raised the root PHP constraint from ^8.2 to ^8.4.1 to reflect locked Symfony requirements and the namespaced MySQL constant. The [Laravel 13 guide](https://laravel.com/docs/13.x/upgrade) requires at least 8.3 for the framework itself. Both upgraded locks returned no blockers for `composer prohibits php 8.4.1 --locked`. Only PHP 8.5 was installed. Execute under patched PHP 8.4 in CI before claiming runtime parity.

## Implementation and change review

1. **Inertia.** The adapter merges top-level options. Added the full pages configuration with its original extensions and runtime default, matching the actual esources/js/Pages` casing used by app.js. Explicitly retained testing file checks. The isolated preflight required checks enabled and no lowercase directory. No symlink or test modification.
2. **[Laravel 12](https://laravel.com/docs/12.x/upgrade).** Changed the framework to ^12.0, retained PHPUnit 11 and Carbon 3, and modernized the two MySQL/MariaDB SSL constants. Composer resolved 2 installs and 57 updates. No app-specific UUID trait, nested request merge, custom database constructor, password token repository, SVG upload or concurrency mapping change was needed. The local filesystem root is explicit. Regression tests covered request handling, routing and scheduling boundaries.
3. **Laravel 13.** Changed framework to ^13.0, Tinker to ^3.0 and PHPUnit to ^12.0. Composer resolved 3 installs, 40 updates and 5 removals. Tinker 3.2 supports Illuminate 12/13. Inertia Laravel 3.8 supports ^11.35, ^12 and ^13. Prompts 0.3.29 satisfies ^0.3.25 without a direct pin. PHPUnit accepted the existing XML. No Boost or Pest dependency.
4. **Security and state.** Retained default web request forgery middleware and origin checks. No alias or exception changes were necessary. Preserved cookie names, cache prefix and PHP session serialization to avoid invalidating active sessions. Set cache serializable_classes to false following the guide. No application object-cache use surfaced. Check any deployment-specific cache consumers before rollout.
5. **Business logic.** No custom queue contract, queue event listener, authentication contract, authorization policy, joined ordered delete or MySQL upsert required an adaptation. Existing exception handling, trusted loopback proxies, throttles, locale middleware, form validation, pending booking semantics and queued mail remain in place. HTTP retry tests used fakes. Both upgraded versions listed 17 route entries and the hourly YouTube sync schedule. No scheduled sync was executed.

## Validation and regression comparison

Tests ran on the WSL Linux filesystem, starting from an archive of the tracked code with clean dependencies. Each stage used its own resolved code and lock. The runner started with a cleared environment, ephemeral application key, no checkout environment file, array session/cache/mail and synchronous queue. Before migrations it checked the testing environment, SQLite driver and an empty SQLite main filename for the in-memory database. The smoke harness blocked stray HTTP requests. No real deliveries, production database access or external business integrations were used.

| Check | [Phase 00](phase-00-release-assessment.md) | Laravel 12 | Laravel 13 |
|---|---|---|---|
| PHP suite | 60/66 passed, 6 Linux lookup failures | 66/66, 358 assertions | 66/66, 358 assertions |
| PHP deprecations | 4 | 0 | 0 |
| JavaScript | 22/22 | 22/22 | 22/22 |
| Production build | 665 modules | 665 | 665 |
| EN/AR kernel GET checks | 20/20 | 20/20 | 20/20 |
| Platform checks | 18 passed | 18 passed | 18 passed |
| PHP advisories | 61 range matches via fallback API | Live audit clean | Live audit clean |
| npm | 1 high | 1 high | 1 high |
| Full Pint | 29 issues / 55 files | Deferred to final check | 29 issues / 56 files |

- Before upgrading, `vendor/bin/phpunit` on Laravel 11 with the permanent fix exited 0 with 66 tests, 358 assertions and four PDO deprecations. The original failing baseline was never used as a pass.
- At each upgrade, `composer update --no-interaction --no-scripts --prefer-dist`, `composer validate --strict`, `composer check-platform-reqs`, `composer audit --locked`, `vendor/bin/phpunit --display-warnings --display-deprecations`, `npm test`, `npm run build`, `php artisan route:list --json`, `php artisan schedule:list` and the isolated PHP kernel harness succeeded. The update avoided unrelated asset publication. A clean final `composer install --no-interaction --prefer-dist` with normal scripts also succeeded in isolation. No platform or advisory protection was disabled.
- Smoke checks asserted HTTP 200 and correct HTML language for the root, about, contact, resources, services, solutions, Zoho and three product pages per locale. Clean-install route and view caching succeeded and the 20 checks passed again. Configuration caching succeeded separately.
- A separate final local-mode kernel check outside PHPUnit used memory SQLite, array mail and blocked HTTP. All six tokenless POSTs without same-origin proof to contact, bookings and newsletter across en/ar returned 419. The suite separately covered Inertia assertions, valid lead persistence, invalid requests, rate limits, honeypots, pending requests, conflicts, notification failures and localized redirect construction.
- Final `vendor/bin/pint --test` exited 1. After applying Pint only to the changed database configuration import, the three changed PHP files passed together (exit 0). The full issue count matches baseline. No unrelated formatting sweep.
- Browser rendering, real inbox delivery, proxy behavior under live HTTPS, production worker recovery, MySQL/PostgreSQL concurrency and live integrations remain unverified. No visual or business copy changes were made.

## Security findings for Phase 01C

- **High, open.** `npm audit --json` exited 1. Axios 1.20.0 resolves to follow-redirects 1.16.1, affected by [GHSA-mrwp-f3q8-3g9p](https://github.com/advisories/GHSA-mrwp-f3q8-3g9p). The issue involves sensitive headers across redirects. npm reports a fix available. Prioritize a reviewed compatible lockfile update outside the affected 1.16.0?1.16.1 range, verify Node-side usage, rerun the audit, tests and production build. No frontend dependency was changed.
- **PHP dependency findings cleared in this snapshot.** Live Composer results contained no advisories, abandoned packages or filters. The Phase 00 number was a separate version-range comparison. Repeat live checks on the release artifact.
- **Other release work.** Review local credential storage, the pre-existing formatting backlog, operational recovery, booking idempotency, collection notices and initial HTML metadata separately. This phase provides no production clearance.

## Local commits and file inventory

| Commit | Files and reason |
|---|---|
| `e68757a` | `.gitignore` protects the audit directory. `docs/phase-01a-security-remediation.md` records remediation and verified access. |
| `6797b8c` | `config/inertia.php` fixes Linux page discovery. |
| `02cf9b1` | `composer.json` and `composer.lock` establish Laravel 12 and the PHP floor. `config/database.php` resolves the PDO notices. |
| `62c5d9a` | `composer.json` and `composer.lock` establish the Laravel 13 toolchain. `config/cache.php` restricts deserialization. `config/database.php` uses the Pint-compliant import. EADME.md` updates runtime prerequisites. |
| Documentation commit at HEAD | `docs/phase-01b-framework-upgrade.md` contains this implementation record. Retrieve its hash with `git log -1 --format=%h -- docs/phase-01b-framework-upgrade.md`. |

The checkout's ignored vendor tree was installed from the final lock using Composer with scripts suppressed. Package discovery ran separately with the checkout environment file excluded. The installed runtime reported 13.46.0. Strict validation and platform checks passed again. Composer files and all three PHP configuration files matched the tested copy byte for byte. No manual vendor edits.

**Final Git state.** The implementation tree was clean at `62c5d9a`, five ahead and zero behind the fetched reference. Including this report commit, `hossam-changes` is six ahead and zero behind that reference. No intended unstaged or staged changes remain.

## Rollback and readiness

If rollback is authorized, preserve local edits and check for later dependent commits first. On a clean working tree, use `git revert 62c5d9a` to restore the validated Laravel 12 milestone. For an emergency return to Laravel 11, revert `02cf9b1` next. Retain the separate security and Inertia fixes. Laravel 11 is unsupported and unsuitable for release.

After either rollback, install from the restored lock with `composer install` in an isolated environment, regenerate package discovery and application caches, rebuild assets and repeat the validation gates before considering a runtime switch. No schema changes were introduced. No database rollback is needed.

**Proceed to Phase 01C only with approval.** The framework upgrade is complete. Address the npm finding before release and verify deployment-specific behavior separately.
