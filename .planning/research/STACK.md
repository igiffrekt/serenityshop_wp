# Technology Stack

**Project:** 3D Printed Pet Memorial Webshop
**Researched:** 2026-02-09
**Confidence:** HIGH

## Recommended Stack

### Core Platform
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| WordPress | 6.7+ (7.0 planned April 2026) | CMS/Platform | Industry standard for content-driven e-commerce with massive plugin ecosystem, mature bilingual support, and proven WooCommerce integration. 43% of all websites run WordPress. |
| WooCommerce | Latest (9.x+) | E-commerce engine | De facto standard for WordPress e-commerce with robust quote management plugins, product configurators, and 5+ million active installations. Native support for custom product workflows. |
| PHP | 8.3 | Server-side language | Recommended by WooCommerce (officially supports 7.4+, but 8.3 offers significant performance gains). WooCommerce recommends PHP 8.3 or greater. |
| MySQL | 8.0+ or MariaDB 10.6+ | Database | WooCommerce official requirement. Modern versions required for performance and security. |

**Confidence:** HIGH — Official WooCommerce documentation verified

### Multilingual Support
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| Polylang Pro | 3.x+ | Bilingual HU/EN support | Better performance than WPML (5% overhead vs 15-30% database bloat), lower cost ($99/year vs $99-199/year WPML), uses native WordPress taxonomies. Free version available for testing, Pro adds WooCommerce integration, automatic translations, and multisite support. |

**Why Polylang over WPML:**
- Performance: Lightweight taxonomy-based architecture vs custom tables
- Cost: $99/year flat vs $99-199/year tiered pricing
- WooCommerce: Pro version includes full WooCommerce integration
- Migration: WPML to Polylang migration plugin exists if needed later

**Confidence:** MEDIUM — Multiple 2026 sources agree on performance benchmarks, though both are viable

### Quote Request & Custom Workflow
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| YITH Request a Quote for WooCommerce | Latest (Premium) | Quote-based ordering workflow | Most popular quote plugin (100K+ installations), hides prices, replaces Add to Cart with "Request Quote", integrates with Gravity Forms/Contact Form 7/WPForms, supports user role management (hide prices for guests, show for admins), PDF quote generation, quote expiration dates. Premium: ~$199/year. |
| WPForms Pro | Latest | Quote form handling | Drag-and-drop builder, conditional logic, file upload fields (multi-file support), SMTP integration, WooCommerce integration. Easier to use than Contact Form 7. Pro required for file uploads and conditional logic. |

**Alternatives considered:**
- Contact Form 7 (free, but requires more manual configuration, updated Feb 2026 with security fixes)
- ELEX Request a Quote (6K+ customers, 4+ star rating, but less mature ecosystem)
- Formidable Forms (powerful but more complex than needed)

**Confidence:** HIGH — Official plugin pages, verified WooCommerce.com marketplace

### File Upload & Image Handling
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| WPForms File Upload | Included in Pro | Pet photo uploads | Modern drag-and-drop interface, multi-file support, accepts images/videos/documents, integrates seamlessly with quote forms. Built-in file size limits and type restrictions. |
| Smush or ShortPixel | Latest | Image optimization | Compress uploaded pet photos (WebP/AVIF conversion), automatic resizing, reduce server load. Smush free tier sufficient for MVP. |

**Note:** WordPress natively supports WebP as of 5.8, but optimization plugins improve delivery speed.

**Confidence:** HIGH — Verified plugin documentation

### Product Configurator (Later Phase)
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| WP Configurator Pro | Latest | Step-by-step product customization | Best-in-class configurator (verified 2026), handles 500+ concurrent users, unlimited layers, supports visual previews with transparent image layers, conditional logic, shortcode flexibility. Ideal for custom pet memorial products (size, material, engraving options). ~$149-299 depending on sites. |

**Alternatives:**
- Product Configurator for WooCommerce (free version available, visual layer-based)
- Staggs 3D Product Configurator (supports 3D models, real-time texture updates — overkill for initial phases but good for future 3D figurine preview)
- Advanced Product Fields (form-based, no visual preview — not recommended for visual products)

