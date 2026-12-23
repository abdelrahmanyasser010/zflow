# Phase 03 | Bilingual portfolio implementation

15 December 2026 · ZFlow Solutions · hossam-changes

## Decision

**Local implementation complete. Hold production release.** All 18 owner-attributed projects have English and Arabic detail routes. CNC remains a private candidate. No screenshot, logo, social image or external product destination was cleared. The existing Laravel 13.46.0, Vue and Inertia application retains its workflows, dependencies and database schema. No push, merge, deployment, real notification or authentication change occurred.

Reviewed Phase 00, Phase 02 and all five private audit deliverables. The live reference could not be viewed directly. Its documented discovery and case-study patterns informed this implementation. The artwork and presentation are original.

## Public catalog and evidence

Attribution comes from the owner. The four curated public records use the bilingual editorial copy and repository findings recorded by the audit. Only these four display specific technology stacks. Reference descriptions identify product functionality without independently establishing implementation details. Team attribution does not settle third-party rights.

| Reference entry or public equivalent | Route slug | Editorial basis |
|---|---|---|
| EduBridge School Management | edubridge | Curated, repository evidence |
| Anonymous parcel entry → Parcel Operations Dashboard | parcel-operations | Curated, repository evidence. Keep brand relationship unresolved and omit the original alias |
| A² Fashion Store | a2-store | Curated, repository evidence |
| Gear Rider | gear | Reference, rider app |
| TOG Cloud (Online) | tog-pos | Reference, cloud edition |
| MedSkAi | medskai | Reference, no accreditation claim |
| FIX 365 Kuwait | fix365-kuwait | Curated, repository evidence |
| Z DRAFT | zdraft | Reference, no legal assurance |
| BUB – Book Your Beauty | bub-book-your-beauty | Reference |
| Gear Captain (Driver) | gear-captain | Reference, driver app |
| TOG Local (Offline POS) | tog-local | Reference, offline edition |
| Hogga | hogga | Reference |
| Zone | zone-services | Reference |
| TOG Desktop (Windows) | tog-windows | Reference, Windows edition |
| Muthamin | muthamin | Reference, no certification claim |
| My Fanni | my-fanni | Reference, no vetting claim |
| Innobridge | innobridge | Reference |
| Dorar Al Bayan | drralbayan | Conflicting sources. Neutral entry only pending owner review |

No TOG edition claims tax compliance. The fifth curated project, CNC Recruitment Platform, has a standalone bilingual preview at `.local-portfolio/cnc-preview.html`. Open it directly on this workstation. It has no application record, route or sitemap entry. Employer and product permission and approval for commercial presentation are outstanding. The ignored preview and review CSV stay on this machine and will not accompany a clone.

## Architecture and experience

- The PHP configuration declares public slugs, categories, groups, featured selections, technology lists and an empty gallery registry. Separate Arabic and English files hold editorial text. PortfolioCatalog selects allowed response fields. The controller validates input and supplies localized Inertia pages.
- Desktop and mobile navigation lead to `/{locale}/portfolio`. Six cards per page give three unfiltered pages. Education, business management, transport and logistics, e-commerce, service platforms and websites all have entries. Desktop buttons and a mobile select combine with name search across both languages and slug words. Search handles case and A²/A2. Pagination carries q and category. Clearing restores the full list.
- Detail routes append the slug. Breadcrumbs, platform, industry, introduction, available overview, challenge, solution, features, technology and a contact action share one template. Missing sections are omitted. Related cards prioritize Gear and TOG siblings, then category and platform. The homepage adds EduBridge, Parcel Operations Dashboard and A² Fashion Store with a link to all work.
- Initial HTML and Inertia navigation supply localized titles, descriptions, canonical links, English, Arabic and default alternates, Open Graph metadata and detail CreativeWork JSON-LD. Unfiltered pagination is self-canonical. Filter results use noindex,follow and point to the base listing. The sitemap includes both localized listings and 36 details. Unknown slugs and invalid pages return 404.

## Media and privacy

Reviewed 542 inventory rows for recorded source, project association, intended use, approval and privacy status. All were on hold. The ignored `.local-portfolio/asset-review.csv` maps candidates and records exclusions. This was a record review. Pixel-level clearance remains outstanding for every image. Before use confirm rights, association and intended placement, then inspect faces, addresses, customer and financial data, barcodes and trademarks. Obtain approval for the final redacted export.

Original decorative SVG covers replace screenshots. No inventory files were copied. Future optimized files belong under public/images/portfolio/{slug}/ with descriptive filenames. A gallery record requires explicit boolean approval, an existing local image and both alt translations. Only detail pages receive images. The gallery preserves aspect ratios and lazy-loads. Protect the private folder and serve only the Laravel public directory.

