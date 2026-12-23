# Phase 03B | Service expansion and brand positioning

15 December 2026 · ZFlow Solutions · hossam-changes

## Decision

**Local implementation complete. Keep staging and production on hold.** The site now presents six service families in English and Arabic. The owner requested AI and mobile as major sections. Specific commercial terms and delivery commitments still need sign-off. No AI backend, provider call, new dependency, production access, deployment or external notification was introduced.

Reviewed the [portfolio mapping](phase-03-portfolio-implementation.md), [frontend checks](phase-03a-frontend-stabilization.md) and [production assessment](phase-04a-production-readiness.md). The earlier presentation emphasized Zoho and ERP, software engineering and IT. The updated company introduction describes business technology and software engineering across enterprise systems, web, mobile, intelligent automation, analytics and infrastructure. Existing company details, locations, methodology and independent vendor positioning remain in place.

## Service map

All destinations below use the existing /en or /ar prefix. The family links are shared across menus and pages. Existing detailed Zoho, software and IT catalog anchors remain available.

| Family | Destination | Customer need and scope |
|---|---|---|
| Zoho & ERP Solutions | /services#zoho-erp | Connect sales and finance records through consulting, implementation, customization, Creator, API integration, automation, migration, training and support. Existing product pages remain. |
| Software & Web Development | /services#sw-dev | Replace manual order and approval processes with custom systems, business web applications, corporate sites, online stores and customer or vendor portals. Scope discovery can include SaaS, interface design and backend APIs. |
| AI & Intelligent Automation | /services/ai-automation | Support employees with retrieval, workflow routing, conversational assistance, document review and integrations with approved systems. |
| Mobile App Development | /services/mobile-development | Plan Android, iOS or cross-platform delivery, mobile design, commerce, bookings, marketplaces, field operations, logistics, APIs and maintenance. |
| Data Analytics & BI | /services#analytics | Reconcile data definitions, build management reports, track KPIs and assess Zoho Analytics dashboards. Prior material already covered dashboards, CRM reports and cross-app analytics. |
| IT & Cloud Solutions | /services#itservices | Connect systems and plan infrastructure, hosting, deployment, monitoring, maintenance, backups, restoration and technical support. Existing material supported hosting and support. Agree on operational responsibilities before contracting. |

## Experience and content

The homepage uses “Intelligent technology. Real business impact.” and “تقنيات ذكية. أثر حقيقي على أعمالك.” The consultation action and configured WhatsApp option remain. A portfolio action links directly to the work. The original local SVG links a central brand mark to six technology icons. The former narrow summary has moved into a full-width grid with three, two or one columns. Two short sections illustrate support triage and field visits. Consolidating repeated catalog sections keeps featured work, delivery steps, Zoho products, videos and calls to action accessible without repeating the full services catalog.

Services combines the original detailed grids with the new service links, AI and mobile introductions, reporting examples, delivery guidance and inquiry actions. Solutions retains its six original problem anchors and adds five cases covering internal knowledge and customer answers, invoice review, mobile bookings, field updates and conflicting reports. About uses the same six families. The existing Solutions menu retains Services and Products tabs. Desktop and mobile now include direct family links. Escape restores the desktop trigger, and the dropdown can scroll on short screens. Footer links and company copy follow the same structure.

Both new service details use one Inertia page. Only the requested localized chapter is sent. The AI page illustrates supplier invoice review, source-backed retrieval (RAG), permissions, review of uncertain output, approval before sensitive actions, monitoring, privacy and manual fallback. No existing project carries an AI label. The mobile page follows a repair request from customer to coordinator to technician. The example illustrates a potential workflow and makes no claim about past results.

### Portfolio and lead handling

- Mobile cards use the approved public summaries for Gear Rider, Gear Captain, MedSkAi, Hogga, BUB, Muthamin, Zone and My Fanni. No framework, operating-system support or ownership is inferred from a project example.
- Services links to EduBridge, Parcel Operations Dashboard and A² Fashion Store. All 18 projects and 36 localized detail pages remain. Parcel branding stays anonymous, Dorar stays neutral, CNC stays private and no inventory image was used. All five audit hashes matched.
- The existing contact service field now accepts the displayed interests ai-automation, mobile-development, analytics-bi and it-cloud alongside existing options. Tests verify persistence with fake mail, duplicate suppression and four handoffs for four distinct interests.
- General consultation copy invites AI and reporting questions. Software covers mobile, and IT covers cloud. No automatic preselection or new booking types. General remains 30 minutes and Zoho/ERP, web, software and IT remain 60 minutes each. A mobile inquiry identifier cannot be booked as a new type. Availability, pending status, validation, privacy notices, CSRF, throttles, recovery and data contracts remain unchanged.

### SEO and release controls

Updated localized home, services, solutions and company metadata. Server-rendered titles and descriptions, Open Graph, canonical links and hreflang continue through the Phase 04A renderer. The new pages add Service JSON-LD with ZFlow Solutions as provider. Unknown service slugs return 404. The sitemap adds only four localized service URLs. No social artwork was introduced.

Host and proxy trust, security headers, encrypted-session settings, queue protection, test isolation and CI remain unchanged. Fixed the route:cache spelling in the [runbook](production-deployment-runbook.md) and updated the [release checklist](production-release-checklist.md).

## Verification

