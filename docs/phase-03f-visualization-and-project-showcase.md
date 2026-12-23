# Phase 03F — Visualization and project showcase

16 December 2026 · Local implementation `829386d755929e4465db9e7dde8dc7fec653ea37` on `hossam-changes`

## Design and scope

Repeated abstract covers obscured the differences between applications. The new Our Work layout alternates wide lead entries and paired studies. Each link identifies the industry, platform, project and business purpose. On narrow screens the content stacks. Projects without cleared images lead with a typographic title. Search, filters, pagination, localized routes and approved case study text remain intact. The homepage still excludes the project showcase. The approved hero, navigation and conversion journeys remain intact.

The design draws on [Bakken & Bæck](https://bakkenbaeck.com/) for image scale, [STX Next](https://www.stxnext.com/portfolio) and [Code95](https://code95.com/projects/) for sector and scope, [Cuberto](https://cuberto.com/) for short transitions and [Zid](https://zid.sa/en/) for connected product explanations. The fresh [Believe Agency](https://believe-agency.net/projects) request failed. Earlier rendered references informed the use of visible captions on touch screens. No reference artwork or code was imported.

## Evidence and permission

Reviewed all five private audit documents, the repository inventory, the original project repositories and the reference portfolio. All 542 indexed images decoded for visual review. No demonstration recording was selected. The private contact sheet maps each derivative to its inventory ID, source group, role, treatment and dimensions. Its first image per project is the proposed cover. It stays outside Git alongside the review copies.

All 18 covers and 18 secondary images remain pending publication and privacy approval. The reference portfolio supplied 35 selections and the original A2 repository supplied one product image. Public availability does not establish permission. Source paths, private project evidence and candidate binaries remain outside the website and this report.

| Project slugs | Reference portfolio selections and outstanding evidence |
| --- | --- |
| edubridge, parcel-operations | Two summary crops each. Verify aggregate data clearance. Conflicting branding requires confirmation for the anonymous parcel study. |
| a2-store | Storefront cover plus original repository photography. Confirm image rights. |
| gear, medskai, zdraft | Two views each. Selected controls and product screens avoid personal records. |
| bub-book-your-beauty, hogga, zone-services, my-fanni | Three views each. Preserve original product compositions or use a simple phone frame. |
| fix365-kuwait, gear-captain, muthamin, innobridge | One usable cover each. Request additional clean gallery images. |
| tog-pos, tog-local, tog-windows | Two candidates each. Shared product artwork requires edition confirmation. A native Windows screen is still missing. |
| drralbayan | Two provisional storefront crops. Subject conflicts with the neutral description. Confirm association or replace both. |

All 18 still need public clearance. Dorar Al Bayan stays neutral, Parcel Operations stays anonymous and CNC Hiring remains unpublished. Candidate crops exclude visible contact details, customer rows, identifiers and sensitive controls where encountered. Human review of the final crops and rights remains necessary. No synthetic screens were created. No original files were edited.

## Rendering and interaction

The server supplies dimensions, localized alt text and optional smaller sources for approved images only. It checks local filenames, image type, dimensions and smaller-variant proportions. Only cleared files belong in the public directory. The private loopback server supplies its own allowlisted derivatives to the compiled frontend without changing application approvals.

The case study opens with the primary visual and retains the overview, challenge, solution, verified features, technologies, related work and contact link. Thumbnail buttons change the primary view. A native dialog supports enlargement, translated controls, RTL-aware arrow keys, Escape and focus return. Short mask reveals and a 1.8% hover zoom replace repeating project animations. Reduced motion disables these effects.

The service journey now uses CRM, Inventory, Creator and Books artwork from the existing product library, explicit API lettering and server and cloud symbols. The AI sequence connects requests, approved knowledge, agents, review and integration. Analytics remains illustrative. Mobile retains its conceptual journey while screenshots await clearance.

## Validation

- Isolated production build passed. Main JS gzip size fell from 115.05 to 111.95 kB. The private WebP set totals 1,851,780 bytes across 36 primary files and 22 smaller variants. The longest exported edge measures 1456 px. Important visuals load eagerly and later images use lazy loading. The public preview downloads no candidate images.
- PHP passed 91 tests with 4,087 assertions, including portfolio, metadata and sitemap coverage. JavaScript passed 27 tests. Pint passed across 82 files. Git whitespace checks passed.
- Public build browser matrix passed 648 render checks over 14 viewport sizes, both languages and themes, including reduced motion. Checked all 36 localized detail routes, 64 titles, canonical metadata, 174 link targets, image decoding and overflow. Wider coverage concentrated on key pages.
- Private Chrome checks passed 72 detail visits across 320, 768, 1366 and 1920 px, alternating themes and exercising both languages. Verified image loading, localized captions, touch and keyboard enlargement, arrow navigation, Escape and focus return. No recorded warnings or page errors. Four return trips left no open dialog or remaining document animations. This lifecycle smoke test did not measure heap usage.
- English and Arabic category, page and search interactions passed. Gear returned two results. All 36 contact sheet images decoded. Desktop and mobile recordings played back for about 11 seconds each. Browser emulation was used for mobile.

## Delivery

Implementation files include `app/Services/PortfolioCatalog.php`, both `lang/{en,ar}/site.php` files, `resources/css/app.css`, Vue components ProjectGrid, ProjectCover, ProjectGallery and ServiceJourney, `Pages/Portfolio/Show.vue` and `tests/Feature/PortfolioTest.php`. This report follows in a separate local documentation commit. No push or production deployment. WSL could not reach GitHub on port 443 for fetch. No authentication or networking changes.

The private review directory contains the contact sheet, local-only preview, before and after screenshots and two WebM recordings. The [temporary public preview](https://chassis-myrtle-clause-heavily.trycloudflare.com/en/portfolio) retained its hostname. External verification passed for 64 pages and 43 assets, the new bundle, noindex headers and six blocked submission checks. Private image, contact sheet, audit, environment, Git, snapshot data and unpublished project probes returned 404. Both previews depend on the local host remaining available.
