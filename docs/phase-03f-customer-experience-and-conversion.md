# Phase 03F | Customer experience and conversion

16 December 2026 · `hossam-changes` · baseline `25ed7d6`

## Initial review and direction

The hero led straight to selected projects. A visitor had to understand the service catalog before choosing a route, and the separate service examples did not explain how one request could cross several systems. Light mode used the same bright cyan for decoration and small labels. A Chromium check found four recurring contrast problems on light backgrounds. Examples included About step numbers (2.43:1), section labels (3.52:1), product numbers (1.74:1) and a Zoho comparison badge (4.31:1).

The previous order was hero, selected projects, expertise, differentiators, process, Zoho, optional videos and CTA. The new order is hero, company introduction, expertise, needs guide, connected workflow and Zoho products, differentiators, process, optional videos and contact or consultation. The floating navigation, central mark, six floating icons, hero copy, actions, four differentiators and six-stage delivery process remain. Dotted connectors now advance subtly once. The introduction explains how the team connects business systems, web and mobile development, automation, reporting and infrastructure in Egypt and the Gulf.

## Finding a service

- The existing five-step service illustrations now have six distinct paths on the homepage. Hover, focus, touch and click update the symbol, business example and destination. Staggered stations and drawn connections show the order of work. Previous, next and individual step controls remain available. Mobile uses two columns of short labels with full accessible names. No automatic progression, animation library or new timer was added. The existing reveal directive disconnects its observers on entry or unmount. Reduced motion leaves the diagrams and controls usable.
- The bilingual needs guide uses a native select and a live recommendation. Repetitive work leads to automation, disconnected records to Zoho and ERP, custom tools to software, mobile experiences to mobile development, unclear reports to analytics, and ongoing support to IT. Each recommendation links to an existing destination and opens the existing consultation flow on request. Selection stays in the browser. It collects no customer input and creates no appointment.
- A conceptual request travels from mobile submission through CRM, routing, assignment and reporting. Hosting and monitoring support all five steps. Thin connecting lines draw in reading order and the flow stacks vertically on phones. The existing six authorized Zoho logos and links remain below. The final banner includes an explicit contact destination.
- The home response no longer includes featured projects. The catalog is still at `/portfolio` under each locale. Navigation reads Our Work / أعمالنا. The title and H1 read Projects & Case Studies / المشاريع ودراسات الحالة. Search, pagination, published slugs, canonicals and sitemap entries remain intact. There are 18 public projects and 36 localized detail pages. No private assets were added.

## Theme and accessibility

The page, white cards, alternate surfaces, border, heading, body and muted roles use a cooler light palette. Dedicated link, selection, control edge, focus, validation error and illustration background tokens complement the existing primary, outline and accent button styles. Dark surfaces retain their previous palette. The home, service, solutions, work, project, product, About, resources, contact, booking, navigation and footer views were included in the review.

The final automated pass sampled 11,372 rendered text instances across both themes and languages plus a separate booking check. No sampled solid-background text fell below the size-dependent 4.5:1 or 3:1 threshold. The script excluded 960 instances on complex backgrounds such as gradients. A full manual accessibility audit is still outstanding. Focus, input errors, keyboard selection, menu restoration, booking, locale switching, side-by-side hero actions and reduced motion were exercised in Chromium. Physical-device testing, screen readers, Firefox and WebKit remain separate release checks.

## Measurements

Document height in CSS pixels using the same local production snapshot runner and system font fallback. Each pair shows Phase 03E → Phase 03F.

| Width | English | Arabic |
| --- | ---: | ---: |
| 320 | 6,760 → 6,566 | 6,132 → 5,900 |
| 390 | 5,596 → 5,690 | 5,219 → 5,188 |
| 768 | 5,627 → 5,554 | 5,251 → 5,221 |
| 1366 | 4,999 → 4,785 | 4,847 → 4,549 |

The 390 px English page grew by 94 px. Both laptop pages shortened. The active expertise section kept the same measured outer height across all six service selections in both recorded sizes. The needs panel reserves space for its longest answer.