**Confidence:** MEDIUM — Based on 2026 roundups, needs phase-specific validation

### Chatbot (Later Phase)
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| Tidio | Latest | FAQ/pricing chatbot | Most popular WooCommerce chatbot (100K+ installations), visual builder, WooCommerce cart preview integration, product recommendations in chat, free tier available, AI-powered responses. Pricing: Free tier → $29/mo for AI features. |
| WPBot Pro (alternative) | Latest | RAG-trained chatbot | OpenAI/ChatGPT integration, RAG vector database training (can train on product catalog, pricing, FAQs), WooCommerce product integration. One-time license ($99-199) vs Tidio subscription. |

**Recommendation:** Start with Tidio free tier (visual builder, easier setup), migrate to WPBot Pro if custom training needed for complex product questions.

**Confidence:** MEDIUM — Multiple sources agree, but chatbot needs depend on future content volume

### AI Image Processing (Later Phase)
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| ContentGen AI | Latest | Line art generation from photos | Supports OpenAI (GPT-4), Anthropic Claude, Google Gemini. Bulk processing (50 products), lifestyle image generation. ~$49-99/year depending on API costs. |
| WriteText.ai (alternative) | Latest | AI Image Analyzer for WooCommerce | Scans uploaded product images, generates descriptions, meta tags, alt text. More content-focused than image transformation. |

**For Line Art Specifically:**
None of the WordPress plugins offer true line art extraction (vectorization). Options:
1. **External API integration:** Build custom WordPress plugin using Replicate.ai or Stability.ai APIs for image-to-line-art models
2. **Pre-processing workflow:** Use external tools (Adobe Illustrator Image Trace, Vector Magic) and upload results
3. **Defer feature:** Line art generation is complex, may not be worth automation cost in early phases

**Confidence:** LOW — Line art automation not a solved problem in WordPress ecosystem, needs deeper phase-specific research

### WordPress Theme
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| Kadence (free) → Kadence Pro | Latest | Foundation theme | Performance-focused, WooCommerce Shop Kit extension, block-based builder, mobile-optimized, clean code. Free version sufficient for MVP, Pro adds advanced WooCommerce features ($149/year). |
| Shoptimizer (alternative) | Latest | Conversion-optimized WooCommerce theme | Built specifically for e-commerce conversions, SEO-optimized with Schema.org markup, clean code. Premium theme ($99 one-time). |
| Astra Pro (alternative) | Latest | Popular multi-purpose theme | WooCommerce Designer module, grid layouts, infinite scroll, checkout customization. Pro: $59/year. |

**Recommendation:** Start with Kadence free, upgrade to Pro when custom WooCommerce layouts needed (Phase 3+).

**Confidence:** HIGH — Multiple 2026 theme roundups agree

### Performance & Caching
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| WP Rocket | Latest | Page caching & optimization | Best WooCommerce compatibility (auto-excludes cart/checkout from cache), 987ms TTFB in benchmarks, lazy load, minification, 23.4% DOM size reduction. ~$59/year single site. Safe for WooCommerce dynamic content. |
| LiteSpeed Cache (if LiteSpeed hosting) | Latest | Advanced caching | Free, faster than WP Rocket (148ms TTFB with QUIC.cloud CDN), Edge Side Includes (ESI) for caching WooCommerce cart pages. **Only works with LiteSpeed web servers.** Check hosting before choosing. |

**Recommendation:** WP Rocket for most hosting environments. LiteSpeed Cache if hosting provider uses LiteSpeed servers (significant performance gain).

**Confidence:** HIGH — Verified 2026 benchmarks

### Security
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| Wordfence | Latest (Free or Premium) | Firewall, malware scanning, login security | Most comprehensive single-plugin solution, 2FA, CAPTCHA, IP blocking, deep malware scanning. Free version sufficient for MVP. Premium: $119/year for real-time threat defense. |
| Cloudflare (free tier) | Latest | CDN, DDoS protection, bot management | Edge firewall, blocks attacks before they reach WordPress, free tier sufficient for small stores. Recommended for all WooCommerce stores. |

