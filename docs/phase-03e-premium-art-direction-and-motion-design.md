# Phase 03E | Art direction, motion and portfolio

15 December 2026 · hossam-changes · [English preview](https://chassis-myrtle-clause-heavily.trycloudflare.com/en) · [Arabic preview](https://chassis-myrtle-clause-heavily.trycloudflare.com/ar)

## Review scope

The starting point was clean at `b13a50b`. Phase 03C supplied the approved wordmark and icon assets. Phase 03D established 44px mobile controls, inline hero actions, disclosures and a shorter homepage. Both reports informed this pass. The new attachment directory contained the brief alone. Owner feedback and freshly captured Phase 03D screens supplied the baseline.

The original header placed several outlined controls next to the logo. The orbital hero competed with six more boxed icons directly below it. Service summaries squeezed long multilingual copy into half-width phone columns. Featured and related projects shared the same hierarchy. The old reveal timer started when mounted, so its stagger could disappear before a visitor reached a section. Arabic brand names varied across search, page titles and descriptions.

## Reference study

Chrome captures at 1366 × 768 and 390 × 844 are under `D:/zflow-solutions-review/03e/refs/`. Prefixes 0–5 follow the links below. The second capture of each page follows a pointer move and a roughly 730px scroll. Some STX Next views had a consent dialog. Cuberto needed additional loading time. These were visual samples. No implementation code or assets were imported.

| Reference | Observed composition and application |
| --- | --- |
| [Bakken & Bæck](https://bakkenbaeck.com/) and [Work](https://bakkenbaeck.com/work) | The compact menu leaves room around the introduction. Small category labels sit near broad project imagery. On phones each composition gets its own reading order. ZFlow uses a clear opening statement, a split lead project and quiet metadata under subsequent covers. |
| [STX Next](https://www.stxnext.com/) and [Portfolio](https://www.stxnext.com/portfolio) | The dark introduction and distinct contact action establish a commercial focus. Industry and service selectors help visitors narrow the work. ZFlow keeps its existing industry search, clear actions and business challenge, solution and features sequence. |
| [Cuberto](https://cuberto.com/) and [Projects](https://cuberto.com/projects/) | The compact floating menu stays available through the scroll. The work introduction reveals in stages and generous images precede short captions. ZFlow uses a clipped type entrance, one-pass artwork sequences, responsive project crops and small directional feedback. |

## Design decisions

The visual theme comes from the folded Z. Blue parallel paths join a turquoise diagonal, then separate into outgoing paths. This is a systems illustration. The official logo itself is unchanged. The sticky bar and hero share a deep navy surface. Thin rules separate service entries. Teal highlights the second line and action color identifies interaction. Main action and outline button roles stay consistent.

The site keeps Plus Jakarta Sans and IBM Plex Sans Arabic. The hero spans 30–60px with tighter Latin tracking, normal Arabic tracking and 1.3 Arabic line height. The existing 16px content gutters, 36/48/64px section rhythm and bounded desktop widths remain. Flat service entries, paired AI and mobile sections, unboxed project text and smaller radii reduce repeated panel styling. The six marks combine a fixed shape with a moving part. Linked cubes, angled code strokes, converging paths, a handset, ascending bars and cloud transfer share a 48-unit drawing grid.

Phone navigation uses plain controls with full touch areas. The small illustration sits at the outer edge while the two hero actions keep the Phase 03D row. Service summaries remain available to assistive technology on narrow screens and visible on larger displays. Full explanations remain on the service destinations. About, Solutions, Services, Zoho and product pages inherit the shared type, card and navigation treatment. Contact, booking, privacy and resource content keep their existing behavior. The framework error layout remains unchanged.

### Terminology guide

| English | Arabic usage |
| --- | --- |
| Zoho, ERP, CRM | حلول Zoho وERP · أنظمة CRM |
| AI Agents, RAG | AI Agents والمساعدات الذكية · البحث في مستندات الشركة باستخدام RAG |
| API, REST API | ربط الأنظمة عبر API · واجهات REST API |
| SaaS, DevOps, Low-Code, No-Code | Keep the established terms in Arabic explanations. |
| Flutter, Laravel, iOS, Android, Windows | Preserve platform, language and framework spelling. |
| Gear Rider, Gear Captain, EduBridge, TOG | Keep the brand and localize the task, such as حجز الرحلات or إدارة المدارس. |
| Data Analytics and BI | تحليل البيانات وذكاء الأعمال |

Arabic technical copy now describes tasks such as synchronizing a record when it changes, replacing literal expressions about silos and friction. Project names and platforms retain bidirectional isolation. Arabic page titles add descriptive context to keep all 64 titles distinct. Previous Arabic spellings remain searchable through aliases in the catalog and isolated preview. The existing exact six-label assertion was updated for the approved terminology direction without relaxing equality.

## Motion and portfolio

CSS handles the finite keyframes, with IntersectionObserver starting each viewport sequence once. The Vue directive uses weak references, caps stagger at 210ms, disconnects on entry or unmount, and rejects late callbacks. It never hides waiting content. A new test checks repeated callbacks, early teardown and reduced motion. CSS media rules remove the sequences for reduced motion. There is no animation library, persistent animation loop, scroll interception, custom cursor or new dependency. Web Animations and GSAP would add imperative timeline management for effects that CSS can express directly.

| Interaction | Treatment |
| --- | --- |
| Hero | Heading masks take 620ms with a 90ms offset. Copy and actions settle over 500ms. The desktop strands stagger, and a 980ms signal completes the introduction by about 1.14s. Mobile draws fewer strands and animates the group. |
| Service discovery | The symbols assemble on entry. Hover and focus shift the linking layer, code slash, route, arrow, trend and transfer strokes. Labels and destinations are always available. |
| Navigation | Existing dropdown, theme and button transitions remain. The menu and disclosure bodies settle over 240ms. Filter presses compress slightly and directional arrows follow the reading direction. |
| Work | A 600ms cover reveal precedes the settled caption. The individual vector parts move independently. A new case title enters on page mount. Inertia controls visit timing, history and scroll restoration without a global transition wrapper. |

EduBridge leads with a stack of records and an editorial summary. Parcel Operations and A² Fashion Store share the next row. Desktop catalog rows alternate wide and narrow compositions. Mobile keeps one column below 390px and two from 390px. Details retain industry, platform, summary, available challenge and solution, features, technology, inquiry, related links and conditional galleries. Limited records stay concise.

The new lead illustrations assemble records, move a parcel along a lane and unfold fabric with a swinging tag. The remaining original illustrations gain motion suited to their subjects. Gear Rider travels and Gear Captain aligns its compass. TOG Cloud and Local feed receipts, while Desktop builds its chart. MedSkAi brings the learning mark into place. FIX 365 pivots its tool and My Fanni lowers it into the home. Z DRAFT moves the pen, BUB rotates its appointment motif, Hogga balances the scales and Zone assembles service tiles. Muthamin scans the property, Innobridge traces a span and Dorar Al Bayan retains neutral geometry. CNC Hiring remains excluded and parcel branding stays anonymous. No private inventory assets or simulated application screenshots are in the build.

## Measurements

Local Chromium with production assets, external fonts blocked, the same visit order and viewport sizes. Mobile used 4× CPU slowdown, 80ms latency and 500,000 bytes/s downstream. Desktop was unthrottled. Portfolio and Arabic visits could reuse cache. Each pair is Phase 03D → Phase 03E. Blocking is the sum of observed long-task time over 50ms, measured through 1.55s after the heading appeared. These are individual lab samples.

| Viewport and page | LCP ms | Blocking ms | DOM nodes measured as elements | 95th percentile frame gap ms |
| --- | ---: | ---: | ---: | ---: |
| 390 EN home | 2016 → 1708 | 637 → 476 | 763 → 884 | 17 → 17 |
| 390 EN portfolio | 1124 → 1004 | 467 → 385 | 627 → 702 | 17 → 17 |
| 390 AR home | 1664 → 852 | 1168 → 368 | 763 → 884 | 17 → 17 |
| 1366 EN home | 220 → 196 | 37 → 35 | 763 → 884 | 17 → 33 |
| 1366 EN portfolio | 212 → 200 | 45 → 30 | 627 → 702 | 17 → 17 |
| 1366 AR home | 144 → 156 | 21 → 30 | 763 → 884 | 17 → 33 |

All listed samples recorded zero CLS. The extra SVG paths have a cost. Desktop homepage frame gaps increased and Arabic desktop LCP was slightly higher. Main gzip JS changed from 109.30 to 109.43kB, primary CSS from 11.39 to 12.43kB. No sustained frame rate or field performance is implied.

| Homepage | English height px | Arabic height px |
| --- | ---: | ---: |
| 320 | 6,973 → 6,549 | 6,069 → 5,772 |
| 390 | 5,657 → 5,342 | 5,264 → 5,019 |
| 1366 | 4,495 → 4,959 | 4,356 → 4,828 |

The more concise service directory saves mobile scrolling. The larger lead artwork and headline deliberately take more desktop space. Online font metrics differ from these measurements.

## Evidence and checks

Open `D:/zflow-solutions-review/03e/review.html` to compare the paired WebM recordings and screenshots. Each walkthrough covers the introduction, menu, services, highlights, selected work, search, project entry, history and language switch. The desktop recording uses the mouse. Arabic phone and reduced-motion English phone recordings use touch emulation. The local Playwright trace is `motion-trace.zip`. Reference captures, recordings and trace remain outside Git and the web root.

- The first comprehensive pass exercised 1,044 page configurations. A 648-render regression pass followed the featured-grid correction. After a final adjustment to the incoming hero strokes, all 56 homepage configurations were repeated. These are overlapping passes. Widths were 320, 360, 375, 390, 412, 430, 768, 820, 844 landscape, 1024, 1280, 1366, 1440 and 1920 in English and Arabic with light and dark themes. All 64 pages, including 36 project details, ran at 320, 390 and 1366. Other widths sampled representative pages.
- Zero document overflow. The only flagged component was the intentionally cropped decorative graphic. Removing that graphic in a diagnostic browser session cleared the 18 local overflow readings. The scan found 64 unique titles, 174 internal destinations, no broken anchors or image decodes and no unexpected Vue warnings or page errors. Negative testing covered the missing component diagnostic and localized 404s.
- Repeated Inertia testing recorded a median 314ms from click start to destination heading. After one and six round trips the sampled counts were unchanged at 1,361 DOM nodes, 166 listeners and 28 observed registrations. Post-GC heap rose from 4,888 to 5,585KiB. This short sample cannot rule out longer-term growth. Reduced motion showed zero active animations over 1ms. Touch, keyboard, focus restoration, menu Escape, booking date/time, validation, filter clearing, pagination, language and history checks passed.
- Final production build, 91 PHP tests with 4,005 assertions, 27 JavaScript tests and Pint across 82 files passed. All six unauthenticated test submissions without CSRF tokens returned 419. No framework, queue, database schema, notification, GitHub authentication or WSL network changes were made.
- Firefox, WebKit and Lighthouse were unavailable. Chrome and Chromium results still need real-device checks, including iOS, external font loading under weak connectivity, assistive technology and extended motion comfort. The screenshots of third-party sites are for internal analysis only.

## Local changes

Implementation `ef559ca37ba4ca5f937094099138a3496ecb4d8c` and final desktop spacing `c12e8ac546e8510b3c81d8471d01d3fc675a6755`. Use `git log -1 -- docs/phase-03e-premium-art-direction-and-motion-design.md` for the report commit.

- Catalog and language files — `app/Services/PortfolioCatalog.php`, `config/portfolio.php`, `lang/ar/{expertise,projects,site}.php` and `tests/Feature/ContentAccuracyTest.php`.
- Style and motion — `resources/css/app.css`, `resources/js/directives/reveal.js` and `resources/js/motion.test.js`.
- Vue components — CtaBanner, EcosystemGrid, Navbar, layout/CompactGroup, LanguageSwitcher, SectionHeading, ThemeToggle, portfolio/ProjectCover and ProjectGrid, services/FamilyGrid, FamilyIcon, FlowArtwork, ServiceHero and Spotlights.
- Pages — Home, Portfolio/Index and Portfolio/Show.

## Preview and readiness

[Open the temporary public review](https://chassis-myrtle-clause-heavily.trycloudflare.com/). The same Cloudflare hostname returned HTTPS 200 with the final `app-_wvAK9oE.js` and `app-CYiYIzvH.css` build. Chrome confirmed the current script, hero animation and disabled newsletter input in both themes in English and Arabic. Contact inputs were disabled and booking opened the read-only notice. The public check covered 64 pages, 43 assets, Inertia search and six POSTs returning 405. Noindex was present. Environment, Git, audit, snapshot, alias and unpublished project paths returned 404. The isolated renderer serves allowlisted files and public page snapshots without a database, real notifications, scheduler or debug server.

The local test listeners were stopped. The public preview depends on the Windows origin and Cloudflare processes and the computer remaining online. Ready for visual review. No push, staging or production deployment occurred.

## Extended visual review · 16 December 2026

This pass compares the original Phase 03E at `cbd8426` with `072ead3` on `hossam-changes`. The preview and measurements below supersede the earlier build. The main issue in the first iteration was the distance from the hero to real work. Separate service lists and highlights repeated information and offered little explanation of how the services fit together.

### Comparing rendered references

The desktop and phone captures in `D:/zflow-solutions-review/03e-plus/refs/` were reviewed alongside the previous three studies. Numbered files use the following order.

| Capture | Observed approach | Decision for ZFlow |
| --- | --- | --- |
| 0, 1, 5 | [Code95](https://code95.com/) prioritizes recognizable projects including Toyota and Juhayna. Its [directory](https://code95.com/projects/) groups work by industry. The [Toyota page](https://code95.com/projects/toyota-egypt/) identifies the brief and scope before related work and contact. | Put selected work directly below the hero. Keep industry and platform visible. Use the existing challenge, delivered scope and inquiry path without adding claims or a new client list. |
| 2, 4 | [Zid English](https://zid.sa/en/) and [Arabic](https://zid.sa/) combine product visuals, motion and video with business tasks. Text and media stack on narrow screens. | Let the visitor step through one example at a time. Use small original SVGs, mirrored reading order and explicit illustration labels. |
| 3 | [Believe Agency](https://believe-agency.net/projects) rendered in Chrome. RTL category controls precede a three-column landscape gallery with labels, compact descriptions and links. Hover changes emphasis. Mobile stacks the work. | Keep the lead image larger than supporting work. Add a restrained focus and hover cue. Keep titles and navigation available without hovering. |

Bakken & Bæck informed the whitespace around selected work, STX Next the industry and problem context, and Cuberto the timing of clipped motion. The shared sequence is a project, its context, then an explanation of a relevant capability. No reference assets or code were imported.

### Changes and motion

- The header retains the approved logo and palette with more compact spacing and a clearer booking action. Existing bilingual typography, mobile menu and theme controls remain. The home service list and example share a single section, with direct links and legacy anchors retained.
- Six original illustrations cover requests through approved sources, AI Agents, human review and CRM updates, a Zoho order across CRM, Inventory, Creator and Books, booking and field operations, data processing and reporting, software components, and IT operations. Standard product names remain in English in Arabic copy. These are hypothetical explanations. No screens, client results or capabilities were added to the published catalog.
- Each diagram has five keyboard-operable stages, live text, previous and next controls and a separate service link. Stations enter 80 ms apart over 550 ms. A 700 ms signal follows the connection. Visitors control progression. Reduced motion removes travel and stagger while retaining the selected state. AI and mobile service detail pages also include the walkthrough.
- Education uses a record line, logistics a moving parcel lane, and fashion a stitched curve. Cover artwork stays inside its bounds. The project detail page surfaces delivered scope and an inline inquiry action.

### Validation and evidence

- Production build passed. PHPUnit passed 91 tests with 4,005 assertions, JavaScript passed 27 tests and Pint passed 82 files. Six isolated CSRF probes returned 419. Form labels, error focus, dialog focus restoration, search, pagination and locale navigation passed.
- Chromium rendered 648 combinations across 14 viewport sizes, two themes and both locales. All 64 pages were covered at 320, 390 and 1366 pixels, with representative routes at other sizes. Checked 174 link targets. No document overflow. All 18 component width warnings came from deliberately cropped hero artwork. The new `tests/Browser/service-journey.mjs` exercised all 30 stages in both languages at 320 and 1366 pixels, including keyboard navigation and reduced motion at 320.
- At 390 px the English homepage shortened from 5,342 to 4,947 px and Arabic from 5,019 to 4,689 px. Gzipped main JavaScript rose from 109.43 to 111.70 kB and main CSS from 12.43 to 12.90 kB. Local Chromium samples with 4× CPU throttling and 80 ms latency recorded mobile home LCP of 1,588 ms English and 788 ms Arabic. CLS was zero across six samples. Arabic mobile p95 frame interval reached 50 ms and English desktop LCP rose from 196 to 248 ms. These single runs with local assets exclude external fonts. Verify smoothness on physical devices and test WebKit and Firefox before release.
- Open `D:/zflow-solutions-review/03e-plus/review.html` for paired Chrome-playable recordings and scene comparisons. English desktop runs 16.88 → 25.56 seconds, Arabic mobile 14.96 → 28.28 and reduced-motion English mobile 15.16 → 28.24. The extended recordings include example selection and human review. Reference captures, screenshots and WebM files are outside Git and the public origin.
- [English preview](https://chassis-myrtle-clause-heavily.trycloudflare.com/en) and [Arabic preview](https://chassis-myrtle-clause-heavily.trycloudflare.com/ar) serve `app-Dv1drK8D.js` and `app-ByGmG7AB.css`. All 64 page props matched the previous snapshot after excluding the new workflow translations. Local and HTTPS verification covered 64 pages, 43 assets, Inertia search and six rejected POSTs (405). Chrome exercised the review step in both languages and themes without sign-in. Disabled form fields, the booking notice and noindex remain active. Environment, Git, audit, snapshot, alias and unpublished project paths returned 404.
- The temporary tunnel and read-only Windows origin remain running. Both PHP test listeners were stopped. No push or production deployment.