Gzipped main JS changed from 112.62 to 113.91 kB and main CSS from 13.08 to 13.45 kB. A single Chromium sample at 390 px with 4× CPU slowdown and 80 ms latency measured English and Arabic home LCP at 1,676 and 892 ms. At 1366 px the samples were 176 and 128 ms. Load CLS rounded to zero. Programmatic service focus changes measured up to 0.0027 additional layout shift and 17–18 ms p95 frame intervals. Mobile long-task time above 50 ms totaled 430 and 406 ms on load. These local samples exclude external fonts and do not predict real network performance.

## Regression checks and evidence

Production build, 27 JavaScript tests, 91 PHP tests with 4,013 assertions, Pint on 82 files and Git whitespace checks passed. Browser coverage includes all six family destinations, 30 stages per language, the six recommendations, active link mapping, theme and motion preferences, navigation, localized catalog headings, search, empty states, pagination, detail navigation and form focus. All six isolated invalid-CSRF submissions returned 419. The responsive sweep ran 648 renders at 14 viewport sizes including 64 pages at the core widths. It checked 174 link targets, metadata, translation output, image decoding, Vue warnings and overflow. The final run reported zero issues.

Open `D:/zflow-solutions-review/03f/review.html` for four browser recordings and 56 full-page and section screenshots in both themes. Chrome verified playback. The recordings use local production assets with system fallback fonts. The final product comparison badge contrast adjustment did not affect the recorded homepage. Evidence remains outside Git and the public origin.

## Changes and delivery

- `63b778d68efb04a16d8626aa56cc02d58ffcd75e` updated `resources/css/app.css`, `resources/js/Components/products/detail/CompareTable.vue` and `resources/js/Pages/{About,Product,Resources,Services,Solutions}.vue`.
- `a7620e470fa8775b9b26c566520196688035b45f` updated `app/Http/Controllers/PageController.php`, `lang/{ar,en}/site.php`, `resources/js/Pages/{Home,Portfolio/Index}.vue`, `resources/js/Components/{CtaBanner,home/ConnectedFlow,home/NeedsGuide,services/FamilyGrid,services/FlowArtwork,services/ServiceJourney}.vue`, `tests/Browser/service-journey.mjs` and `tests/Feature/PortfolioTest.php`.
- WSL GitHub authentication was configured, but the GitHub API reported network unreachable and Git fetch failed on port 443. Live upstream status is unverified. The starting branch was 43 commits ahead of the cached tracking ref. No merge, push, dependency change or production deployment occurred.

## Public review

[English](https://chassis-myrtle-clause-heavily.trycloudflare.com/en) and [Arabic](https://chassis-myrtle-clause-heavily.trycloudflare.com/ar) were verified on the existing Cloudflare hostname using the isolated read-only origin. The final build serves `app-CJF68iA0.js` and `app-CtuUtAYw.css`. The public sweep verified 64 pages, 43 assets, Inertia search, noindex and all six blocked POST actions. Environment, Git, private audit, snapshot, alias and withheld project paths returned 404. Chrome confirmed mobile service selection, analytics routing from the needs guide, the disabled newsletter input, read-only consultation notice and localized catalog H1 in both languages without console errors. The PHP test listener was stopped. The Windows origin and temporary tunnel must remain online.

## Hero service links · 16 December 2026

Commit `0a762ed` updates `FlowArtwork.vue`, adds `HeroServiceIcon.vue` and supplies English and Arabic captions in both `site.php` catalogs. The existing Phase 03F illustration supplied the reference because no additional screenshot was available. The company modules, browser, AI agent, phone, dashboard and cloud servers use original SVGs. Desktop node size, radial geometry, the 12-second motion and fixed official mark are preserved. Compact labels stay visible. The localized full service name and highlighted connector follow hover or focus. The whole icon and label are one service link. Reduced motion leaves a static illustration.

The build, 91 PHP tests, 27 JS tests and Pint passed. Chromium checked both languages and themes at 320, 390, 768, 1024, 1366 and 1920 px with reduced motion. No node collisions or page overflow were detected. All 24 keyboard and touch navigation checks reached their intended destinations. Chrome played the 12.36-second desktop and 9.72-second mobile recordings in `D:/zflow-solutions-review/03f-icons/after/`, which also contains the new stills. Mobile testing used emulation.

The original preview URLs now serve `app-O4V4fbnV.js` and `app-fsXH_xW2.css`. HTTPS checks passed for 64 pages and 43 assets with noindex, protected paths and six blocked submissions. Chrome verified both languages on desktop and mobile with no reported console errors or warnings. No push or deployment occurred.