**Alternatives:**
- Sucuri (premium, ~$200/year, edge firewall blocks attacks before reaching server, best for high-traffic stores)
- All-In-One WP Security (free, lighter than Wordfence but less comprehensive)

**Confidence:** HIGH — Official plugin pages and WooCommerce security best practices

### Email & Transactional Delivery
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| WP Mail SMTP | Latest | Email deliverability | #1 SMTP plugin, reconfigures wp_mail() to use SMTP instead of unreliable PHP mail, email logs, supports major providers (Gmail, SendGrid, Mailgun, Amazon SES), setup wizard. Free version sufficient. Pro adds email logs, Amazon SES, Office 365. |
| FluentSMTP (alternative) | Latest | Lightweight SMTP | API-based providers, good for WooCommerce transactionals (order confirmations, quotes). Free version available. |

**Email provider recommendation:**
- **MVP:** Gmail SMTP (free, 500 emails/day limit)
- **Production:** SendGrid (free tier: 100 emails/day), Mailgun (free tier: 1000 emails/month), or Amazon SES (pay-as-you-go, ~$0.10/1000 emails)

**Confidence:** HIGH — Verified plugin documentation

### SEO
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| Rank Math Free | Latest | SEO optimization & schema | Free WooCommerce integration (product schema, review markup, pricing info), better value than Yoast (which requires $69/year WooCommerce SEO extension). Includes 404 monitor, redirects, breadcrumbs, Open Graph, Twitter Cards. |
| Yoast SEO (alternative) | Latest + WooCommerce SEO add-on | Full-featured SEO | Industry standard, but WooCommerce features require $69/year add-on. More conservative/established than Rank Math. |

**Recommendation:** Rank Math Free for budget-conscious projects. Yoast if team prefers established/conservative tooling.

**Confidence:** HIGH — Multiple 2026 comparisons agree Rank Math offers better WooCommerce value

### Backup & Migration
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| UpdraftPlus | Latest (Free or Premium) | Scheduled backups | 3+ million installations, WooCommerce + HPOS support, backup to Dropbox/Google Drive/S3, restore in 3 clicks, schedule every 2-12 hours/daily/weekly. Free version sufficient for MVP. Premium: $70/year for migration, multisite, incremental backups. |
| Jetpack VaultPress (alternative) | Latest | Real-time WooCommerce backups | Real-time backup on every change, zero server load, WooCommerce-safe restores (keeps recent orders intact). Part of Jetpack Security bundle. ~$9/month. |

**Recommendation:** UpdraftPlus Free for MVP, upgrade to Premium or VaultPress when store has significant transaction volume.

**Confidence:** HIGH — Official plugin documentation verified

### Payment Methods
| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| WooCommerce Manual Payments | Built-in | Bank transfer instructions | Built into WooCommerce core, allows manual payment instructions, order management. Free. |
| Revolut Gateway for WooCommerce | Latest | Revolut Pay integration | Official Revolut plugin, supports Revolut Pay, card payments, Apple Pay, Google Pay, Pay by Bank. Manual payment capture (authorize now, charge later). Requires Revolut Business account + Merchant Account. **Note:** Pay by Bank doesn't support refunds via API. Free plugin, Revolut merchant fees apply. |

**Initial setup:** Manual bank transfer only (WooCommerce core), add Revolut Gateway in Phase 2+ when payment automation needed.

**Confidence:** HIGH — Official Revolut documentation verified

### Development Tools
| Tool | Purpose | Notes |
|------|---------|-------|
| Local by Flywheel | Local WordPress development | Free, one-click WordPress install, supports WooCommerce, push/pull from staging/production. Industry standard for WordPress dev. |
| WP-CLI | Command-line WordPress management | WordPress core, plugin, and database management via CLI. Pre-installed on most managed hosting. |
| Query Monitor | Performance debugging | Shows database queries, PHP errors, hooks, HTTP requests. Essential for WooCommerce performance optimization. Free plugin. |

