# Controlled release checklist

Use one copy per target. An unchecked box requires evidence or a recorded exception from the responsible owner. No deployment is authorized by this file.

**Record** — target ______ · release SHA ______ · artifact digest ______ · previous artifact ______ · operator ______ · approver ______ · date/window ______ · rollback lead ______ · evidence location ______

## Local evidence from Phase 04A

- [x] Locked build and regression suites passed locally. See the [implementation report](phase-04a-production-readiness.md) for exact coverage.
- [x] SQLite tests and an isolated PostgreSQL 18.1 rehearsal passed within their documented scope.
- [x] Verified 18 bilingual public projects, 38 portfolio sitemap URLs and protection of private inputs.

## Before private staging

- [ ] Release engineer verifies remote access, current divergence, review approvals, clean revision, latest audits and hosted PHP matrix on that revision.
- [ ] Security owner confirms prior credential activity review, restricted incident records and workstation credential storage disposition.
- [ ] Platform owner selects isolated host, HTTPS domain, trusted ingress, supported runtime and database. Deny public staging access and indexing, including static files.
- [ ] Confirm staging-only encrypted secrets, sample data, capture-only email, blocked unapproved egress, separate cache and queue, backups and a recovery owner.
- [ ] Confirm document root, permissions, no private files, no hot file, no debug, proxy/header behavior and no production connections. Rehearse the [runbook](production-deployment-runbook.md).

## Before public production

- [ ] Database operator records actual server version, approved changes, current backup and tested restore time, collision preflight, concurrent submission and acceptance outcomes, rollback rehearsal and safe release window.
- [ ] Delivery owner accepts pending versus confirmed wording, competing pending requests, ten-minute inquiry deduplication, timezone and slot rules. Assign staff for acceptance conflicts and unnotified historical records.
- [ ] Verify authenticated sender, recipient ownership, approved staging receipt, retries, worker interruption, queue restarts, failed-job alerts, provider reconciliation and scheduler monitoring.
- [ ] Review HTTPS forwarding, secure session flags, CSRF, header policy, restricted logs, retention, RPO/RTO, on-call contacts, incident procedure and rollback criteria.
- [ ] Verify all public navigation, localized content and metadata, sitemap and robots on the real origin. Approve performance budgets, physical-device, assistive technology and browser results.
- [ ] Record go/no-go, two-person cutover responsibility, observation window and approval to deploy separately.

## Owner and editorial sign-off

- [ ] Approve the Phase 03B English and Arabic service positioning, hero copy, six service families, AI and mobile scope, contact interests and existing consultation routing. Verify both new routes per locale, 64 sitemap URLs and service links on the approved build.
- [ ] Confirm which AI workflows are commercially available, permitted data sources, human approvals, privacy, monitoring and fallback responsibilities. Treat examples as illustrative. Any future processing or provider integration requires separate approval.
- [ ] Confirm mobile platforms and maintenance terms, SaaS, UI/UX and API scope, BI reporting, hosting, deployment and recovery responsibilities. Keep advanced analytics, DevOps and unapproved cloud or security offerings out of published claims. See the [Phase 03B approval list](phase-03b-service-expansion-and-brand-positioning.md).

- [ ] Approve English and Arabic copy, company identity, contacts, locations, service descriptions, vendor claims and external destinations including Zoho, YouTube and WhatsApp.
- [ ] Record previously confirmed team attribution for 18 projects and approve the final wording. Keep parcel operations anonymous. Approve neutral Dorar wording or supply authoritative details. CNC stays excluded pending separate permission.
- [ ] Keep all 542 inventory images blocked unless exact rights, privacy screening, redactions, project association and final derivatives are explicitly cleared. Obtain separate approval for social imagery, logos and product links. Existing original artwork can remain without those additions.
- [ ] Approve bilingual privacy terms, responsible entity and contact, collection purposes and legal basis, user rights, retention and deletion including backups, recipients, providers, transfers and WhatsApp URL exposure. Obtain qualified legal review.

## After approved cutover

- [ ] Record deployed SHA, migration status, smoke results, live worker and cron evidence, queue age, synthetic checks and error rates. Confirm no unintended sends or indexing.
- [ ] Release lead records acceptance or rollback, open issues, named follow-up owners and next backup verification.
