---
phase: 06-launch-optimization
plan: 02
subsystem: seo
tags: [rank-math, schema, sitemap, woocommerce, structured-data, meta-tags]

# Dependency graph
requires:
  - phase: 02-woocommerce-catalog
    provides: WooCommerce products (6 HU + 6 EN) for schema and sitemap
  - phase: 01-foundation
    provides: hello-child theme functions.php for brand filter
provides:
  - Rank Math SEO plugin configured for Product schema
  - XML sitemap at /sitemap_index.xml with all products and pages
  - Brand filter outputting "Serenity Memorials" in Product structured data
  - SKUs for all 12 products (SRN-* format)
  - Bilingual meta titles and descriptions for homepage and products
affects: [google-indexing, search-results, rich-snippets]

# Tech tracking
tech-stack:
  added: [rank-math-seo-1.0.263]
  patterns: [rank-math-filter-hook, wp-eval-file-for-bulk-operations]

key-files:
  created: []
  modified:
    - wp-theme-build/hello-child/functions.php

key-decisions:
  - "EN product SKUs use -EN suffix (SRN-SZOBOR-EN) to avoid WooCommerce unique SKU constraint"
  - "Rank Math wizard marked complete via WP-CLI to enable sitemap without browser-based setup"
  - "LiteSpeed cache purge required after Rank Math activation for sitemap to resolve (was returning 404)"
  - "Products without short descriptions get fallback meta description: product name + brand"

patterns-established:
  - "Rank Math filter pattern: rank_math/snippet/rich_snippet_product_entity for brand injection"
  - "wp eval-file pattern for complex PHP operations avoiding SSH escaping issues"

# Metrics
duration: 5min
completed: 2026-02-11
---

# Phase 6 Plan 2: SEO & Structured Data Summary

**Rank Math SEO with Product schema, XML sitemap, brand filter, and bilingual meta tags for all 12 products and homepage**

## Performance

- **Duration:** 5 min
- **Started:** 2026-02-10T23:24:53Z
- **Completed:** 2026-02-10T23:29:55Z
- **Tasks:** 1
- **Files modified:** 1 (functions.php) + server-side plugin config

## Accomplishments
- Rank Math SEO installed and activated as the only SEO plugin
- Product schema type configured with automatic generation for all WooCommerce products
- Brand filter adds "Serenity Memorials" to all Product structured data via filter hook
- SKUs set for all 12 products (6 HU + 6 EN) in SRN-* format for valid schema
- XML sitemap generated at /sitemap_index.xml with product, page, post, and category sitemaps
- Bilingual meta titles and descriptions set for homepage (HU and EN)
- Meta descriptions set for all 12 product pages

## Task Commits

Each task was committed atomically:

1. **Task 1: Install Rank Math SEO and configure Product schema with brand filter** - `64dd4ef` (feat)

## Files Created/Modified
- `wp-theme-build/hello-child/functions.php` - Added Rank Math brand filter (serenity_set_product_brand)
- Server: Rank Math SEO plugin installed and activated
- Server: Product SKUs set (SRN-SZOBOR through SRN-LAMPA, plus -EN variants)
- Server: Rank Math options configured (titles, sitemap, modules)
- Server: Homepage and product meta titles/descriptions set

## Decisions Made
- EN product SKUs use -EN suffix (e.g., SRN-SZOBOR-EN) because WooCommerce requires unique SKUs per product post, and Polylang creates separate posts for translations
- Rank Math setup wizard marked complete via WP-CLI option update rather than browser-based wizard flow
- Products without short descriptions get a fallback meta description (product name + brand name)

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] Rank Math wizard completion required for sitemap**
- **Found during:** Task 1 (Step 6 - sitemap verification)
- **Issue:** Sitemap returned 404 after installation because Rank Math requires its setup wizard to be marked as complete
- **Fix:** Set `rank_math_wizard_completed` and `rank_math_registration_skip` options via WP-CLI
- **Files modified:** Server WP options (rank_math_wizard_completed, rank_math_registration_skip, rank_math_setup_mode)
- **Verification:** Sitemap returns 200 after fix
- **Committed in:** 64dd4ef (part of task commit)

**2. [Rule 3 - Blocking] LiteSpeed cache serving stale 404 for sitemap**
- **Found during:** Task 1 (Step 6 - sitemap verification)
- **Issue:** Even after wizard completion, sitemap still returned 404 due to LiteSpeed Cache caching the 404 response
- **Fix:** Purged LiteSpeed cache via `wp litespeed-purge all`
- **Files modified:** None (cache purge only)
- **Verification:** `curl -s -o /dev/null -w '%{http_code}' https://mm.wedopixels.hu/sitemap_index.xml` returns 200
- **Committed in:** 64dd4ef (part of task commit)

**3. [Rule 3 - Blocking] SSH PHP escaping issues with wp eval**
- **Found during:** Task 1 (verification steps)
- **Issue:** PHP dollar sign variables getting mangled through SSH + bash + WP-CLI eval chain
- **Fix:** Used `wp eval-file` with heredoc-created temp PHP files instead of inline `wp eval`
- **Files modified:** None (runtime workaround)
- **Verification:** All eval-file commands executed successfully
- **Committed in:** N/A (no file changes)

---

**Total deviations:** 3 auto-fixed (3 blocking)
**Impact on plan:** All auto-fixes necessary for completing the task. No scope creep.

## Issues Encountered
None beyond the auto-fixed deviations above.

## User Setup Required
None - no external service configuration required.

## Next Phase Readiness
- SEO foundation complete with Rank Math, ready for Google Search Console submission (Plan 06-03)
- Sitemap at /sitemap_index.xml ready for submission
- Product schema with brand ready for Google Rich Results testing
- Note: WooCommerce coming-soon mode still active - product pages only visible to logged-in users until launch

## Self-Check: PASSED

- [x] `wp-theme-build/hello-child/functions.php` exists
- [x] `.planning/phases/06-launch-optimization/06-02-SUMMARY.md` exists
- [x] Commit `64dd4ef` found in git log
- [x] Rank Math SEO active on server (verified via `wp plugin is-active`)
- [x] Sitemap returns HTTP 200 at /sitemap_index.xml
- [x] Product sitemap contains 13 URLs (shop + 12 products)
- [x] All 12 products have SRN-* SKUs
- [x] Brand filter present in server functions.php

---
*Phase: 06-launch-optimization*
*Completed: 2026-02-11*