**Confidence:** HIGH — Standard WordPress development tools

## Installation

### Initial Setup (MVP)
```bash
# Not applicable — WordPress uses web-based installer
# Install WordPress via hosting control panel or Local by Flywheel

# After WordPress installation, install via WP Admin > Plugins > Add New:
# - WooCommerce
# - Polylang (free) → Polylang Pro (when ready for bilingual WooCommerce)
# - YITH Request a Quote for WooCommerce (free trial) → Premium
# - WPForms Lite → WPForms Pro (for file uploads)
# - Smush (image optimization)
# - Rank Math Free (SEO)
# - WP Mail SMTP (email)
# - Wordfence (security)
# - UpdraftPlus (backup)
# - Kadence theme (free)

# Optional for performance:
# - WP Rocket (if budget allows, ~$59/year)
# - Cloudflare CDN (free tier, setup via Cloudflare dashboard)
```

### Later Phase Additions
```bash
# Phase 3 (Chatbot):
# - Tidio (free tier) or WPBot Pro

# Phase 4 (Product Configurator):
# - WP Configurator Pro

# Phase 5 (AI Features):
# - ContentGen AI or custom API integration for line art
```

## Alternatives Considered

| Category | Recommended | Alternative | Why Not Alternative |
|----------|-------------|-------------|-------------------|
| Multilingual | Polylang Pro | WPML | WPML costs more ($99-199/year vs $99/year), 15-30% database bloat vs 5% overhead, heavier resource usage. WPML is more feature-rich but overkill for 2-language site. |
| Quote Plugin | YITH Request a Quote | ELEX Request a Quote | YITH has larger user base (100K+ vs 6K), more integrations (Gravity Forms, CF7, WPForms), more mature feature set. ELEX is viable alternative if budget constrained. |
| Form Builder | WPForms Pro | Contact Form 7 | CF7 is free and powerful but requires manual configuration, no drag-and-drop, steeper learning curve. WPForms offers better UX and faster implementation. Good fallback if budget tight. |
| Chatbot | Tidio | WPBot Pro | Tidio has easier setup (visual builder), larger user base, better WooCommerce cart integration. WPBot offers one-time license vs subscription, better for custom AI training. Choose based on budget model preference. |
| Theme | Kadence | Shoptimizer | Shoptimizer is more conversion-optimized out-of-box, but Kadence offers better free tier and upgrade path. Shoptimizer good if willing to pay $99 upfront for conversion features. |
| Caching | WP Rocket | LiteSpeed Cache | LiteSpeed is faster BUT only works with LiteSpeed servers. WP Rocket works everywhere. Check hosting first. |
| SEO | Rank Math | Yoast SEO | Yoast is industry standard, more conservative, but requires $69/year add-on for WooCommerce features. Rank Math includes WooCommerce features free. Choose Yoast if team strongly prefers or already familiar. |

## What NOT to Use

