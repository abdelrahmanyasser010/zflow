# Phase 03D | Mobile UX and website review

## Initial findings

The baseline was Phase 03C at `3eaa3a1`. Its one-piece approved wordmark already stayed on one line. No separate device screenshot accompanied the available brief. The following evidence came from the local production build in Chromium.

| Area | Observation at 390px in English | Cause and response |
| --- | --- | --- |
| Header | 70px through the bottom of the bar, with a 32px theme target | Reclaim top space and enlarge touch areas |
| Homepage | 12,010px tall, stacked actions, expertise below the 692px hero boundary | Shorten button labels, reduce padding and consolidate trust and delivery explanations |
| Footer | 1,068px on every page | Collapse the two long link lists and improve the email field width |
| Services | 12,558px, detailed bullets always visible | Offer disclosure of secondary lists |
| Products | Catalog 9,899px and CRM 13,412px | Replace one-column app cards and group long comparison and integration content |
| Portfolio | Listing 4,704px and repeated large covers on related projects | Compact cards while retaining summaries on project pages |
| Booking | Seven days compete with arrows inside a padded dialog | Reflow dates, preserve the booking contract and allow short screens to scroll |

## Decision and scope

15 December 2026 · hossam-changes · [Read-only preview](https://chassis-myrtle-clause-heavily.trycloudflare.com)

Ready for stakeholder review on physical devices. Staging and production remain on hold. Implementation commit `878b8eb0c61aa11e322ed1ed363d55c9a78c9da6` follows the Phase 03C baseline. The documentation commit is available through `git log -1 -- docs/phase-03d-mobile-first-ux-and-quality-review.md`.

## Homepage measurements

Chromium document heights in CSS pixels with production assets, external fonts blocked, reduced motion, empty video feed and mobile disclosures initially closed. The hero boundary includes the sticky bar. These figures describe the local application. The public preview adds disabled-form notices.

| Viewport | Locale | Before | After | Reduction | Hero bottom before → after |
| --- | --- | ---: | ---: | ---: | --- |
| 320 × 568 | EN | 13,128 | 6,973 | 47% | 724 → 527 |
| 320 × 568 | AR | 11,698 | 6,069 | 48% | 641 → 454 |
| 390 × 844 | EN | 12,010 | 5,657 | 53% | 692 → 507 |
| 390 × 844 | AR | 10,876 | 5,264 | 52% | 549 → 433 |
| 1366 × 768 | EN | 6,309 | 4,495 | 29% | 546 → 546 |
| 1366 × 768 | AR | 5,894 | 4,356 | 26% | 545 → 545 |

At 320px the 142px wordmark remains intact beside three 44px controls. The mobile bar ends at 58px. The language link uses EN or AR with a full accessible name. The two equal-width actions use short labels while preserving the original accessible names, consultation event and work link. At 390px the first two expertise cards enter the first screen. At 320 × 568 the next section starts near the fold and its heading still takes a short scroll.

The six service families and AI and mobile examples lead into selected projects. One Why ZFlow section includes expandable delivery steps. The separate trust presentation remains covered by About and Services. Six Zoho examples link to the full catalog. The video section appears only when there are videos. The final CTA and newsletter remain available.

## Responsive rules and page findings

Shared section padding now starts at 36px and increases to 48px and 64px. Existing 16px phone gutters, max-width containers, color tokens, fonts and brand files remain. Hero type scales between 30px and 38px on phones, with 24–28px shared section headings, 16px body text, 14px supporting card copy, and separate Arabic leading. Cards use 12–16px mobile insets and 12px gaps where space is limited. Long lists and explanatory text keep their own line width. Primary controls target at least 44px. Inline links and some desktop controls are smaller.

| Page or area | Change and evidence |
| --- | --- |
| About | Reduced section and process card padding. The full process and trust content remain. |
| Services and Solutions | Family shortcuts use two columns from 360px. Mobile visitors can expand service bullets. Desktop displays the panels. English Services went from 12,558 to 9,495px and Solutions from 5,975 to 4,399px at 390px. |
| AI and mobile development | Shorter hero, smaller capability card insets, readable workflow and approach sections. Mobile development also benefits from compact project cards. Heights fell from 4,699 to 3,604px and 8,542 to 4,767px respectively. |
| Zoho | Two-column app grid from 360px, with logos stacked above names. CRM, Books and Creator group challenges, integrations, comparison and fit guidance behind mobile buttons. Catalog fell from 9,899 to 7,936px. CRM fell from 13,412 to 5,659px. |
| Portfolio | Cards use one column below 390px, two from 390px and three on desktop. Covers keep their 2:1 ratio. Summaries are screen-reader accessible on phones and displayed on details. Listing fell from 4,704 to 2,222px. Reviewed all 36 localized detail URLs including breadcrumbs, badges, related cards and CTAs. No catalog changes, client artwork or screenshots added. CNC Hiring remains excluded, parcel details anonymous and Dorar Al Bayan neutral. |
| Contact, Resources and Privacy | Shared spacing, CTA and footer changes. The contact heading retains H1 sizing. Resources keeps its educational fallback, and legal text stays single-column. Contact fell from 2,366 to 1,822px. |
| Navigation and footer | A single responsive disclosure component exposes expansion state and panel IDs. Company and Services collapse on mobile. The newsletter stacks at narrow widths and in the constrained desktop column. English footer at 390px went from 1,068 to 618px. |
| Booking | Seven dates wrap into a four-column mobile grid with previous and next controls above it. Slot buttons reflow. Added safe-area padding, short-height scrolling, step focus, error focus and return to the mobile trigger. Booking duration, persistence, security and notification code are unchanged. |
| Errors | A missing local URL returned the framework 404 without debug output or overflow at 390 and 1366px. A deliberately missing Inertia component produced the expected diagnostic in the isolated negative test. No custom error layout was introduced. |

## Browser evidence and accessibility

The production asset matrix completed 1,044 Chromium renders across English, Arabic, light and dark. The 64 sitemap pages ran at 320, 390 and 1366px in each combination. The other widths covered all non-detail pages plus a representative project in both languages. There were 64 unique titles and 174 internal path or fragment targets. Checks found no missing targets, horizontal document overflow, failed image decodes, Vue warnings, unexpected page errors or selected translation-key leaks. H1, canonical, title and description counts passed in the metadata scan. Individual screenshots were sampled visually.

| Viewports | Results |
| --- | --- |
| 320 × 568, 360 × 800, 375 × 667, 390 × 844, 412 × 915, 430 × 932 | Passed. Mobile controls and two-column hero remained accessible in the touch checks. |
| 768 × 1024, 820 × 1180, 844 × 390, 1024 × 768 | Passed including landscape. |
| 1280 × 720, 1366 × 768, 1440 × 900, 1920 × 1080 | Passed. Desktop hero and three-column collections retained. |

Touch emulation covered menu booking, disclosure toggles, available dates and slots, details, invalid submission focus and dismissal. A 320 × 340 viewport simulated reduced keyboard space. Keyboard tests covered Shift+Tab containment, Escape, focus restoration and desktop dropdowns. Both desktop dropdowns opened on hover in both languages. Portfolio search, empty results, category selection, clearing, pagination, language changes and metadata updates passed. Contact and newsletter showed pending and success states using intercepted responses. No real leads or mail were created.

Chromium accepted 2× pinch scaling. A 683 × 384 CSS viewport simulated a 1366 × 768 laptop at 200% zoom. Homepage and CRM samples passed 125% root text sizing at 320px. Focus outlines, labels, live status, alert semantics, directionality and reduced motion were reviewed. Contrast received visual review only. No claim of WCAG conformance or complete screen-reader coverage is made.

## Performance

Single local production samples from PerformanceObserver and Resource Timing. Each cell shows mobile / laptop for 390 × 844 and 1366 × 768. Blocking is the sum of observed task time above 50ms during the observation window, outside the Lighthouse scoring method. All listed samples recorded zero layout shift. Transfers include the local response and resources. Network throttling was off and external fonts were blocked.

| Route | LCP ms | Blocking ms | KiB transferred | DOM elements |
| --- | --- | --- | --- | --- |
| /en | 336 / 332 | 110 / 103 | 533 | 763 |
| /ar | 264 / 252 | 41 / 33 | 617 | 763 |
| /en/services | 732 / 776 | 41 / 40 | 499 | 822 |
| /en/zoho/crm | 208 / 304 | 42 / 57 | 510 | 906 |
| /en/portfolio | 232 / 224 | 49 / 31 | 499 | 627 |
| /en/contact | 176 / 264 | 17 / 52 | 498 | 502 |

Homepage DOM count dropped from 830 to 763. Disclosures keep secondary content in the DOM, so reduced scrolling does not imply equivalent reductions in download size or rendering work. Vite reported 109.30kB gzip for the main JS and 11.39kB for the primary CSS. The existing Google Fonts stylesheet remains a render-blocking risk. Verify cold-cache loading, contrast, scroll smoothness, OS keyboard resizing, safe areas and assistive technology on real Android and iOS devices. Lighthouse, Firefox and WebKit were unavailable in the test installation.

## Regression and preview

- Isolated WSL build using existing dependencies. `npm run build`, `npm test` (26), `vendor/bin/phpunit` (91 tests and 4,005 assertions), `vendor/bin/pint --test` (82 files) and `git diff --check` passed. All six localized missing-CSRF checks returned 419 using in-memory SQLite.
- New `tests/Browser/mobile-review.mjs` runs separately with Playwright available in the isolated parent directory and a local fixture server on port 19347. It blocks all non-GET requests. Test server stopped after verification.
- [Temporary public preview](https://chassis-myrtle-clause-heavily.trycloudflare.com) retained its hostname. Verified HTTPS 200 and the new `app-a3mZEgPh.js` bundle, 64 rendered pages, 43 assets, search, noindex headers and metadata, six POST rejections (405), and 404 for private and excluded paths. The snapshot matched prior public props except the three added translations in each language. Only rendered pages and allowlisted assets are served. No live Laravel server, database, debug output, mail or scheduled tasks are connected. The host computer and tunnel must remain online.
- Local screenshots are outside Git and the public root. Open `D:/zflow-solutions-review/03d/compare.html` for 22 before/after pairs, including full-page mobile and laptop captures, both homepages, services, AI, mobile development, portfolio, contact and footer. Additional 320px captures are in `after/`. The external preview adds localized read-only notices.

## File inventory

Changed both `lang/{ar,en}/site.php` files, `resources/css/app.css`, the browser test and this report. Vue files under `resources/js/` are grouped below.

- Pages — About, Home, Portfolio/Index, Portfolio/Show, Product, Service, Services, Solutions, Zoho.
- Components — CtaBanner, EcosystemGrid, Footer, Navbar, ServicesGrid, SwDevGrid, home/WhyZflow, portfolio/ProjectGrid and products/ProductCard.
- Components/layout — CompactGroup, LanguageSwitcher, MobileMenu, Section, SectionHeading and ThemeToggle.
- Components/booking — BookingModal, StepDetails and StepSchedule.
- Components/services — FamilyGrid, FamilyLinks, ServiceHero and Spotlights.

No push, deployment, framework or dependency changes, networking changes or edits to private audit files.