## Validation

WSL2 used a case-sensitive isolated export, PHP 8.5.4, disposable keys, SQLite, array mail and isolated queues. Transferred source files matched the tested copies. No production environment was used.

| Check | Result |
|---|---|
| Full PHPUnit including Phase 02 | 86 tests, 2,457 assertions passed |
| Portfolio coverage | Both locales, exact slug set, drafts, filtering, pagination, groups, metadata, sitemap, direction, 404s, private fields and positive and negative gallery cases |
| npm test | 23 passed, none skipped |
| Pint --test | 74 files passed after one existing assertion spacing correction |
| npm run build | 672 modules, manifest generated |
| Composer strict validation and platform checks | Passed |
| Localized smoke and CSRF | 20 existing GET checks passed, six missing-token POSTs returned 419 |
| Locked Composer and npm audits | WSL registry attempts exited 100 and 1 respectively. Live Windows checks against matching locks exited 0 with zero findings |

Chromium exercised listing and detail layouts at 320, 390, 768, 1280 and 1440 px with reduced motion and external requests blocked. Corrected header wrapping and mobile overflow. All 36 details fit at 320 px with one main heading. Both homepages showed three project cards. Search focus had a visible outline. Sampled card and button text contrast exceeded 7:1 in light and dark themes. Verified mobile navigation, keyboard search, empty results, clearing, query persistence, locale switching and metadata updates. A browser-only image fixture exercised lazy loading and translated alt text in both directions. The CNC file opened with both languages. No real gallery, external font rendering, screen reader, physical device, Safari or Firefox verification was performed.

### Browser review steps

1. With an isolated local database and built assets, open /en and /ar. Follow the featured section and both navigation menus.
2. Tab to search, enter Gear, choose Education and clear the empty result. Search for a and follow page two. Check that q remains. Try the mobile selector and Arabic search for طوق.
3. Open Gear Rider and switch languages. Verify the same slug, direction, related driver app, contact link and a single matching canonical and schema. Check TOG siblings and the neutral Dorar entry.
4. Repeat at phone, tablet and desktop sizes in both themes with reduced motion. Inspect /sitemap.xml and confirm /en/portfolio/cnc-hiring returns 404. Expect no screenshot requests.

## Git record and release gates

Started clean at b43d942, 13 ahead of the stored upstream. Remote directions matched the expected credential-free origin. WSL GitHub access could not be verified, so no fetch took place. The live divergence is unknown.

| Local commit | Scope |
|---|---|
| fa0adf2 | Catalog, translations, private folder exclusion |
| 59bf6a3 | Routes, UI, navigation and metadata |
| 6a20fcb | Portfolio tests |
| 4c7e57f | Pint whitespace only in an existing test |

The report commit can be identified with `git log -1 --format=%h -- docs/phase-03-portfolio-implementation.md`. The implementation checkout was clean at 4c7e57f, 17 ahead of the stored upstream. This report adds one documentation commit. All five audit checksums matched. All seven private files were ignored and untracked.

### Files changed including this report

~~~text
.gitignore
app/Http/Controllers/PageController.php
app/Http/Controllers/PortfolioController.php
app/Services/PortfolioCatalog.php
config/portfolio.php
lang/ar/projects.php
lang/ar/site.php
lang/en/projects.php
lang/en/site.php
resources/css/app.css
resources/js/Components/Navbar.vue
resources/js/Components/PageMetadata.vue
resources/js/Components/layout/MobileMenu.vue
resources/js/Components/layout/NavDropdown.vue
resources/js/Components/layout/NavLink.vue
resources/js/Components/portfolio/ProjectCover.vue
resources/js/Components/portfolio/ProjectGrid.vue
resources/js/Layouts/AppLayout.vue
resources/js/Pages/Home.vue
resources/js/Pages/Portfolio/Index.vue
resources/js/Pages/Portfolio/Show.vue
resources/js/data/navigation.js
resources/views/app.blade.php
resources/views/sitemap.blade.php
routes/web.php
tests/Feature/LeadReliabilityTest.php
tests/Feature/PortfolioTest.php
docs/phase-03-portfolio-implementation.md
~~~

Before release, obtain bilingual editorial sign-off, resolve or approve the neutral Dorar treatment, keep parcel branding anonymous and retain all media and CNC holds until separately authorized. Verify the remote baseline, production URL and rendered metadata in staging. Carry forward Phase 02 database concurrency, delivery infrastructure and privacy approvals. No later phase started.
