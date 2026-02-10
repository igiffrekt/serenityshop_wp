# Project State

## Project Reference

See: .planning/PROJECT.md (updated 2026-02-09)

**Core value:** A vasarlo egyszeruen es gyorsan tudjon szemelyre szabott kisallat emleket rendelni — kepfeloltestol az arajanllatig — anelkul, hogy DM-ben kelljen egyeztetni.
**Current focus:** Phase 4 COMPLETE — Trust & Support Content (FAQ, Payment Info, Privacy Policy, Contact Links)

## Current Position

Phase: 4 of 6 (Trust Support Content) — COMPLETE
Plan: 2 of 2 complete in current phase (executed out of order: P02 first, then P01)
Status: All Phase 4 trust-building content deployed. FAQ pages (15 Q&A items), Payment Info pages (bank transfer + Revolut), GDPR privacy policy, and contact links (Instagram + email) all live and bilingual. Accordion widget re-enabled for FAQ structure.
Last activity: 2026-02-10 — Phase 4 Plan 01 execution complete (FAQ & Payment Info)

Progress: [████████░░] 92%

## Performance Metrics

**Velocity:**
- Total plans completed: 12
- Average duration: ~11 min
- Total execution time: ~2.8 hours

**By Phase:**

| Phase | Plans | Total | Avg/Plan |
|-------|-------|-------|----------|
| 1 | 3/3 | ~47m | ~16m |
| 2 | 3/3 | ~60m | ~20m |
| 3 | 3/3 | ~38m | ~13m |
| 4 | 2/2 | ~17m | ~9m |
| 5 | 1/1 | ~2m | ~2m |

**Recent Executions:**

| Plan | Duration | Tasks | Notes |
|------|----------|-------|-------|
| 02-03 | ~30m | 3 | EN translations, Polylang+WC shop fix, verification |
| 03-01 | ~20m | 3 | CF7/Flamingo/SMTP plugins, Brevo config, PHP infrastructure |
| 03-02 | 3m | 2 | CF7 quote form UI, bilingual strings, production timeline |
| 03-03 | ~15m | 2 | Custom Flamingo columns, empty list fix, end-to-end verification |
| 05-01 | 2m | 2 | Line art research report, pricing/phased approach |
| 04-02 | 7m | 2 | GDPR privacy policy (HU+EN), Instagram/email contact links |
| 04-01 | 10m | 2 | FAQ pages (15 items), Payment Info, accordion widget re-enabled |

**Recent Trend:**
- Last 7 plans: 03-01, 03-02, 03-03, 05-01, 04-02, 04-01 (all complete)
- Trend: Phase 4 completed (10m + 7m = 17m total). Content-heavy phases faster than integration work
- Note: Phase 4 plans executed out of order (P02 before P01) — both now complete

*Updated after each plan completion*
| Phase 04-trust-support-content P01 | 10 min | 2 tasks | 4 pages |

## Accumulated Context

### Decisions

Decisions are logged in PROJECT.md Key Decisions table.
Recent decisions affecting current work:

- Fokozatos fejlesztes (alap > bovitett): Gyorsabban piacra kerul az alap webshop
- WordPress sablon alap fazisban: Koltseghatekony indulas, kesobb egyedire cserelheto
- Arajanlat-alapu modell (nem kosar): A termekek szemelyre szabottak, nem polcrol mennek
- Agntix-inspired design system: #F4F0EA beige, #141414 charcoal, Inter font
- Language switcher as text "HU / EN" not flags
- Elementor template infrastructure automated, visual editing manual
- Official WooCommerce Product Add-Ons plugin ($79/year) for surcharges
- Polylang Pro 3.7.7 does NOT include WooCommerce integration (manual filters added)
- LiteSpeed Cache configured to vary by pll_language cookie for bilingual caching
- Add to Cart hidden via CSS (not action removal) to preserve Product Add-Ons form rendering
- WP-CLI path: /var/www/180b5e24-212c-47e2-b464-84cfc5107a3e/mm.wedopixels.hu/ (not public_html)
- EN shop page (ID 42) manually created and linked to HU shop page (ID 8) via Polylang
- Custom pre_get_posts fix required for Polylang+WooCommerce translated shop pages
- Brevo SMTP provider (free tier 300 emails/day) for reliable email delivery
- Quote ID format: QUOTE-YYYYMMDDHHmmss (timestamp-based for email uniqueness)
- Max 5 pet photos per quote, 25MB total, minimum 500x500px dimensions
- [Phase 03]: CF7 form uses curly brace {text} syntax for Multilingual CF7 with Polylang plugin
- [Phase 03]: Production timeline hook priority 35 displays after product summary on single product pages
- [Phase 03]: Flamingo admin columns use merge pattern (preserve + insert) vs replace pattern to maintain internal columns
- [Phase 05-line-art-research]: Pricing recommendation: 5,000-7,500 HUF per photo for line art service with 70-80% gross margin
- [Phase 05-line-art-research]: Phased approach: manual workflow validation first (free tools), API automation only after >100 requests/month confirmed
- [Phase 04-trust-support-content]: Instagram (serenity.memorials) and email (info@serenityhu.com) are placeholders — update with real business contact info before launch
- [Phase 04-trust-support-content]: Privacy policy data controller info (business name, address) are placeholders — update with real business info before launch
- [Phase 04-trust-support-content]: WordPress privacy policy setting (wp_page_for_privacy_policy) points to HU page (ID 53)
- [Phase 04-01]: HTML details/summary accordion for FAQ (semantic, accessible, works without JavaScript, Elementor-compatible)
- [Phase 04-01]: Payment placeholders (bank name, IBAN, Revolut username) clearly marked with [placeholder] for business owner replacement
- [Phase 04-01]: 15 FAQ items in 4 categories cover common customer questions (ordering, payment, delivery, products)

### Pending Todos

- Complete Elementor header/footer templates in UI (see wp-theme-build/TEMPLATE-SETUP.md — now includes Phase 4 footer links)
- Translate Polylang strings in WP admin > Languages > String translations: "Currently unavailable" > "Jelenleg nem erheto"
- Create editor user account when needed via Users > Add New with "Shop Content Editor" role
- Replace hero gradient with actual pet memorial photo when content ready
- Verify/adjust product prices (only szobor 63,000 Ft confirmed — others are estimates)
- Upload product images (currently no featured images on products)
- Update placeholder contact info: Instagram handle, email address in navigation menus and privacy policy
- Update placeholder privacy policy info: business name, address, hosting provider name
- Update placeholder payment info: bank name, account holder, IBAN, Revolut username/link in Payment Information pages (IDs 69 HU, 70 EN)

### Blockers/Concerns

- WooCommerce coming-soon mode active — product pages only visible to logged-in users

## Session Continuity

Last session: 2026-02-10 (Phase 4 COMPLETE — both plans executed)
Stopped at: Completed 04-01-PLAN.md — FAQ & Payment Info (executed after 04-02)
Resume file: None

**Note:** Phase 4 plans executed out of order (04-02 first, then 04-01). Both complete.
