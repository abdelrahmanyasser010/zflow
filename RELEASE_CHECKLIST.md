# ZFlow Solutions — Release Checklist

**Version:** 1.0.0
**Branch:** `hossam-changes`
**Target:** Production Release
**Last Updated:** 2026-10-24 — final release gate (code + local browser verification complete; production configuration left to the owner)

---

## How to Read This Checklist

Legend used throughout:

- [x] **Verified** — proven by an automated test, the production build, or a real browser run in the local environment.
- [ ] **Owner action** — requires production credentials/infrastructure or a human decision; not verifiable from the repository.
- [ ] **Not verified** — no objective proof available yet; do not treat as done.

Production validation has **not** been performed: there is no live deployment, real SMTP account, real WhatsApp number or YouTube key in this environment. Every browser result below was produced in a local Chromium run against the branch build.

---

## Release Gate Verification (this branch)

| Gate | Result | Evidence |
|---|---|---|
| `php artisan test` | ✅ 65 cases / 358 assertions, 0 failures | PHPUnit (PHP 8.5 prints an upstream `PDO::MYSQL_ATTR_SSL_CA` deprecation on every case; not a failure) |
| `npm test` | ✅ 22 passed / 0 failed | Node test runner |
| `npm run build` | ✅ 665 modules transformed, manifest written | Vite 6.4.5 |
| `php artisan route:list` | ✅ 18 routes registered | Laravel |
| `php artisan schedule:list` | ✅ `youtube:sync` hourly | Laravel |
| `./vendor/bin/pint --test` (touched files) | ✅ clean | Pint |
| `git diff --check` | ✅ clean | Git |
| Browser suite (Playwright + Chromium) | ✅ **19 / 19 passed** | EN + AR, desktop 1440×900 and mobile 390×844, light + dark |
| Internal link crawl | ✅ 22 unique internal paths, 0 broken | Playwright request crawl over EN/AR pages |
| `npm audit` | 🟡 3 moderate advisories remaining | Build-time only (Tailwind 3 → postcss chain); fixed advisories require a Tailwind 4 major |

---

## Pre-Release Checklist

### Infrastructure & Configuration — Owner Action

