# Phase 03G — Company introduction

16 December 2026 · `hossam-changes` · baseline `fce9699`

The introduction between Hero and Our Expertise now explains how ZFlow combines business understanding with engineering. It uses the supplied English and Arabic copy, a two-column layout from 768 px, a stacked mobile layout and a localized About link. The label, headline, paragraph and link enter once with the existing scroll directive. A short SVG line draws beside the label. Focus and hover extend the underline. Reduced motion keeps the composition static.

Only `resources/js/Pages/Home.vue` and the two `lang/{en,ar}/site.php` files changed in the application. No dependency, portfolio approval, hero, navigation or other section changes.

## Verification

- Chrome captured 20 before and 20 after screenshots at 320, 390, 768, 1366 and 1920 px across English, Arabic, light and dark modes. Open `D:\zflow-solutions-review\03g\review.html` to compare. These are browser viewport tests.
- No horizontal overflow, section height change during the reveal, console warnings or page errors appeared in the matrix. The CTA accepted focus throughout. Enter reached the correct localized About page at 1366 px in both themes and languages. Both languages completed the entrance sequence with no ongoing animation and triggered none with reduced motion.
- Production build, 91 PHP tests with 4,087 assertions, 27 JavaScript tests, Pint on 82 files and Git whitespace checks passed.
- Verified the refreshed [English](https://chassis-myrtle-clause-heavily.trycloudflare.com/en) and [Arabic](https://chassis-myrtle-clause-heavily.trycloudflare.com/ar) temporary preview. External checks covered 64 pages and 43 assets. All six submission checks stayed blocked. Noindex remained active and all eight restricted paths returned 404, including a pending project image and the contact sheet.

The temporary preview depends on the local server and tunnel. No push or production deployment.
