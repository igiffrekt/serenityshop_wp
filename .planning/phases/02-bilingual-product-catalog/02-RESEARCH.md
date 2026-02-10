# Phase 2: Bilingual Product Catalog - Research

**Researched:** 2026-02-10
**Domain:** WooCommerce + Polylang multilingual product catalog
**Confidence:** HIGH

## Summary

Phase 2 requires implementing a bilingual product catalog displaying 6 product types with photos, descriptions, pricing, and options in both Hungarian and English. The core challenge is WooCommerce multilingual support, which requires the **Polylang for WooCommerce** premium addon (€99/year, not yet installed). This addon synchronizes product translations, categories, tags, attributes, stock levels, and cart contents across languages while maintaining SEO-friendly URLs.

The research confirms the tech stack is well-established: WooCommerce for products, Polylang for WooCommerce for translation, Elementor for visual product page templates, and standard WooCommerce features for product availability management. Mobile optimization is critical (Instagram audience, 60%+ mobile traffic) and achievable through responsive image practices, gallery plugins, and Elementor's mobile-first widgets.

Product options (egyedi festés, lámpa opciók, kulcstartó módosítás) should be implemented using **Product Add-ons** plugins rather than WooCommerce variations, as add-ons are better suited for customization options that don't require individual stock tracking and are easier to manage at scale.

**Primary recommendation:** Install Polylang for WooCommerce addon first, create products as Simple Product type with Product Add-ons for options, translate all product content through Polylang's WooCommerce integration, build Single Product templates with Elementor, and use WooCommerce's built-in catalog visibility + stock management for availability toggles.

## Standard Stack

### Core
| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| **Polylang for WooCommerce** | 2.2.1+ | WooCommerce multilingual integration | Official Polylang addon, 800K+ active installs, automatically synchronizes products, categories, tags, attributes, stock, cart, and checkout across languages |
| **WooCommerce** | 9.2+ | Product catalog and e-commerce foundation | Industry standard for WordPress e-commerce, extensive ecosystem, robust product management |
| **Elementor Pro** | 2.1+ | Visual product page builder | WooCommerce Builder widgets, drag-and-drop product templates, mobile-responsive design controls |
| **WordPress** | 6.5+ | CMS foundation | Required by Polylang for WooCommerce 2.2.1 |

### Supporting
| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| **Product Add-Ons** plugin | Latest | Custom product options with pricing | For options that don't require stock tracking (egyedi festés felár, lámpa fény/szöveg, kulcstartó módosítás) |
| **Product Gallery Slider** | Latest | Mobile-optimized image galleries | Touch-optimized, responsive gallery for mobile users (Instagram audience) |
| **LiteSpeed Cache** | Already installed | Image optimization, lazy loading, WebP conversion | Performance optimization for mobile (60%+ traffic) |

### Alternatives Considered
| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| Polylang for WooCommerce | WPML + WooCommerce Multilingual | WPML more expensive (€99-199/year vs €99), more complex setup, but offers machine translation integration and broader third-party plugin compatibility |
| Product Add-ons | WooCommerce Variations | Variations track individual stock per combination, creating management overhead; use only when stock tracking per option is required |
| Hyyan Woo-Poly Integration (free) | Polylang for WooCommerce | Free plugin lacks official support, less feature-complete, synchronization issues reported on GitHub; use only if budget is critical blocker |

**Installation:**
```bash
# Polylang for WooCommerce (manual upload)
# 1. Purchase from https://polylang.pro/pricing/polylang-for-woocommerce/
# 2. Download polylang-wc.zip
# 3. WordPress admin > Plugins > Add New > Upload plugin
# 4. Activate and enter license key

# Product Add-ons (WooCommerce official)
wp plugin install woocommerce-product-addons --activate

# Product Gallery Slider (free version)
wp plugin install woo-product-gallery-slider --activate
```

## Architecture Patterns