| Avoid | Why | Use Instead |
|-------|-----|-------------|
| WooCommerce Multilingual without WPML/Polylang | Requires WPML or Polylang as dependency, can't function alone | Polylang Pro (includes WooCommerce integration) |
| Cart/Checkout-based flow for quote products | Creates friction for custom quote workflow, customers expect instant purchase but won't get it | YITH Request a Quote (hides prices, replaces cart workflow) |
| PHP 7.4 or lower | Officially end-of-life (EOL), security vulnerabilities, slower than PHP 8.x, WordPress 7.0 (April 2026) raises minimum to 7.4 but recommends 8.3 | PHP 8.3 (WooCommerce official recommendation) |
| Shared hosting with <2GB RAM | WooCommerce + image uploads + plugins will exceed limits, cause timeouts, poor customer experience | VPS or managed WordPress hosting with 4GB+ RAM (SiteGround, Hostinger) |
| W3 Total Cache for WooCommerce | Known compatibility issues with WooCommerce dynamic cart/checkout pages, complex configuration, higher risk of breaking checkout | WP Rocket or LiteSpeed Cache (both WooCommerce-aware) |
| Elementor for e-commerce product pages | Heavy page builder (bloats page size), WooCommerce integration requires pro version ($59/year), slower than block-based themes | Kadence + native WordPress blocks (faster, lighter, free) |
| GoDaddy shared hosting | Historically poor performance for WooCommerce (slow database queries, resource limits), customer support issues | SiteGround, Hostinger, Kinsta, or WP Engine (WooCommerce-optimized) |
| Contact Form 7 alone for complex quote forms | No drag-and-drop builder, requires shortcodes, conditional logic needs add-ons, file uploads not user-friendly | WPForms Pro (visual builder, built-in conditionals, file uploads) |
| Free themes from unknown sources | Security risks, no support, potential malware, often outdated code | Kadence Free (reputable developer, active updates, large user base) |

## Stack Patterns by Variant

**If hosting provider uses LiteSpeed servers:**
- Use LiteSpeed Cache instead of WP Rocket (faster, free, ESI support for WooCommerce)
- Verify with hosting: "Does your server use LiteSpeed web server?"

**If budget is constrained (<$500/year for plugins):**
- Polylang Free + manual WooCommerce translation (no automatic sync)
- Contact Form 7 + WooCommerce Quote Plugin integration (steeper learning curve)
- Kadence Free theme (skip Pro upgrade)
- Skip chatbot until revenue justifies Tidio subscription
- Use Gmail SMTP (free, 500/day limit) instead of SendGrid/Mailgun

**If team has no WordPress experience:**
- Choose Managed WordPress hosting (WP Engine, Kinsta) — handles server config, updates, security
- WPForms Pro over Contact Form 7 (visual builder, less technical)
- Kadence theme over Shoptimizer (better documentation, larger community)
- WP Rocket over manual caching setup (one-click configuration)

**If site will scale to 1000+ products:**
- Start with VPS hosting (4GB+ RAM, SSD), not shared
- Use LiteSpeed Cache (if supported) or WP Rocket + Cloudflare CDN
- UpdraftPlus Premium (incremental backups, faster restore)
- Consider WooCommerce HPOS (High-Performance Order Storage) setup
- Plan for managed WooCommerce hosting (WP Engine, Kinsta) at 10K+ orders/month

## Version Compatibility

| Package A | Compatible With | Notes |
|-----------|-----------------|-------|
| WordPress 6.7/7.0 | WooCommerce 9.x+ | WooCommerce officially supports latest WordPress versions, test updates on staging first |
| PHP 8.3 | WooCommerce 9.x+ | Fully compatible, recommended. WooCommerce dropped PHP 7.4 support in 2026. |
| Polylang Pro 3.x | WooCommerce 9.x | Pro version required for WooCommerce integration, free version only translates content |
| YITH Request a Quote | WooCommerce 9.x | Actively maintained for latest WooCommerce, premium required for full features |
| WPForms Pro | WooCommerce 9.x | WooCommerce add-on included in Pro license, checkout integration available |
| WP Rocket | WooCommerce 9.x | Officially tested with WooCommerce, auto-excludes cart/checkout pages |
| Rank Math Free | WooCommerce 9.x | Free version includes WooCommerce schema/SEO, no compatibility issues |

**Critical compatibility note:** Always test major version updates (WordPress 6.x → 7.0, WooCommerce 8.x → 9.x) on staging environment first. Use staging site before production updates.

## Hosting Recommendations

