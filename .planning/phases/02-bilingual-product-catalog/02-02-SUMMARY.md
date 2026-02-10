---
phase: 02-bilingual-product-catalog
plan: 02
subsystem: woocommerce, products, product-addons
tags: products, hungarian, pricing, add-ons, surcharges
---

# Plan 02-02 Summary: Create 6 Hungarian Products with Add-ons

## Result: COMPLETE

**Phase:** 02-bilingual-product-catalog
**Plan:** 02 — Create all 6 Hungarian products with prices, descriptions, and product add-ons
**Completed:** 2026-02-10

## What Was Built

6 WooCommerce Simple Products in Hungarian with prices, descriptions, category assignment, and configured product add-ons (options/surcharges) using the official WooCommerce Product Add-Ons plugin.

## Tasks Completed

| # | Task | Status |
|---|------|--------|
| 1 | Create product category and all 6 Hungarian products with prices and descriptions | ✓ |
| 2 | Configure product add-ons (options and surcharges) for applicable products | ✓ |

## Products Created

| ID | Product (HU) | Price (Ft) | Add-ons |
|----|-------------|-----------|---------|
| 28 | Kisállat szobor | 63,000 | Egyedi festés (+15,000 Ft) |
| 29 | Kisállat urna | 45,000 | Egyedi festés (+15,000 Ft) |
| 30 | Emléktábla | 25,000 | None |
| 31 | Funko Pop bábu | 35,000 | Egyedi festés (+15,000 Ft) |
| 32 | Kisállat kulcstartó | 15,000 | Módosított opció (+5,000 Ft) |
| 33 | Egyedi lámpa | 40,000 | Fény típusa (radio), Egyedi szöveg (text) |

Category: "Termekeink" (ID 28)

## Key Files

### Modified
- `wp-theme-build/hello-child/functions.php` — Changed Add to Cart hiding from action removal to CSS approach, preserving the form for Product Add-Ons rendering

### Server-side (WooCommerce database)
- 6 Simple Products created via WP-CLI
- Product add-ons stored as `_product_addons` post meta
- Category "Termekeink" created and assigned

## Deviations

1. **Plugin changed:** Plan specified free `woo-custom-product-addons` (Acowebs) plugin. Free version lacked pricing support. Switched to official **WooCommerce Product Add-Ons** (v8.1.2, $79/year) — supports flat fee surcharges, radio buttons, text inputs.
2. **Add to Cart hiding method changed:** Original `remove_action('woocommerce_single_product_summary', ...)` also removed the form where Product Add-Ons renders fields. Fixed to CSS-only approach hiding just the button/quantity while preserving the add-on form.
3. **WP-CLI path:** Server uses `/var/www/.../mm.wedopixels.hu/` not `/var/www/.../public_html/`. Required `--path` flag on all WP-CLI commands.
4. **Prices are estimates:** Only szobor (63,000 Ft) was confirmed in PROJECT.md. Other prices (45000, 25000, 35000, 15000, 40000) are placeholders — user should verify.

## Verification Results

- ✓ 6 products exist in WooCommerce, all published and in stock
- ✓ Products categorized under "Termekeink"
- ✓ Product add-ons display correctly on frontend (verified by user while logged in)
- ✓ Checkbox surcharges show correct prices (+15,000 Ft, +5,000 Ft)
- ✓ Lámpa shows radio button for light type and text input for custom text
- ✓ Emléktábla shows no add-on fields (correct)
- ✓ functions.php deployed to server, no PHP errors

## Notes

- WooCommerce coming-soon mode is active — product pages only visible to logged-in users
- Products need images uploaded (currently no featured images)
- Hungarian language assignment via Polylang needs verification in Plan 02-03

## Self-Check: PASSED