- [ ] **Domain & SSL**
  - [ ] Production domain configured (`zflow-solutions.com`)
  - [ ] SSL certificate installed (Let's Encrypt or paid)
  - [ ] HSTS enabled
  - [ ] HTTP → HTTPS redirect configured

- [ ] **Environment Configuration**
  - [ ] `APP_ENV=production`
  - [ ] `APP_DEBUG=false`
  - [ ] `APP_URL` set to production domain
  - [ ] `APP_TIMEZONE=Africa/Cairo` (or target timezone)
  - [ ] `APP_LOCALE=en`, `APP_FALLBACK_LOCALE=en`

- [ ] **Database**
  - [ ] Production database created (PostgreSQL/MySQL)
  - [ ] `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` set
  - [ ] `php artisan migrate --force` executed
  - [ ] Database backups configured (daily automated backups)

- [ ] **Queue & Scheduler**
  - [ ] Queue worker running: `php artisan queue:work`
  - [ ] Scheduler cron installed: `* * * * * php artisan schedule:run`
  - [ ] Queue connection configured (`QUEUE_CONNECTION=database` or `redis`)
  - [ ] Failed job monitoring configured

- [ ] **Email & Notifications**
  - [ ] SMTP credentials configured (`MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`)
  - [ ] `MAIL_FROM_ADDRESS` and `MAIL_FROM_NAME` set
  - [ ] `ZFLOW_LEADS_EMAIL` configured for lead notifications
  - [ ] Test email sent and received
  - [ ] Booking notification emails render correctly (EN/AR) — rendering verified locally by automated test; real inbox delivery not verified

- [ ] **WhatsApp Integration**
  - [ ] `WHATSAPP_NUMBER` set in E.164 format (e.g., `201000000000`)
  - [ ] Booking → WhatsApp redirect works — redirect and message interpolation verified locally with a test number; real number not verified
  - [ ] Pre-filled message contains the actual name/service/date/time — verified locally (encoded message checked)
  - [ ] Arabic/English messages render correctly — verified locally in both locales

- [ ] **WhatsApp Business Account**
  - [ ] Verified Business Account (if applicable)
  - [ ] Message templates approved (if using templates)

- [ ] **Email/SMTP**
  - [ ] SMTP credentials valid
  - [ ] SPF/DKIM/DMARC configured for domain
  - [ ] Test email delivered to inbox (not spam)

- [ ] **YouTube Integration**
  - [ ] `YOUTUBE_API_KEY` configured (optional)
  - [ ] `YOUTUBE_CHANNEL_ID` or `YOUTUBE_HANDLE` set
  - [ ] Test sync: `php artisan youtube:sync` — command registered and covered by automated tests; live sync not verified

- [ ] **Caching & Optimization**
  - [ ] `php artisan config:cache`
  - [ ] `php artisan route:cache`
  - [ ] `php artisan view:cache`
  - [ ] `php artisan optimize`

- [ ] **Assets**
  - [x] `npm run build` completed successfully
  - [ ] Assets served from CDN (if applicable)
  - [x] Vite manifest generated (`public/build/manifest.json`)

- [ ] **SSL & Security**
  - [ ] SSL certificate valid (check expiry)
  - [ ] HSTS header present
  - [ ] CSP headers configured (if applicable)
  - [ ] Security headers: `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`

- [ ] **Analytics & Monitoring**
  - [ ] Google Analytics / Matomo configured (optional)
  - [ ] Error tracking (Sentry, Flare, etc.) configured
  - [ ] Uptime monitoring (UptimeRobot, Pingdom, etc.) configured

- [ ] **Credential hygiene (owner action)**
  - [ ] Rotate the GitHub token embedded in the local `origin` remote URL
  - [ ] Replace `origin` with a credential-free URL (`https://github.com/zflow-solutions/zflow.git`) and rely on the Git credential helper

---

## Post-Deployment Verification

### Functional Tests (verified locally in a real browser unless marked)

- [x] **Homepage** (`/en`, `/ar`)
  - [x] Hero loads with three pillars (renders in both locales, desktop + mobile)
  - [x] CTAs work (booking modal completes; internal CTA targets resolve — link crawl)
  - [x] Trust bar displays with distinct, non-duplicated headings
  - [x] Language switcher works (EN ↔ AR, `dir=rtl` confirmed)
  - [x] Dark/Light mode toggle works and persists (`localStorage=theme=dark`)

- [x] **Services Page** (`/en/services`, `/ar/services`)
  - [x] Three pillars render (Zoho & ERP, Software Engineering, IT Services)
  - [ ] Service cards expand/collapse — not exercised in the browser script
  - [x] "Explore all services" CTA resolves to the services page with an accurate label

- [x] **Solutions Page** (`/en/solutions`, `/ar/solutions`)
  - [x] Business challenge cards render (card set from configuration/code review)
  - [x] Service pillars CTA section displays
  - [x] "Explore all services" CTA links to `/services` (label corrected)

- [x] **About Page** (`/en/about`, `/ar/about`)
  - [x] Hero, Mission, Approach sections render
  - [x] Capabilities with links to Services page
  - [x] How We Work timeline renders
  - [x] Why ZFlow trust signals render with no unverified claims (copy accuracy covered by automated test)
  - [x] Zoho Relationship statement present and non-certification-like

- [x] **Booking Modal**
  - [x] Opens from CTA triggers; focus moves into `role="dialog"`
  - [x] 3-step flow: Service → Schedule → Details
  - [x] Slot validation (availability window, lead time, closed days — automated tests)
  - [x] Form validation (name, email required — client and server messages shown)
  - [x] WhatsApp redirect on success (deep link `https://wa.me/…` with encoded message intercepted and checked)
  - [x] Success state shows pending confirmation (not a confirmed appointment)
  - [x] Escape closes the modal and restores focus to the trigger
  - [x] Arabic RTL layout works

- [x] **Contact Page** (`/en/contact`, `/ar/contact`)
  - [x] General inquiry form works (inquiry stored and success flash shown)
  - [x] Discovery call booking works (booking modal reachable from the page)
  - [x] Form validation (name, email required)
  - [x] Success message displays
  - [x] WhatsApp direct link works (3 valid `wa.me` links; graceful fallback when unconfigured)

- [x] **Resources Page** (`/en/resources`, `/ar/resources`)
  - [x] Page renders in both locales
  - [x] Empty state shows educational content (no videos configured locally)
  - [ ] Live YouTube feed and channel link — requires `YOUTUBE_API_KEY`

- [x] **Zoho Catalog** (`/zoho`, `/zoho/{slug}`)
  - [x] Product detail pages resolve (crm, books, creator) and unpublished slugs return 404
  - [x] Unpublished products route to the catalog with an official-site link (code review)
  - [x] Bundles section renders
  - [x] "Explore all Zoho products" CTA works

- [x] **Language Switching**
  - [x] EN ↔ AR switcher in navbar
  - [x] RTL layout for Arabic
  - [x] All text translates correctly (no raw translation keys observed in either locale)
  - [x] Date/time formats localized

- [x] **Theme Toggle**
  - [x] Light/Dark toggle in navbar
  - [x] Persists in localStorage
  - [x] Respects `prefers-color-scheme`

- [x] **Mobile Menu**
  - [x] Hamburger opens/closes
  - [x] Solutions accordion (Services/Products tabs)
  - [x] Category selector accordion
  - [x] Escape closes the menu and restores focus to the hamburger
  - [x] Touch-friendly targets (mobile 390×844 sweep, no horizontal overflow)

- [x] **CTA Buttons**
  - [x] Hero, navbar, CTA banner and footer consultation CTAs open the booking flow
  - [x] Services and Solutions "Explore all services" CTAs resolve (link crawl)

### Automated Checks

- [x] `php artisan test` — 65 cases / 358 assertions, 0 failures (65 deprecation notices from upstream `PDO::MYSQL_ATTR_SSL_CA` on PHP 8.5)
- [x] `npm test` — 22 passed / 0 failed
- [x] `npm run build` — 665 modules, no errors
- [x] `php artisan route:list` — 18 routes registered
- [x] `php artisan schedule:list` — `youtube:sync` hourly
- [x] `./vendor/bin/pint --test` — clean on all touched files
- [x] `git diff --check` — clean
- [ ] `php artisan queue:work --once` — requires a production queue connection

### Accessibility Spot-Check

- [x] Keyboard focus moves into and out of the booking dialog; Escape restores the trigger focus
- [x] Arrow-key navigation in the Solutions tablists (roving focus), inert outside the tablist
- [x] Escape closes the mobile menu and restores focus
- [x] ARIA roles/relations for tabs, panels and the dialog (automated source assertions)
- [x] Arabic RTL layout correct in both locales
- [ ] Focus visible on every interactive element — not exhaustively audited
- [ ] Color contrast (WCAG AA) — no formal audit performed; no accessibility certification is claimed
- [ ] `prefers-reduced-motion` respected — code review only

---

## Go/No-Go Decision

| Criteria | Status | Notes |
|----------|--------|-------|
| Build passes | ✅ | `npm run build` — 665 modules |
| Automated tests pass | ✅ | 65 PHPUnit cases / 358 assertions, 22 Node tests, 0 failures |
| Browser verification passes | ✅ | 19/19 Playwright checks + 22-path link crawl |
| Known launch-blocking defects | ✅ | None open; issues #1–#5 closed with evidence |
| Production configuration | ⏳ | Owner action (domain, DB, SMTP, WhatsApp number, queue, monitoring) |
| Owner approval | ⏳ | Required |
| **Verdict** | **READY FOR OWNER ACCEPTANCE** | Code and content are release-ready; production setup and sign-off remain with the owner |

---

## Post-Deployment (Day 1)

- [ ] Monitor error logs (Laravel logs, Sentry/Flare)
- [ ] Monitor queue worker health
- [ ] Test real booking → WhatsApp flow with the production number
- [ ] Verify email notifications arrive
- [ ] Check sitemap.xml accessible
- [ ] Submit sitemap to Google Search Console
- [ ] Verify analytics tracking (if configured)

---

## Rollback Plan

If critical issues found post-deployment:

1. Revert to previous commit: `git revert HEAD && git push origin hossam-changes`
2. Run migrations down if needed: `php artisan migrate:rollback`
3. Clear caches: `php artisan optimize:clear`
4. Notify stakeholders

---

## Owner Sign-Off

- [ ] **Technical Lead** — Code review complete, tests pass
- [ ] **Business Owner** — Content verified, WhatsApp number confirmed
- [ ] **DevOps** — Infrastructure ready, monitoring active
- [ ] **Product Owner** — UX/UI approved, content accurate

---

**Sign-off:** _________________ **Date:** ___________

---

*This checklist is a living document. Update as new requirements emerge.*