### Recommended Product Structure
```
WooCommerce Products/
├── Simple Products (6 product types)
│   ├── Kisállat szobor (HU) + Pet sculpture (EN)
│   ├── Urna (HU) + Urn (EN)
│   ├── Tábla (HU) + Plaque (EN)
│   ├── Funko Pop bábu (HU) + Funko Pop figurine (EN)
│   ├── Kulcstartó (HU) + Keychain (EN)
│   └── Lámpa (HU) + Lamp (EN)
├── Product Categories (translated)
│   └── All Products (HU: Minden termék)
├── Product Tags (translated, optional)
├── Global Attributes (translated)
│   └── (None needed for this phase - using add-ons instead)
└── Product Add-ons (per product)
    ├── Egyedi festés / Custom painting (+fix felár)
    ├── Lámpa fény / Lamp light (hideg/meleg, cold/warm)
    ├── Lámpa szöveg / Lamp text (custom text input)
    └── Kulcstartó módosítás / Keychain modification
```

### Pattern 1: Product Translation Workflow
**What:** Creating and synchronizing bilingual product content
**When to use:** For every product, category, tag, and attribute

**Workflow:**
1. Assign language to existing products (if any exist)
2. Create product in default language (Hungarian)
3. Save product
4. Click "+" icon in language column (Products > All Products table)
5. Polylang duplicates structure, translate content fields
6. Save translation

**Automatic synchronization (no manual action):**
- SKU, price, sale price, tax class
- Weight, dimensions, shipping class
- Stock levels (when customer purchases in any language)
- Product images and galleries
- Categories, tags, up-sells, cross-sells

**Manual translation required:**
- Product title
- Description (short and long)
- Product add-on labels and descriptions
- SEO metadata

