---
phase: 04-trust-support-content
plan: 01
subsystem: content
tags: [wordpress, polylang, faq, payment-info, trust-building, bilingual-content]

# Dependency graph
requires:
  - phase: 01-wordpress-foundation-setup
    provides: WordPress infrastructure with Polylang bilingual setup
  - phase: 02-bilingual-product-catalog
    provides: WooCommerce products and navigation menus
provides:
  - Bilingual FAQ pages with 15 Q&A items in accordion format
  - Bilingual Payment Information pages with bank transfer and Revolut details
  - Navigation menu integration for FAQ and Payment Info pages
  - Elementor accordion widget re-enabled for future use
affects: [04-02-trust-content-enhancement, customer-trust, conversion-rate]

# Tech tracking
tech-stack:
  added: [html-details-summary-accordion]
  patterns: [semantic-html-accordion, bilingual-support-pages, placeholder-marking]

key-files:
  created:
    - WordPress pages (server-side): GYIK (ID:55), FAQ (ID:56), Fizetesi informaciok (ID:69), Payment Information (ID:70)
  modified:
    - wp-theme-build/hello-child/functions.php

key-decisions:
  - "Used native HTML details/summary for FAQ accordion (works without JavaScript, accessible, Elementor-compatible)"
  - "Marked payment placeholders clearly with [placeholder] for business owner to replace"
  - "15 FAQ items in 4 categories (Ordering, Payment, Delivery, Products) covering common customer questions"
  - "Payment options limited to bank transfer and Revolut (no credit cards) per Hungarian market standard"

patterns-established:
  - "Server-side WordPress page creation via WP-CLI with Polylang language linking"
  - "Placeholder marking pattern for sensitive business data (IBAN, Revolut username)"
  - "Navigation menu integration via wp menu item add-post command"

# Metrics
duration: 10 min
completed: 2026-02-10
---

# Phase 4 Plan 01: Trust & Support Content Summary

**Bilingual FAQ and Payment Information pages created with 15 accordion Q&A items and structured payment details (bank transfer IBAN + Revolut) to reduce support queries and build purchase confidence.**

## Performance

- **Duration:** 10 minutes
- **Started:** 2026-02-10T22:57:18Z
- **Completed:** 2026-02-10T23:07:53Z
- **Tasks:** 2
- **Pages created:** 4 (2 FAQ, 2 Payment Info)

## Accomplishments

- Re-enabled Elementor accordion widget (removed from disabled widgets list in functions.php)
- Created bilingual FAQ pages: GYIK (HU, ID:55) and FAQ (EN, ID:56) with 15 Q&A items
- Created bilingual Payment Information pages: Fizetesi informaciok (HU, ID:69) and Payment Information (EN, ID:70)
- All 4 pages linked via Polylang for language switching
- Added all pages to navigation menus (HU menu ID:23, EN menu ID:24)
- Used semantic HTML details/summary elements for accessible, JS-free accordion functionality
- Marked payment placeholders clearly for business owner to replace with actual data

## Task Commits

Each task was committed atomically:

1. **Task 1: Create bilingual FAQ pages** - `a45af0f` (feat)
2. **Task 2: Create bilingual Payment Information pages** - `f466ead` (feat)

## Files Created/Modified

### Server-side (via WP-CLI)

- **GYIK page (HU, ID:55)** - 15 FAQ items in 4 categories with details/summary accordion structure
- **FAQ page (EN, ID:56)** - 15 FAQ items translated to English
- **Fizetesi informaciok page (HU, ID:69)** - Bank transfer IBAN, Revolut details, payment confirmation instructions
- **Payment Information page (EN, ID:70)** - English translation of payment options
- **Navigation menus updated** - Main Menu HU (ID:23) and Main Menu EN (ID:24) now include FAQ and Payment Info links

### Modified

- `wp-theme-build/hello-child/functions.php` - Removed `'accordion'` from `$unused_widgets` array (line 90) to re-enable Elementor accordion widget

## Content Structure

### FAQ Pages (15 items in 4 categories)

**Category 1: Rendeles / Ordering (5 items)**
1. How to order (quote form process, 1-2 day turnaround)
2. Production time (standard 2-10 weeks, rush options available)
3. Rush production options (Rush +20%, 1-2 weeks | Express +50%, 3-7 days)
4. Photo requirements (minimum 500x500px, max 5 photos, JPG/PNG/WebP)
5. Order modifications (before quote acceptance: anytime, after: email required)

**Category 2: Fizetes / Payment (3 items)**
6. Payment methods (bank transfer and Revolut)
7. Payment timing (after quote acceptance, before production starts)
8. Installment payment (email for custom arrangements)

**Category 3: Szallitas / Delivery (2 items)**
9. Delivery methods (personal pickup or courier)
10. Delivery cost (included in quote, calculated by method and address)

