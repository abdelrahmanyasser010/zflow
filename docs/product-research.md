# Product Detail Pages — Research Log

Sources checked and verification dates for the Zoho product detail pages
(`/zoho/crm`, `/zoho/books`, `/zoho/creator`). Content is written from these
public sources in original words; nothing is copied from WanasApps (used for
information-architecture inspiration only).

All URLs verified **2026-10-12** (HTTP 200 via direct request unless noted).

## Zoho CRM (`/en/zoho/crm`)

| Source | URL | Notes |
|---|---|---|
| Zoho CRM (official) | https://www.zoho.com/crm/ | Product positioning, AI/omnichannel claims (page serves localized variant; verified via `/us/crm` too) |
| Salesforce Sales Cloud | https://www.salesforce.com/sales/ | Positioning: sales automation + AI (`/products/sales-cloud` 404s; correct page is `/sales/`) |
| HubSpot CRM | https://www.hubspot.com/products/crm | Positioning: free CRM, ease of use |
| Microsoft Dynamics 365 Sales | https://www.microsoft.com/en-us/dynamics-365/products/sales | Positioning: CRM with insights/automation inside Microsoft stack |

Feature notes: Blueprints and Zia AI are documented Zoho CRM capabilities that
vary by edition — marked "available in higher editions" on the page rather
than claiming a specific edition. Pricing is described qualitatively; exact
prices intentionally omitted (change frequently).

## Zoho Books (`/en/zoho/books`)

| Source | URL | Notes |
|---|---|---|
| Zoho Books (official) | https://www.zoho.com/books/ | Invoicing, reconciliation, VAT, multi-currency, inventory mentions verified on-page |
| QuickBooks Online | https://quickbooks.intuit.com/ | Positioning: small-business accounting leader |
| Xero | https://www.xero.com/ | Positioning: bank/accountant/app connectivity; unlimited users claimed on their marketing |
| FreshBooks | https://www.freshbooks.com/ | Positioning: invoicing + time tracking for service businesses |

Notes: payroll availability by country intentionally described as
variable/needs verification. Expense module vs. Zoho Expense split documented
on the page. No specific tax-compliance claims beyond "configurable tax
handling; verify jurisdiction during setup".

## Zoho Creator (`/en/zoho/creator`)

| Source | URL | Notes |
|---|---|---|
| Zoho Creator (official) | https://www.zoho.com/creator/ | Low-code positioning, AI-assisted build claims |
| Microsoft Power Apps | https://www.microsoft.com/en-us/power-platform/products/power-apps | Positioning: low-code app builder for Microsoft 365 |
| Quickbase | https://www.quickbase.com/ | Positioning: dynamic work / process management platform |
| Mendix | https://www.mendix.com/ | Positioning: fastest/easiest low-code for enterprise apps |

Notes: Deluge scripting, customer portals, offline mobile capture and
role-based permissions are documented Creator capabilities. Competitor rows
describe publicly documented positioning only.

## Claims intentionally NOT made

- No ZFlow client projects, statistics, ratings, testimonials or partner-tier
  claims (none verified in company sources).
- No fixed implementation timelines; no local regulatory-compliance promises
  without jurisdiction verification.
- No exact pricing figures — models described qualitatively and flagged as
  changing.

## Backlog (not yet published — do not bulk-publish without research)

Remaining candidates from the approved catalog once each is researched to the
same standard: Desk, Inventory, People, Analytics, Flow, Campaigns, Zoho One,
Workplace (bundles), and the rest of `productCategories` in
`resources/js/data/products.js`. Publishing a page requires: route allow-list
entry (`config/products.php`), full EN/AR content, verified competitor
research, and this log updated.
