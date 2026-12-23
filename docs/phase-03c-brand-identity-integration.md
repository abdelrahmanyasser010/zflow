# Phase 03C | Official ZFlow branding

15 December 2026 · hossam-changes · Local implementation `5faebafb3563ec2c76722f5aa223482d7668f1c5`

## Artwork and placement

The two owner-approved transparent PNGs supplied the pixels for these exports. Cropping and downsampling retain the source proportions and gradients. WebP keeps the artwork compact without tracing the lettering. Only the navy ZFlow lettering changes to white for dark surfaces.

| File under `public/images/brand/` | Use |
| --- | --- |
| `zflow-light.webp` | 960 × 168 horizontal logo for light backgrounds and Organization metadata |
| `zflow-dark.webp` | 960 × 168 horizontal logo on the navy navigation and footer |
| `zflow-icon.webp` | 512 × 491 standalone Z in the homepage illustration |
| `favicon-16.png`, `favicon-32.png`, `favicon-48.png` | Transparent square tab icons |
| `apple-touch-icon.png` | 180 × 180 touch icon |

The empty `public/favicon.ico` now contains the three favicon sizes. `resources/views/app.blade.php` declares the PNGs and touch icon.

Under `resources/js/Components/`, the new `BrandLogo.vue` supplies an accessible, left-to-right homepage link in the current locale and a decorative icon for SVG illustrations. `Navbar.vue` replaces the letter tile and text on desktop and mobile. The mobile dropdown keeps that same bar visible. `Footer.vue` replaces the text treatment. Both surfaces stay navy in both themes, so both use the dark-background artwork. `services/ServiceHero.vue` replaces the central homepage Z and retains the family icons. No separate consultation, loading or error-page logo needed replacing.

Under `app/Http/Controllers/`, `Controller.php` supplies the shared Organization data. `PageController.php` uses it for the homepage publisher and service provider. `PortfolioController.php` uses it for the project creator. Other SEO fields and business logic remain unchanged.

## Verification

The isolated WSL copy used the existing dependencies and a fresh Vite production build. The original working directory's development server settings were left alone.

| Chromium viewport | English light and dark | Arabic light and dark | Navbar logo width in pixels, EN / AR |
| --- | --- | --- | --- |
| 320 | Pass | Pass | 140 / 129 |
| 390 | Pass | Pass | 182 / 171 |
| 768 | Pass | Pass | 208 / 208 |
| 1024 | Pass | Pass | 208 / 208 |
| 1280 | Pass | Pass | 176 / 176 |
| 1440 | Pass | Pass | 176 / 176 |

All 24 homepage checks passed with a 58px bar, no horizontal overflow, overlapping navigation groups, broken images, Vue warnings or runtime errors. Both links kept the current locale. Mobile menu open and Escape worked below 1280px. Reduced padding at the narrowest widths gave the wordmark 28px more space at 320px. A delayed image response left the navbar logo bounds unchanged. Chromium requested the 32px favicon, and all four linked PNGs decoded at their declared dimensions. Refresh checks passed.

| Regression check | Result |
| --- | --- |
| `vendor/bin/phpunit` | 91 tests, 4,005 assertions passed |
| `npm test` | 26 tests passed |
| `vendor/bin/pint --test` | 82 files passed |
| `npm run build` | Passed |
| Production sitemap render | 64 URLs including 18 projects in each language |
| Existing Cloudflare Quick Tunnel | Same hostname, HTTPS 200, 64 pages and 43 assets verified |

The preview serves rendered pages and an allowlist of assets from an isolated loopback process. The page props outside SEO matched the previous preview. No database, mail or submission backend is connected. All six localized POST checks returned 405. Noindex headers and page metadata were verified. No push or deployment occurred.

## Screenshots and limits

[Desktop navbar](phase-03c-screenshots/desktop-navbar.png) · [Mobile menu](phase-03c-screenshots/mobile-navbar.png) · [English homepage](phase-03c-screenshots/homepage.png) · [Arabic dark homepage](phase-03c-screenshots/homepage-ar-dark.png) · [Footer](phase-03c-screenshots/footer.png)

Screenshots show the isolated production build with external font requests blocked, so fallback typefaces may differ from online rendering. The browser checks used Chromium. Safari, physical iOS home-screen behavior and other browser engines remain unverified. The public preview expires when the local tunnel stops.