### Minimum Requirements
- **PHP:** 8.3 (WooCommerce official recommendation)
- **MySQL:** 8.0+ or MariaDB 10.6+
- **RAM:** 4GB (2GB absolute minimum, but insufficient for image uploads + caching)
- **Storage:** SSD preferred, 20GB+ for WooCommerce + media
- **WordPress Memory Limit:** 256MB (set in wp-config.php)
- **HTTPS:** Required (Let's Encrypt free SSL)
- **Server:** Apache or Nginx

### Recommended Hosting Providers (2026)
1. **SiteGround** — Top WooCommerce recommendation, 99.9% uptime, managed features, automated caching, CDN, ~$30-40/month
2. **Hostinger** — Officially recommended by WordPress.org, 99.9% uptime, budget-friendly, ~$12-20/month
3. **Kinsta** — Premium managed WordPress, Google Cloud infrastructure, best for scaling, ~$35-70/month
4. **WP Engine** — Managed WooCommerce hosting, staging environments, enterprise-grade, ~$30-100/month

**Avoid:** GoDaddy shared hosting (poor WooCommerce performance), Bluehost (historically mixed reviews for WooCommerce).

**Performance rule:** 1-second page load delay = 7% conversion loss. 53% of mobile users abandon sites >3 seconds load time. Invest in performance-optimized hosting.

**Confidence:** HIGH — Official WooCommerce server requirements + verified 2026 hosting roundups

## Sources

### Official Documentation (HIGH Confidence)
- [WooCommerce Server Requirements](https://woocommerce.com/document/server-requirements/) — Server specs, PHP/MySQL versions
- [WordPress Requirements](https://wordpress.org/about/requirements/) — Core platform requirements
- [Revolut Gateway for WooCommerce Documentation](https://developer.revolut.com/docs/guides/accept-payments/plugins/woocommerce/configuration) — Payment integration

### Plugin Documentation (HIGH Confidence)
- [YITH Request a Quote for WooCommerce](https://wordpress.org/plugins/yith-woocommerce-request-a-quote/)
- [Polylang Pro](https://polylang.pro/)
- [WPForms](https://wordpress.org/plugins/wpforms-lite/)
- [WP Rocket](https://wp-rocket.me/)
- [Wordfence Security](https://wordpress.org/plugins/wordfence/)
- [UpdraftPlus Backup](https://wordpress.org/plugins/updraftplus/)
- [Rank Math SEO](https://rankmath.com/blog/woocommerce-seo/)

### Comparison & Benchmarks (MEDIUM Confidence)
- [7+ Best FREE Request a Quote WordPress Plugins (2026)](https://wptablebuilder.com/best-request-a-quote-wordpress-plugins/)
- [WPML Plugin Review February 2026](https://marketingwithwp.com/plugins/wpml/)
- [Polylang Vs WPML Performance Comparison (2025)](https://webnus.net/polylang-vs-wpml-multilingual-wordpress-comparison/)
- [LiteSpeed Cache vs WP Rocket 2026 Benchmark](https://onlinemediamasters.com/litespeed-cache-vs-wp-rocket/)
- [Best WooCommerce Hosting 2026: 12 Tested](https://www.wpbeginner.com/best-woocommerce-hosting/)
- [Top 9 WooCommerce Product Configurator Plugins for 2026](https://wpconfigurator.com/blog/best-woocommerce-product-configurator/)
- [Best AI Chatbot for WooCommerce in 2026](https://purethemes.net/best-ai-chatbot-for-woocommerce-in-2025-real-comparison-not-another-fluff-piece/)
- [Rank Math vs Yoast: Complete 2026 Guide](https://koanthic.com/en/rank-math-vs-yoast-complete-2026-guide-migration/)

### News & Release Notes (MEDIUM Confidence)
- [WordPress 7.0 Release Planning (Make WordPress Core)](https://make.wordpress.org/core/7-0/)
- [WordPress Returns to Three Major Releases in 2026](https://www.therepository.email/wordpress-returns-to-three-major-releases-in-2026-as-planning-begins-for-7-0)

---
*Stack research for: 3D Printed Pet Memorial Webshop*
*Researched: 2026-02-09*
*Confidence: HIGH overall (verified official docs for core stack, MEDIUM for plugin comparisons based on multiple 2026 sources)*