| Gate | Phase 04A | Phase 03B |
|---|---|---|
| PHP tests / assertions | 89 / 3,808 | 91 / 4,005 on WSL PHP 8.5.4 and Windows PHP 8.4.28 |
| JavaScript | 24 | 26 passed, zero skipped |
| Pint | 78 clean | 82 clean |
| Localized GET smoke / missing CSRF | 20 / 6 | 20 HTTP 200 / 6 HTTP 419 |
| Portfolio detail pages / sitemap entries | 36 / 38 | 36 / 38 |
| Total sitemap / internal path and fragment destinations | 60 / 164 | 64 / 174, all matched |
| Vite | Passed | 676 modules, manifest and production assets loaded without public/hot |
| Composer validation and platform | Passed | Strict validation and platform checks passed |
| Live audits | Zero findings | WSL Composer and npm requests exited 100 and 1. Windows checks against matching locks both exited 0 with zero findings |

The old About content test asserted exactly three service categories. Updated it to check the six exact localized labels, retaining the original positioning assertions for metadata. New tests cover localized routes, public examples, schema, private exclusions, contact interests, booking constraints, navigation and sitemap coverage. The complete suites ran with isolated SQLite, local mail and test queues. The Phase 04A PostgreSQL drill was not repeated.

Chromium loaded production assets from an isolated local application with debug disabled, cached routes, encrypted file sessions and blocked external browser requests. The matrix covered home, services, AI, mobile, solutions, about and contact in both languages and themes at 320, 360, 390, 768, 1024, 1280 and 1440 px. All 196 combinations passed layout checks, including heading count, language, direction, horizontal fit and expected homepage columns. Interactive checks in both locales exercised desktop and mobile service links, product tabs, keyboard navigation, Escape and focus return, the consultation dialog, language switching and all eight mobile cards. No unexpected JS errors or Vue warnings were observed in production mode.

Separate offline replay checked all sitemap HTML fixtures with the production bundle, including headings, canonical links, metadata uniqueness per page, image alt presence and internal targets. This was a reduced-motion laboratory check. Physical devices, external font rendering, screen readers, full WCAG assessment and other engines were not verified in this phase.

Eight local PNG captures are stored under .local-portfolio/phase-03b/ outside Git and the public directory. The home, ai and mobile pairs show the top sections in English and Arabic. The phone pair shows the Arabic homepage and English mobile service at 390 px. These are review files and will not appear in another clone.

## Commercial approval list

The owner requested the two main additions. Before public release, confirm the following scope with whoever will deliver and support it.

1. Approve the final bilingual positioning, inquiry routing, service labels and the permitted AI use cases. Define which workflows may write data, which require human approval, who monitors output, data retention, permitted knowledge sources and provider review. No provider relationship or previous AI work is asserted.
2. Confirm Android, iOS and cross-platform staffing, design and device coverage, store submission responsibilities, maintenance terms, SaaS delivery, backend API and UI/UX scope. No specific framework is advertised.
3. Confirm supported dashboards, data connectors, KPI definitions, hosting, deployment permissions, backup ownership, restoration tests and response commitments. Predictive analytics, data engineering, specialized BI platforms, managed DevOps, advanced cloud and managed security offerings remain outside the published expansion.
4. Carry forward Phase 04A remote and hosted CI verification, private staging isolation, approved infrastructure, database restore and concurrency rehearsal, worker and scheduler monitoring, verified delivery, privacy and editorial approvals. The commercial update does not authorize staging.

## Local changes

Started clean at 546ecc63882b99b41e0a91a0aaaec4740231260d on hossam-changes. Both origin directions matched the expected credential-free target. GitHub CLI status succeeded but repository access could not be refreshed from WSL. Live divergence is unverified.

| Commit | Change |
|---|---|
| 663f108 | Service catalog, bilingual chapters, routes, project mapping and SEO |
| 673237a | Homepage, service discovery, navigation and lead interests |
| cb03b02 | Content, routing, navigation and inquiry tests |

The fourth commit contains this report and the two operations document updates. Its hash is available with `git log -1 --format=%H -- docs/phase-03b-service-expansion-and-brand-positioning.md`. Expected stored tracking comparison after documentation is 32 ahead. No push or deployment.

### Changed files

~~~text
app/Http/Controllers/PageController.php
app/Services/PortfolioCatalog.php
config/expertise.php
docs/phase-03b-service-expansion-and-brand-positioning.md
docs/production-deployment-runbook.md
docs/production-release-checklist.md
lang/ar/expertise.php
lang/ar/site.php
lang/en/expertise.php
lang/en/site.php
resources/js/Components/ContactForm.vue
resources/js/Components/Footer.vue
resources/js/Components/home/Hero.vue
resources/js/Components/layout/MobileMenu.vue
resources/js/Components/layout/NavDropdown.vue
resources/js/Components/layout/SolutionsMenu.vue
resources/js/Components/services/FamilyGrid.vue
resources/js/Components/services/FamilyIcon.vue
resources/js/Components/services/FamilyLinks.vue
resources/js/Components/services/ServiceHero.vue
resources/js/Components/services/Spotlights.vue
resources/js/Pages/About.vue
resources/js/Pages/Home.vue
resources/js/Pages/Service.vue
resources/js/Pages/Services.vue
resources/js/Pages/Solutions.vue
resources/js/data/navigation.js
resources/js/expertise.test.js
resources/views/sitemap.blade.php
routes/web.php
tests/Feature/ContentAccuracyTest.php
tests/Feature/ExpertiseTest.php
~~~
