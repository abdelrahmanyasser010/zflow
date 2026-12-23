# Phase 03A | Portfolio visual refinement and frontend stabilization

15 December 2026 · ZFlow Solutions · hossam-changes

## Outcome

All 18 projects remain available in both languages. The listing, detail pages and shared cards have new illustrations and typography. The mobile search layout, tab accessibility and startup resolver were corrected. The production build and isolated regression checks passed. This was a local change only.

## QA-03 | Reproducing the initial blank page

At 22aef41, app.js indexed Vite’s eager glob by the exact Inertia component name and immediately accessed page.default.layout. An absent key yielded undefined before Vue mounted. This is a missing module-map entry. There was no asynchronous import to wait for.

1. In isolated case-sensitive WSL directories, compare the Vite transforms of resources/js/app.js from b43d942 (before portfolio files existed) and 22aef41. The first lacks both portfolio entries. The fresh Phase 03 transform includes ./Pages/Portfolio/Index.vue and ./Pages/Portfolio/Show.vue, matching Laravel and disk case exactly.
2. Serve the Phase 03 application locally. In a disposable Chromium session intercept only the entry module request and fulfill it with the earlier Vite transform, keeping dependency URLs aligned with the current Vite server. Load /en/portfolio. The resulting exception was `Cannot read properties of undefined (reading 'default')` with zero main headings. The fresh transform rendered normally.
3. The experiment reproduces an old page map paired with new server routes. The owner’s restart resolving the symptom is consistent with stale Vite state. There is no capture of the original module response or HMR events to establish whether a missed watcher event, cached transform or open browser session caused that historical mismatch.

Both portfolio pages now have explicit static imports and registration. Remaining pages retain eager default imports. An unknown name reports the exact missing path. No delay, forced refresh or cache bypass was added. A browser still running an earlier entry bundle must load the updated code. With a fresh Vite process both locales loaded listing and detail routes, then navigated to non-portfolio pages. The production manifest provided CSS and JavaScript entries and the additional stylesheet. Direct production loads passed with the Vite hot file absent.

## QA-02 | Menu diagnostics

Navbar mounts MobileMenu even when hidden. Its two bound aria-labelledby attributes evaluated hyphenated IDs as subtraction expressions. Vue reported mobile, solutions, tab, services and products on the unmodified development page. SolutionsMenu had the same defect with desktop IDs. Both now use literal references to the matching tab IDs. The regression test checks both families in each component. Vue diagnostics remain enabled.

Chromium development checks in both locales opened the mobile accordion, used Home and End to select tabs, checked the visible panel against the focused tab, followed the services and products links and closed the menu with Escape. Focus returned to the toggle and aria-expanded became false. No Vue warnings or uncaught page errors appeared after correction.

## QA-01 | Search and presentation

Below 640 px the input wrapper spans the form. Search and the conditional clear action share the next row. Wider screens retain inline actions. Search, clear, combined category filtering, empty results, Arabic selection and page-two query retention were checked.

The compact navy hero uses the requested “Turning Ideas Into Digital Solutions” and “نحوّل الأفكار إلى حلول رقمية” headings, localized supporting text, an understated line pattern and the existing contact action. Cards use category badges, platform labels, larger titles and summaries, aligned action rows and motion-aware hover styling. The same cards appear in featured and related work. Detail pages group the illustration with industry and platform, separate the narrative sections, mark individual features and distinguish technology badges. Approved project descriptions remain intact.

| Projects | Original vector subjects |
|---|---|
| EduBridge, Parcel Operations, A² Store | Graduation cap and books, parcel route, paired shopping bags |
| Gear Rider, Gear Captain | Car and compass on related route motifs |
| TOG Cloud, Local, Windows | Cloud receipt, printer and receipt, desktop display |
| MedSkAi, FIX 365, Z DRAFT | Medical study book, wrench, document and pencil |
| BUB, Hogga, Zone | Floral rosette, balance scales, service tiles |
| Muthamin, My Fanni, Innobridge, Dorar Al Bayan | Property inspection, home repair, bridge, neutral geometric ornament |

The SVGs are decorative and hidden from assistive technology. No customer images, simulated application screens or inventory files were used. CNC remains unpublished, parcel branding anonymous and Dorar neutral. MedSkAi, Z DRAFT, BUB and Zone now retain their brands alongside descriptive localized titles. A PHP assertion checks uniqueness across all 36 titles.

## Verification

Validation used an isolated WSL copy with matching source files, PHP 8.5.4, in-memory test SQLite, an existing disposable preview database, local-only mail and blocked external browser requests. No application migration command, real notification, authentication change, push or deployment occurred.

| Check | Observed result |
|---|---|
| PHPUnit with warnings and deprecations displayed | 86 passed, 2,458 assertions, including project content, filters, pagination, sitemap, privacy and unknown routes |
| npm test | 23 passed, zero skipped |
| Pint --test | 74 files passed |
| npm run build | 672 modules, JS 362.55 kB and 107.76 kB gzip, manifest generated |
| Existing localized smoke checks and CSRF | 20 pages passed, six missing-token responses returned 419 |
| Chromium production matrix | 320, 360, 375, 390, 768, 1280 and 1440 px × Arabic and English × light and dark. All 28 passed on filtered listing and EduBridge detail |
| Direct detail URLs | All 36 at 320 px, one main heading and title each, 36 distinct browser titles, correct language and direction, no horizontal overflow |
| Visual and keyboard checks | Reviewed all covers. Equal card heights per desktop listing page, 3 px keyboard outline, labeled search, full-width mobile input, controls below, no missing main image alt attributes |
| Contrast and motion | Sampled card and control text exceeded 8:1 in both themes. Reduced-motion emulation verified zero search button transition duration. Card lift is restricted to motion-safe mode |

## Git record

Started clean at 22aef4116087bf39abd0a1c4036d587aa14308e3, 18 ahead of the stored upstream. Local commits b02bc8a (resolution and menus), 14132cd (titles and test) and 537f020 (visuals and mobile search) left a clean implementation HEAD 21 ahead. This report adds one documentation commit. Use `git log -1 --format=%H -- docs/phase-03a-frontend-stabilization.md` for its exact hash. GitHub repository access could not be verified from WSL, so live divergence remains unknown. The five private audit checksums matched and both private directories remain ignored.

### Changed files

~~~text
lang/ar/projects.php
lang/ar/site.php
lang/en/projects.php
lang/en/site.php
resources/css/app.css
resources/js/Components/layout/MobileMenu.vue
resources/js/Components/layout/SolutionsMenu.vue
resources/js/Components/portfolio/ProjectCover.vue
resources/js/Components/portfolio/ProjectGrid.vue
resources/js/Pages/Portfolio/Index.vue
resources/js/Pages/Portfolio/Show.vue
resources/js/app.js
resources/js/navTabs.test.js
tests/Feature/PortfolioTest.php
docs/phase-03a-frontend-stabilization.md
~~~

## Remaining limits

Browser checks used Chromium with external font requests blocked. Physical devices, Safari, Firefox, screen readers and a complete WCAG audit remain unverified. No real gallery assets are approved. Existing editorial, rights and production infrastructure holds from Phase 03 remain in place. Phase 04 has not started.
