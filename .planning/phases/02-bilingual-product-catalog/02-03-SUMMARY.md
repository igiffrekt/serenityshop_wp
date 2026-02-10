---
phase: 02-bilingual-product-catalog
plan: 03
subsystem: woocommerce, polylang, elementor, css
tags: translations, english, product-template, mobile-css, polylang-woocommerce-fix
---

# Plan 02-03 Summary: English Translations, Product Template & Mobile CSS

## Result: COMPLETE

**Phase:** 02-bilingual-product-catalog
**Plan:** 03 — Translate products to English, build Elementor Single Product template, mobile gallery CSS
**Completed:** 2026-02-10

## What Was Built

6 English product translations linked to Hungarian originals via Polylang, Elementor Single Product template, mobile-optimized gallery CSS, and a critical fix for Polylang + WooCommerce shop page query conflict.

## Tasks Completed

| # | Task | Status |
|---|------|--------|
| 1 | Create English translations for all 6 products and product category | ✓ |
| 2 | Build Elementor Single Product template and add mobile gallery CSS | ✓ |
| 3 | Phase 2 verification — EN shop page fix and user approval | ✓ |

## English Products Created

| HU ID | EN ID | English Title | Translation Link |
|-------|-------|--------------|-----------------|
| 28 | 35 | Pet Sculpture | ✓ Linked |
| 29 | 36 | Pet Urn | ✓ Linked |
| 30 | 37 | Memorial Plaque | ✓ Linked |
| 31 | 38 | Funko Pop Figurine | ✓ Linked |
| 32 | 39 | Pet Keychain | ✓ Linked |
| 33 | 40 | Custom Lamp | ✓ Linked |

EN Product Category: "Our Products" (translation of "Termekeink")
EN Shop Page: ID 42 (translation of HU shop page ID 8)

## Key Files

### Modified
- `wp-theme-build/hello-child/functions.php` — Added Polylang+WooCommerce page ID translation filters and critical pre_get_posts fix for translated shop page query
- `wp-theme-build/hello-child/assets/css/serenity-base.css` — Mobile-optimized product gallery CSS
- `wp-theme-build/hello-child/assets/css/serenity-elementor.css` — Elementor product page overrides

### Server-side
- 6 English products created via WP-CLI with Polylang translation links
- EN shop page (ID 42) created and linked to HU shop page (ID 8)
- Elementor Single Product template created via Theme Builder
- LiteSpeed Cache purged

## Deviations

1. **EN shop page missing:** The original HU shop page (ID 8) had no EN translation. Created EN shop page (ID 42) with slug "shop" and linked via Polylang.

2. **Polylang Pro does NOT include WooCommerce integration:** Despite documentation suggesting otherwise, Polylang Pro 3.7.7 does not have built-in WooCommerce support. Added manual `option_woocommerce_*_page_id` filters in functions.php to translate shop/cart/checkout/myaccount page IDs.

3. **Critical Polylang+WooCommerce query conflict:** After all filters were in place, `/en/shop/` still showed no products. Root cause: Polylang left `pagename=shop` in the query after WooCommerce converted it to `post_type=product`. WordPress resolved pagename to page ID 42 inside `get_posts()` (after all `pre_get_posts` hooks), adding `wp_posts.ID = '42'` to the SQL — returning 0 products since no product has ID 42. Fixed with a `pre_get_posts` hook at priority 99 that clears `pagename`, `name`, `page_id`, and `p` when WooCommerce has already set post_type to product.

4. **Debug mu-plugin crash:** During debugging, a PHP debug mu-plugin was deployed via SSH `eval`+`file_put_contents` which caused escaping issues (backslashes in PHP variables). The broken file crashed the entire site with a PHP parse error. Resolved by removing the file and switching to SCP for file deployment.

## Verification Results

- ✓ 12 products total (6 HU + 6 EN), all published
- ✓ /en/shop/ displays 6 English products with correct titles and prices
- ✓ /shop/ displays 6 Hungarian products (unaffected by fix)
- ✓ Polylang translation links verified between HU↔EN product pairs
- ✓ EN product add-ons translated (Custom Painting, Light Type, Custom Text, Modified Option)
- ✓ Mobile gallery CSS deployed
- ✓ Elementor Single Product template active
- ✓ No PHP errors on product pages
- ✓ User confirmed products showing on /en/shop/

## Notes

- WooCommerce coming-soon mode still active — pages only visible when logged in
- Products still need images uploaded (no featured images)
- Product prices are estimates except szobor (63,000 Ft)
- The `serenity_fix_pll_wc_shop_query` function is essential — removing it will break the EN shop page

## Self-Check: PASSED