**Source:** [Polylang Managing Products Guide](https://polylang.pro/documentation/support/guides/managing-products/), [How To Create a Multilingual Store With Polylang and WooCommerce](https://polylang.pro/how-to-create-a-multilingual-store-with-polylang-and-woocommerce/)

### Pattern 2: Product Options with Add-ons
**What:** Adding customization options with pricing (not variations)
**When to use:** When options don't require individual stock tracking

**Setup:**
```
WooCommerce > Product Add-ons (global or per-product)
1. Create Add-on Group (e.g., "Painting Options")
2. Add fields:
   - Type: Checkbox, Radio, Select, Text Input
   - Label: Bilingual (translate via Polylang)
   - Pricing: Flat fee, percentage, or formula
3. Assign to products or categories
4. Translate add-on labels in Polylang
```

**Example - Egyedi festés:**
```
Add-on Group: Painting Options (HU) / Painting Options (EN)
Field Type: Checkbox
Label: Egyedi festés / Custom painting
Price Type: Flat fee
Price: 15000 (displayed as +15.000 Ft / +€40)
Required: No
```

**Why not variations:** Variations create combinations (Size S + Color Red = variation), requiring individual stock tracking. Add-ons are simpler for "yes/no" options or text inputs without stock management.

**Source:** [WooCommerce Product Options and Fields](https://woocommerce.com/products/product-options-and-fields/), [Barn2 WooCommerce Product Options](https://barn2.com/wordpress-plugins/woocommerce-product-options/)

### Pattern 3: Mobile-Optimized Product Gallery
**What:** Responsive product images for Instagram mobile audience
**When to use:** All product pages (60%+ mobile traffic)

**Best practices:**
```
Image dimensions:
- Single product images: 1200x1200px (source)
- WooCommerce generates responsive sizes automatically
- Catalog thumbnails: 600x600px
- Mobile thumbnails: 300x300px

File optimization:
- Format: WebP (LiteSpeed Cache auto-converts)
- Compression: <150KB per image
- Lazy loading: Enabled (LiteSpeed Cache)
- Srcset: WordPress built-in (automatic responsive sizing)

Gallery plugin:
- Touch gestures: Swipe, pinch-to-zoom
- Lightbox: Full-screen view on tap
- Autoplay: Disabled (accessibility)
```

**Elementor setup:**
- Use WooCommerce Product Images widget
- Enable mobile-specific settings (Column > Responsive)
- Test on real devices (not just Chrome DevTools)

**Source:** [WooCommerce Product Image Size 2026](https://litos.io/blog/woocommerce-product-image-size/), [Iconic WooCommerce Image Sizes](https://iconicwp.com/blog/manage-woocommerce-product-image-sizes-3-3/)

### Pattern 4: Product Availability Toggle
**What:** Admin control for product availability with customer messaging
**When to use:** Products that may be temporarily unavailable

**Setup:**
```
Product Edit Screen (WordPress admin):
1. Product Data > Inventory
2. Stock Status: In stock / Out of stock
3. Catalog Visibility (Publish box):
   - Shop and search (visible everywhere)
   - Hidden (not visible, direct link only)
4. Translate out-of-stock message via Polylang

Custom message (functions.php):
add_filter('woocommerce_get_availability_text', function($availability, $product) {
    if (!$product->is_in_stock()) {
        return __('Currently unavailable', 'serenity-starter-child');
    }
    return $availability;
}, 10, 2);
```

**Advanced visibility (if needed later):**
- WooCommerce > Settings > Products > Out of stock visibility
- Check "Hide out of stock items from the catalog"
- Or use Catalog Visibility Options plugin for role-based rules

**Source:** [WooCommerce Catalog Visibility Options](https://woocommerce.com/document/catalog-visibility-options/), [Managing Out of Stock in WooCommerce](https://yithemes.com/blog/woocommerce-guide/woocommerce-stock-management-settings-configuration/)

### Pattern 5: Elementor Single Product Template
**What:** Custom product page layout with bilingual support
**When to use:** All product pages (design consistency)

**Setup:**
```
1. Templates > Theme Builder > Single Product > Add New
2. Choose "Single Product" template type
3. Build layout with WooCommerce widgets:
   - Product Images (with gallery)
   - Product Title
   - Product Price
   - Product Short Description
   - Product Add to Cart (hidden for quote-based model)
   - Product Meta (SKU, categories)
   - Product Tabs (description, additional info)
4. Set display conditions: Include > Single Product > All Products
5. Translate template content via Polylang (if hardcoded text exists)
6. Preview in both languages
```

**Available WooCommerce widgets (Elementor Pro):**
- Product Title, Images, Price, Rating, Stock, Meta
- Add to Cart, Short Description, Content, Tabs
- Related Products, Upsells

**Mobile optimization:**
- Use Elementor's responsive controls (Desktop/Tablet/Mobile tabs)
- Stack layout on mobile (Column width: 100%)
- Larger tap targets (buttons: min 44x44px)

**Source:** [Elementor WooCommerce Single Product Builder](https://elementor.com/help/woocommerce-single-product-builder/), [Elementor WooCommerce Widgets](https://elementor.com/help/woocommerce-widgets-pro/)

### Anti-Patterns to Avoid

**❌ Don't translate products manually via database**
- Polylang manages language relationships in wp_term_relationships
- Manual edits break synchronization, cause orphaned translations
- Always use Polylang UI in WordPress admin

**❌ Don't use variations for simple yes/no options**
- Creates unnecessary SKU management overhead
- Use Product Add-ons for options without stock tracking
- Reserve variations for true product variants (sizes, colors with separate inventory)

**❌ Don't skip attribute translation before assigning to products**
- Untranslated attributes cause synchronization errors
- Translate attributes first: Products > Attributes > Configure terms > Translate each term
- Then use translated attributes in products

**❌ Don't use desktop-sized images without srcset**
- WordPress generates srcset automatically for responsive images
- Uploading 4000px images wastes mobile data if not optimized
- Use source images 1200-1600px, let WordPress/LiteSpeed handle scaling

**❌ Don't hardcode text in Elementor templates**
- Use dynamic tags and widgets instead of static text
- Translate widget labels via Polylang string translation
- Avoids maintaining duplicate templates per language

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| **Product translation sync** | Custom post duplication with meta copy | Polylang for WooCommerce | Handles stock sync across languages, cart language switching, checkout translation, email localization, and complex WooCommerce-specific edge cases (variations, attributes, taxonomies) |
| **Product option pricing** | Custom price calculator with JS | Product Add-ons plugin | Manages pricing formulas, conditional logic, file uploads, character-based pricing, and integrates with cart/quote systems |
| **Mobile image optimization** | Custom responsive image markup | WordPress srcset + LiteSpeed Cache | Generates multiple sizes, serves WebP, lazy loads, handles retina displays, and caches variants |
| **Language switcher** | Custom country flags dropdown | Polylang widget | SEO-friendly hreflang tags, cookie-based language memory, RTL support, and integrates with WooCommerce cart language switching |
| **Product availability messaging** | Custom conditional display logic | WooCommerce stock status + filters | Manages inventory, backorders, low stock notifications, and integrates with variations and synchronization |

**Key insight:** WooCommerce multilingual is deceptively complex. Polylang for WooCommerce handles 50+ edge cases: cart language switching, stock synchronization on purchase, variation attribute translation, checkout field translation, order email localization, coupon translation, shipping zone language logic, and SEO hreflang tags. Custom solutions miss these cases and break user experience.

## Common Pitfalls

### Pitfall 1: Installing Polylang for WooCommerce in Wrong Order
**What goes wrong:** Setup wizards conflict, language settings don't propagate to WooCommerce, products appear untranslatable

**Why it happens:** Polylang and WooCommerce both have setup wizards that configure post types and taxonomies. Installing in wrong order causes post type registration conflicts.

**How to avoid:**
1. Install WooCommerce first (if not already installed), pause wizard
2. Install Polylang or Polylang Pro, pause wizard
3. Install Polylang for WooCommerce addon
4. Complete wizards in order: WooCommerce > Polylang > Polylang for WooCommerce

**Warning signs:**
- Products table missing language columns
- Language dropdown not appearing on product edit screen
- WooCommerce pages (shop, cart, checkout) not translatable

**Source:** [Polylang for WooCommerce Installation Guide](https://polylang.pro/documentation/support/guides/polylang-wc-installation/)

### Pitfall 2: Not Assigning Languages to Existing Products
**What goes wrong:** Products don't appear on frontend, language switcher shows empty pages, search returns no results

**Why it happens:** Polylang requires explicit language assignment. Existing products (created before Polylang) have no language metadata, so they're excluded from language-filtered queries.

**How to avoid:**
1. After installing Polylang for WooCommerce, go to Products > All Products
2. Check language column - existing products show "(no language)"
3. Bulk edit: Select products > Bulk Actions > Edit > Language > Hungarian (or default)
4. Repeat for categories, tags, attributes

**Warning signs:**
- Product count shows N products in admin, but 0 on frontend shop page
- Language switcher links to empty category pages
- Product search returns no results in either language

**Source:** [Polylang Managing Products Guide](https://polylang.pro/documentation/support/guides/managing-products/)

### Pitfall 3: Translating Variable Products Before Translating Attributes
**What goes wrong:** Attribute synchronization breaks, variations don't sync across translations, untranslated attribute values appear in wrong language

**Why it happens:** Variable products use attributes to generate variations. Polylang syncs attributes by matching translated terms. If attributes aren't translated first, Polylang creates orphaned variations without language relationships.

**How to avoid:**
1. Products > Attributes > View attributes
2. For each global attribute: Configure terms > Translate all terms via Polylang
3. Then create variable products using translated attributes
4. (For this project: Not applicable - using Simple Products + Add-ons instead)

**Warning signs:**
- Variations sync in one direction but not the other
- Attribute dropdowns show mixed languages (e.g., "Size: Small" and "Méret: S")
- Deleting variation in one language doesn't sync to translation

**Source:** [Polylang WooCommerce Variable Products](https://anhkarppinen.com/polylang-woocommerce-variable-products/)

### Pitfall 4: Theme/Plugin Conflicts with Polylang URL Structure
**What goes wrong:** 404 errors on product pages, broken language switcher, caching serves wrong language, permalink conflicts

**Why it happens:** Polylang modifies WordPress permalink structure to include language codes (`/hu/product-name/` and `/en/product-name/`). Caching plugins, custom .htaccess rules, or themes with hardcoded URLs conflict with language prefixes.

**How to avoid:**
1. After installing Polylang, go to Settings > Permalinks > Save Changes (regenerates .htaccess)
2. Configure Polylang: Languages > URL modifications > Post types (enable for Products)
3. Configure LiteSpeed Cache: Cache > Vary > Language (enable cache vary by Polylang)
4. Test both languages in incognito mode (bypasses cache)
5. Avoid hardcoded URLs in theme - use `get_permalink()` or Polylang's `pll_home_url()`

**Warning signs:**
- Product page loads in Hungarian even when English is selected
- Language switcher URL points to 404
- Cached page shows wrong language content
- Product links in emails use wrong language prefix

**Source:** [Polylang Plugin Issues and Solutions](https://coolplugins.net/polylang-plugin-issues-and-solutions/), [Polylang Review](https://blogvault.net/polylang-review/)

### Pitfall 5: Desktop Images on Mobile (Performance Killer)
**What goes wrong:** Product pages load slowly on mobile (3-5 seconds), high bounce rate, poor Core Web Vitals, wasted mobile data

**Why it happens:** Large desktop images (2000px+, 500KB+) load on mobile without responsive sizing. Instagram audience on mobile data (60%+ traffic) experiences slow, expensive page loads.

**How to avoid:**
1. Upload source images at 1200-1600px max (not 4000px)
2. Compress before upload (<150KB per image)
3. Enable LiteSpeed Cache: Image Optimization > WebP conversion
4. Enable lazy loading: LiteSpeed Cache > Lazy Load > Images
5. Verify srcset: Inspect image in DevTools > check srcset attribute exists
6. Test on real device with throttled network (Chrome DevTools > Network > Slow 3G)

**Warning signs:**
- Google PageSpeed Insights flags "Serve images in next-gen formats"
- Mobile score <90
- Network tab shows images >500KB downloading on mobile
- Users report slow loading in Instagram DMs

**Source:** [WooCommerce Product Gallery Speed](https://www.commercegurus.com/woocommerce-product-gallery-speed/), [Optimizing WooCommerce Product Pages for Mobile](https://pressable.com/blog/optimizing-woocommerce-product-pages-for-faster-load-times-on-mobile/)

### Pitfall 6: Polylang Free Instead of Polylang for WooCommerce
**What goes wrong:** Products don't translate, stock doesn't sync, cart switches language on checkout, no WooCommerce page translation

**Why it happens:** Polylang (free) doesn't support WooCommerce. It handles posts and pages but ignores WooCommerce custom post types. The free "Hyyan Woo-Poly Integration" plugin exists but lacks features and has GitHub issues reporting cart/checkout sync problems.

**How to avoid:**
- Budget for Polylang for WooCommerce (€99/year)
- Don't rely on free alternatives for production store
- Polylang for WooCommerce is not optional - it's required for Phase 2 success criteria

**Warning signs:**
- Products > All Products missing language column
- WooCommerce > Settings pages not translatable
- Cart language doesn't match site language
- Checkout page shows mixed languages

**Source:** [Polylang for WooCommerce](https://polylang.pro/pricing/polylang-for-woocommerce/), [Hyyan Woo-Poly Integration Issues](https://github.com/hyyan/woo-poly-integration/issues/456)

## Code Examples

Verified patterns from official sources:

### Custom Out of Stock Message (Bilingual)
```php
// Add to serenity-starter-child/functions.php
// Source: https://puri.io/blog/change-stock-availability-text-woocommerce/

add_filter('woocommerce_get_availability_text', 'serenity_custom_out_of_stock_message', 10, 2);
function serenity_custom_out_of_stock_message($availability, $product) {
    if (!$product->is_in_stock()) {
        // Polylang translates __() strings automatically
        return __('Currently unavailable', 'serenity-starter-child');
    }
    return $availability;
}

// Add translations to Polylang > String translations:
// English: "Currently unavailable"
// Hungarian: "Jelenleg nem elérhető"
```

### Hide Add to Cart Button (Quote-Based Model)
```php
// Add to serenity-starter-child/functions.php
// Source: WooCommerce standard practice for quote-based stores

add_action('woocommerce_single_product_summary', 'serenity_hide_add_to_cart', 1);
function serenity_hide_add_to_cart() {
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
}

// Alternative: Use Elementor to exclude "Add to Cart" widget from Single Product template
```

### Product Add-on Example (Egyedi festés / Custom painting)
```php
// Configured in WordPress admin: WooCommerce > Product Add-ons
// No code required - UI-based setup
// Translate add-on labels via Polylang > String translations

/*
Add-on Group Name: Painting Options
├── Field 1:
│   ├── Type: Checkbox
│   ├── Label: Egyedi festés (HU) / Custom painting (EN)
│   ├── Description: Fix felár az egyedi színezésért (HU) / Fixed surcharge for custom painting (EN)
│   ├── Price Type: Flat fee
│   ├── Price: 15000
│   └── Required: No
└── Applied to: All products (or specific product IDs)
*/
```

### Product Image Lazy Loading (LiteSpeed Cache)
```php
// No code required - configure in LiteSpeed Cache plugin:
// LiteSpeed Cache > Image Optimization
// ✓ Image Lazy Load
// ✓ Lazy Load Images
// ✓ Lazy Load Iframes
// Lazy Load Images > Enable for: Products

// Verify srcset generation (WordPress core feature - no code required):
// wp_get_attachment_image() automatically generates srcset
// Elementor Product Images widget uses wp_get_attachment_image()
```

### Polylang Language Switcher (Elementor Widget)
```php
// No code required - use Polylang widget in Elementor:
// 1. Elementor > Header template
// 2. Add widget: WordPress > Polylang Language Switcher
// 3. Configure display: Dropdown / Flags / Text ("HU | EN")
// 4. Set display options: Hide current language? No

// Alternative: Custom menu with Polylang menu items
// Appearance > Menus > Add Polylang language switcher items
```

### Mobile-Optimized Product Gallery (Plugin Configuration)
```php
// Install Product Gallery Slider plugin
// No code required - configure in product edit screen:
// Product Data > Product Image Gallery
// Upload multiple images
// Plugin automatically converts to touch-optimized slider

// For custom styling (optional):
// serenity-starter-child/style.css
.woocommerce-product-gallery {
    /* Mobile-first gallery tweaks */
}

@media (max-width: 768px) {
    .woocommerce-product-gallery__image {
        height: auto;
        max-width: 100%;
    }
}
```

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| WPML for WooCommerce | Polylang for WooCommerce competitive | 2020-2024 | Polylang gained WooCommerce parity with official addon, now viable WPML alternative at lower cost (€99 vs €99-199/year) |
| Manual responsive images | WordPress srcset (automatic) | WordPress 4.4 (2015) | Srcset generation built into core, no custom code needed for responsive images |
| Manual WebP conversion | LiteSpeed Cache auto-conversion | LiteSpeed Cache 3.0 (2020) | Server-side WebP generation, automatic browser detection, no manual image processing |
| WooCommerce variations for all options | Product Add-ons for customization | 2018+ ecosystem shift | Community best practice: variations for stock-tracked options, add-ons for customization without inventory |
| Country flag language switcher | Text-based switcher (HU / EN) | Accessibility guidelines evolution | Flags exclude language variants (e.g., ES flag for Latin America Spanish), text labels preferred for a11y |

**Deprecated/outdated:**
- **Hyyan Woo-Poly Integration (free):** Community plugin, no longer actively maintained, GitHub issues report sync problems, use Polylang for WooCommerce addon instead
- **JPEG for all product images:** WebP offers 25-35% smaller file size with same visual quality, auto-generated by LiteSpeed Cache, no reason to use JPEG-only in 2026
- **Desktop-first product page design:** Instagram audience is 60%+ mobile, mobile-first design is required not optional, test on real devices not just responsive mode

## Open Questions

### 1. Product Add-ons Plugin Selection
**What we know:** Multiple Product Add-ons plugins exist (WooCommerce official, Barn2, YITH, etc.) with similar features but different pricing and compatibility.

**What's unclear:** Which specific plugin best fits this project's needs (simple options with flat fees, bilingual labels, no complex formulas)?

**Recommendation:** Start with **WooCommerce Product Add-Ons** (official, $49/year) for guaranteed compatibility. If budget is constraint, evaluate free alternatives (e.g., YITH Product Add-Ons free version) during planning phase. Test Polylang string translation compatibility before committing.

### 2. Product Photography Format and Optimization Level
**What we know:** LiteSpeed Cache can auto-convert to WebP, compress, and lazy load. Optimal source size is 1200-1600px.

**What's unclear:** What are the current product photo dimensions and file sizes? Do photos need batch processing before upload, or can LiteSpeed handle on-the-fly?

**Recommendation:** Audit existing product photos (check dimensions, file sizes). If photos are already optimized (<300KB, ~1200px), upload as-is and let LiteSpeed optimize. If photos are huge (>1MB, >2000px), batch resize before upload using ImageMagick or Photoshop actions.

### 3. Language Switcher Placement and Style
**What we know:** Polylang provides widget, shortcode, and menu integration. Project specifies "HU / EN" text format (not flags).

**What's unclear:** Exact placement (header, footer, floating), styling (inline text, dropdown, toggle), and mobile behavior (always visible, hamburger menu).

**Recommendation:** Defer to planner. Suggest header placement (top-right) as standard e-commerce pattern. Use Polylang widget in Elementor header template for easy styling. Test mobile visibility (min 44x44px tap target).

### 4. SEO Metadata Translation Workflow
**What we know:** Polylang supports product meta translation, important for multilingual SEO (separate keyword research per language recommended).

**What's unclear:** Are there existing SEO titles/descriptions for products in Hungarian? Who will provide English translations and keyword research?

**Recommendation:** Flag as dependency. Product translation includes SEO metadata (title, meta description, alt tags). If client has English keywords, use them. If not, recommend basic translation first, defer optimization to Phase 6 (SEO).

### 5. Product Availability Logic Beyond Simple Toggle
**What we know:** WooCommerce stock status (in stock / out of stock) + catalog visibility (shop, search, hidden) covers basic availability.

**What's unclear:** Does "temporarily unavailable" mean "hide from catalog" or "show but disable ordering"? Do all products default to available, or does admin enable products one-by-one?

**Recommendation:** Clarify requirement in planning. If "unavailable" = "hide from shop," use catalog visibility. If "unavailable" = "show but can't order," use stock status + custom message. Suggest: Stock status for temporary (show product, display message), catalog visibility for permanent (hide completely).

## Sources

### Primary (HIGH confidence)
- [Polylang for WooCommerce](https://polylang.pro/pricing/polylang-for-woocommerce/) - Official addon pricing and features
- [Polylang Managing Products Guide](https://polylang.pro/documentation/support/guides/managing-products/) - Product translation workflow
- [Polylang Installation Guide](https://polylang.pro/documentation/support/guides/polylang-wc-installation/) - Setup order and requirements
- [How To Create a Multilingual Store With Polylang and WooCommerce](https://polylang.pro/how-to-create-a-multilingual-store-with-polylang-and-woocommerce/) - Complete setup tutorial
- [WooCommerce Variable Products Documentation](https://woocommerce.com/document/variable-product/) - Official variation documentation
- [WooCommerce Product Add-Ons](https://woocommerce.com/products/product-options-and-fields/) - Official add-ons plugin
- [WooCommerce Catalog Visibility Options](https://woocommerce.com/document/catalog-visibility-options/) - Product visibility controls
- [Elementor WooCommerce Single Product Builder](https://elementor.com/help/woocommerce-single-product-builder/) - Single product template setup
- [Elementor WooCommerce Widgets](https://elementor.com/help/woocommerce-widgets-pro/) - Available widgets for product pages

### Secondary (MEDIUM confidence)
- [WooCommerce Product Image Size 2026](https://litos.io/blog/woocommerce-product-image-size/) - Image dimension recommendations (verified with multiple sources)
- [Iconic WooCommerce Image Sizes](https://iconicwp.com/blog/manage-woocommerce-product-image-sizes-3-3/) - Responsive image best practices (multiple source agreement)
- [WooCommerce Product Gallery Speed](https://www.commercegurus.com/woocommerce-product-gallery-speed/) - Performance optimization (verified with Pressable source)
- [Barn2 WooCommerce Product Options](https://barn2.com/wordpress-plugins/woocommerce-product-options/) - Alternative add-ons plugin (verified features)
- [Polylang WooCommerce Variable Products](https://anhkarppinen.com/polylang-woocommerce-variable-products/) - Community guide (aligns with official docs)
- [WooCommerce Product Addons vs Variations](https://www.pluginhive.com/woocommerce-product-addons-vs-woocommerce-variations/) - Decision framework (industry consensus)
- [Managing Out of Stock in WooCommerce](https://yithemes.com/blog/woocommerce-guide/woocommerce-stock-management-settings-configuration/) - Stock management guide (verified with WooCommerce docs)
- [Optimizing WooCommerce Product Pages for Mobile](https://pressable.com/blog/optimizing-woocommerce-product-pages-for-faster-load-times-on-mobile/) - Mobile performance (aligns with Google recommendations)

### Secondary - SEO Context (MEDIUM confidence)
- [WooCommerce SEO: The 2026 Playbook](https://www.wearetg.com/woocommerce-seo/) - SEO best practices (recent, comprehensive)
- [WooCommerce Multilingual Shop Setup Guide](https://www.weglot.com/guides/multilingual-woocommerce-store) - Multilingual SEO (hreflang, canonical URLs)
- [Rank Math WooCommerce SEO Guide](https://rankmath.com/blog/woocommerce-seo/) - Product catalog optimization (verified practices)

### Tertiary (LOW confidence - marked for validation)
- [Polylang Plugin Issues and Solutions](https://coolplugins.net/polylang-plugin-issues-and-solutions/) - Community troubleshooting (useful but unverified edge cases)
- [Hyyan Woo-Poly Integration Issues](https://github.com/hyyan/woo-poly-integration/issues/456) - GitHub issue tracker (shows real-world problems, but anecdotal)

## Metadata

**Confidence breakdown:**
- **Standard stack: HIGH** - Polylang for WooCommerce is official, well-documented, recent version (2.2.1, Jan 2026), verified system requirements and features from official source
- **Architecture patterns: HIGH** - Product translation workflow verified from Polylang official docs, image optimization verified from WordPress core docs and multiple sources, product add-ons pattern verified from WooCommerce official marketplace
- **Common pitfalls: MEDIUM-HIGH** - Installation order verified from official guide (HIGH), attribute translation issue verified from community guide + official docs (MEDIUM), performance issues verified from multiple sources (HIGH), free plugin limitations verified from GitHub issues + official product comparison (MEDIUM)
- **Code examples: HIGH** - All code examples from official docs or verified community patterns with WordPress standards

**Research date:** 2026-02-10
**Valid until:** 2026-03-12 (30 days - stable WordPress/WooCommerce ecosystem, Polylang for WooCommerce v2.2.1 released Jan 2026)

**Research scope notes:**
- No CONTEXT.md exists - full research freedom exercised
- Focused on bilingual product catalog domain (WooCommerce + Polylang)
- Mobile optimization emphasized (Instagram audience, 60%+ mobile traffic)
- Quote-based model acknowledged (no cart/checkout focus)
- Phase 1 foundation confirmed complete (WordPress, WooCommerce, Polylang free, Elementor, child theme installed)
