---
phase: 02-bilingual-product-catalog
plan: 01
subsystem: plugins, woocommerce, bilingual
tags: polylang-pro, woocommerce, product-addons, quote-model, bilingual

# Dependency graph
requires:
  - phase: 01-wordpress-foundation-setup
    provides: WordPress infrastructure, Polylang base, WooCommerce, LiteSpeed Cache
provides:
  - Polylang for WooCommerce addon active (product translation capability)
  - WooCommerce quote-based display model (no Add to Cart buttons)
  - Product Add-ons plugin for configuring product options
  - Bilingual availability messaging system
affects: [02-bilingual-product-catalog, 03-quote-request-flow]

# Tech tracking
tech-stack:
  added: [woo-custom-product-addons]
  patterns: [quote-based-woocommerce, polylang-string-registration]

key-files:
  created: []
  modified: [wp-theme-build/hello-child/functions.php]

key-decisions:
  - "Used 'Product Addons for Woocommerce' plugin (woo-custom-product-addons) with 98 rating and 30k installs"
  - "Polylang Pro 3.7.7 includes WooCommerce integration built-in (not separate addon)"
  - "Configured LiteSpeed Cache to vary by pll_language cookie for proper bilingual caching"

patterns-established:
  - "WooCommerce quote-based model: Hide add-to-cart via remove_action and __return_empty_string filter"
  - "Polylang string registration via pll_register_string for custom translatable messages"

# Metrics
duration: 11 min
completed: 2026-02-10
---

# Phase 2 Plan 01: Plugin Foundation for Bilingual Quote-Based Model

**Polylang Pro WooCommerce integration active, Add to Cart hidden, Product Add-ons plugin installed, bilingual availability messaging configured**

## Performance

- **Duration:** 11 min
- **Started:** 2026-02-10T13:45:59Z
- **Completed:** 2026-02-10T13:57:44Z
- **Tasks:** 2 (1 manual, 1 automated)
- **Files modified:** 1

## Accomplishments

- Verified Polylang Pro 3.7.7 with WooCommerce integration active (user installed)
- Installed and activated Product Addons for Woocommerce plugin (3.1.0)
- Configured WooCommerce for quote-based display (no Add to Cart buttons anywhere)
- Implemented bilingual out-of-stock messaging via Polylang string translation
- Configured LiteSpeed Cache to vary by language for correct bilingual caching

## Task Commits

1. **Task 1: Install Polylang for WooCommerce premium addon** - N/A (manual)
   - User purchased, installed, and activated Polylang Pro 3.7.7
   - Polylang Pro includes WooCommerce integration built-in
   - Verification: `polylang-pro` active in plugin list

2. **Task 2: Configure WooCommerce for quote-based model and install Product Add-ons** - `29b4e1f` (feat)
   - Installed woo-custom-product-addons plugin via WP-CLI
   - Added quote-based WooCommerce filters to functions.php
   - Configured LiteSpeed Cache vary cookies
   - Flushed rewrite rules

## Files Created/Modified

- `wp-theme-build/hello-child/functions.php` — Added WooCommerce quote-based model configuration (hide Add to Cart, custom availability messages, Polylang string registration)

## Decisions Made

**Plugin selection:** Chose "Product Addons for Woocommerce" (slug: woo-custom-product-addons) with 98 rating and 30k active installs over alternatives. Supports checkboxes, text input, and flat fee pricing needed for Phase 2 product options.

**Polylang for WooCommerce:** Confirmed that Polylang Pro 3.7.7 includes WooCommerce integration built-in. No separate "Polylang for WooCommerce" addon needed for product translation capability.

**Cache configuration:** Added `pll_language` to LiteSpeed Cache vary cookies to ensure cache correctly varies by language (prevents Hungarian users seeing cached English content).

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] Product Add-ons plugin slug updated**
- **Found during:** Task 2 (installing Product Add-ons)
- **Issue:** Plan specified `woo-extra-product-options` by ThemeHigh, but this was not available in WordPress.org repository under that slug
- **Fix:** Searched for alternatives using `wp plugin search`, selected "Product Addons for Woocommerce" (woo-custom-product-addons) with better rating (98 vs unknown) and higher installs (30k)
- **Files modified:** None (plugin selection only)
- **Verification:** Plugin installed successfully, active in plugin list
- **Committed in:** 29b4e1f (Task 2 commit)

---

**Total deviations:** 1 auto-fixed (blocking)
**Impact on plan:** Plugin selection deviation improved quality (higher rating, more installs). All other tasks executed exactly as planned.

## Issues Encountered

**SSH path configuration:** Initial SSH commands used `mm.wedopixels.hu` hostname instead of configured SSH alias `mm-staging`. Corrected to use alias with full WordPress path `/var/www/180b5e24-212c-47e2-b464-84cfc5107a3e/mm.wedopixels.hu`.

**Elementor class redeclaration errors:** Encountered Elementor fatal errors during WP-CLI eval attempts for filter verification. These were transient errors caused by repeated class loading in eval context, not actual site issues. PHP syntax check and debug log review confirmed no errors from our code changes.

## User Setup Required

**Task 1 was a manual checkpoint:** User purchased Polylang Pro (€99/year), installed via WordPress admin, activated, and entered license key. This was necessary as Polylang Pro is a premium plugin that cannot be installed via WP-CLI.

**Next steps for user:** In WordPress admin > Languages > String translations, translate the registered strings:
- "Currently unavailable" → "Jelenleg nem erheto" (Hungarian)
- "Request a Quote" → "Ajanlatkeres" (Hungarian)

## Next Phase Readiness

**Ready for Plan 02-02:** Bilingual product creation foundation complete. Next plan can proceed with:
- Creating first test product in Hungarian
- Translating to English via Polylang product translation interface
- Configuring product options via Product Add-ons plugin
- Verifying quote-based display (no Add to Cart buttons)
- Testing bilingual availability messages

**Blockers:** None

## Self-Check: PASSED

- ✓ FOUND: wp-theme-build/hello-child/functions.php
- ✓ FOUND: commit 29b4e1f
- ✓ FOUND: serenity_hide_add_to_cart function in functions.php

---
*Phase: 02-bilingual-product-catalog*
*Completed: 2026-02-10*