**Category 4: Termekek / Products (5 items)**
11. Available products (statue, urn, plaque, Funko Pop, keychain, lamp)
12. Custom painting (pet's exact colors for fixed surcharge)
13. Physical plaque size (15x10 cm standard, custom sizes available)
14. Line art plaque definition (vectorized drawing between plexiglass sheets)
15. Lamp options (warm/cool light, custom text engraving)

### Payment Information Pages

**Section 1: Fizetesi lehetosegek / Payment Options**
- Introduction text explaining payment after quote acceptance

**Section 2: Banki atutalas / Bank Transfer**
- Bank name: [placeholder]
- Account holder: [placeholder]
- IBAN: HU12 3456 7890 1234 5678 9012 3456 [placeholder]
- Reference: Quote ID (e.g., QUOTE-20260210143022)
- Processing time: 1-2 business days (instant with HIPS-compatible banks)

**Section 3: Revolut fizetes / Revolut Payment**
- Revolut username: @serenity_memorials [placeholder]
- Revolut.Me link: revolut.me/serenity [placeholder]
- Processing: Instant

**Section 4: Fizetes utan / After Payment**
- Send confirmation email to info@serenityhu.com with transaction proof
- Production begins once payment confirmed
- Contact email for questions

## Decisions Made

1. **HTML details/summary for FAQ accordion** - Native HTML solution is accessible, works without JavaScript, can be enhanced with Elementor later if needed, semantic and SEO-friendly
2. **15 FAQ items covering 4 categories** - Covers most common pre-purchase questions based on pet memorial industry patterns (ordering process, timeline, payment, products)
3. **Payment placeholders clearly marked** - All sensitive business data (bank name, account holder, IBAN, Revolut username) marked with [placeholder] and instructions to update with actual details
4. **Email address info@serenityhu.com** - Placeholder from research, business owner should verify or replace
5. **Cross-linking FAQ and Payment Info** - FAQ payment section links to Payment Information page for details, reducing duplication

## Deviations from Plan

### Auto-fixed Issues

None - plan executed exactly as written. All tasks completed successfully without unexpected issues.

## Verification Results

All success criteria met:

- ✓ FAQ pages accessible at /gyik/ (HU) and /en/faq/ (EN)
- ✓ Payment Info pages accessible at /fizetesi-informaciok/ (HU) and /en/payment-information/ (EN)
- ✓ All 4 pages linked in Polylang (language switcher toggles between HU/EN versions)
- ✓ FAQ pages contain 15 accordion items (30 details elements detected in HTML)
- ✓ Payment Info pages contain IBAN and Revolut details
- ✓ Navigation menus updated: Main Menu HU includes "GYIK" and "Fizetesi informaciok"
- ✓ Navigation menus updated: Main Menu EN includes "FAQ" and "Payment Information"
- ✓ Accordion widget re-enabled in functions.php (not in $unused_widgets array on server)
- ✓ No PHP errors on server (wp eval returns OK)
- ✓ Pages return HTML content (verified via curl)

## Business Value

**Trust-building content:**
- FAQ reduces support burden by answering common questions proactively
- Payment Information page provides transparency about payment methods and processes
- Clear production timeline expectations (2-10 weeks standard, rush options available)
- Accessible accordion format makes FAQ easy to scan and navigate

**Conversion optimization:**
- Customers can self-serve answers before contacting support
- Payment transparency reduces friction in purchase decision
- Rush options clearly communicated (Rush +20%, Express +50%)
- Cross-linking between FAQ and Payment Info improves discoverability

**Placeholder management:**
- All sensitive business data clearly marked for business owner to update
- Reduces risk of launching with incorrect payment details
- Easy to search and replace [placeholder] text

## Next Phase Readiness

Phase 4 Plan 02 (About Us, Privacy Policy, Terms & Conditions) can proceed. Trust-building foundation established with FAQ and Payment Info. No blockers.

---
*Phase: 04-trust-support-content*
*Plan: 01*
*Completed: 2026-02-10*

## Self-Check: PASSED

All claims verified:

**Files exist:**
- ✓ functions.php modified locally at wp-theme-build/hello-child/functions.php
- ✓ functions.php deployed to server (accordion not in disabled list)

**Commits exist:**
- ✓ a45af0f: feat(04-01): create bilingual FAQ pages with accordion content
- ✓ f466ead: feat(04-01): create bilingual Payment Information pages

**Server-side pages created:**
- ✓ GYIK (HU, ID:55) exists and contains 15 details elements
- ✓ FAQ (EN, ID:56) exists and contains 15 details elements
- ✓ Fizetesi informaciok (HU, ID:69) exists and contains IBAN details
- ✓ Payment Information (EN, ID:70) exists and contains IBAN details

**Polylang linking:**
- ✓ Page 55 language: hu
- ✓ Page 56 language: en
- ✓ Page 69 language: hu
- ✓ Page 70 language: en

**Navigation menus:**
- ✓ Main Menu HU (ID:23) contains "GYIK" and "Fizetesi informaciok"
- ✓ Main Menu EN (ID:24) contains "FAQ" and "Payment Information"

**No PHP errors:**
- ✓ wp eval 'echo "OK";' returns OK
