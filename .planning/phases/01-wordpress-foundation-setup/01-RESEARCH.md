# Phase 1: WordPress Foundation Setup - Research

**Researched:** 2026-02-10
**Domain:** WordPress theme development with Elementor, WooCommerce, and Polylang multilingual setup
**Confidence:** HIGH

## Summary

Phase 1 establishes a professional hosting environment with WordPress 6.9+, WooCommerce 10.5+, and a custom Elementor-based theme that replicates the Agntix "Modern Shop" aesthetic while adapting it for pet memorial products. The foundation prioritizes mobile-first responsive design (PageSpeed 90+), bilingual infrastructure via Polylang with subdirectory URLs, and security through Cloudflare integration without WordPress security plugins. The environment runs on LiteSpeed with built-in caching, uses staging-first development workflow on mm.wedopixels.hu before production migration to serenityshop.hu, and implements WordPress hardening through wp-config.php settings and file permissions rather than plugins.

**Primary recommendation:** Use Hello Elementor as parent theme with a child theme structure, enable Elementor's built-in performance experiments (Optimized DOM Output, Improved Asset Loading), configure LiteSpeed Cache with "Standard" preset initially, and set up Polylang + Polylang for WooCommerce early before any content creation to avoid translation synchronization issues.

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions

**Theme / Template**
- Reference site: https://wp.aqlova.com/agntix/modern-shop/ (Agntix "Modern Shop" demo)
- All required plugins already owned and available
- Approach: Analyze the Agntix demo site's HTML/CSS/JS structure, then develop a custom WordPress theme with Elementor widgets that matches the style
- Keep the demo's beige/cream/charcoal color palette (#F4F0EA, white, #141414)
- Moderate customization: adjust hero section and rearrange sections for pet memorial context, but keep the general Agntix layout feel
- Homepage hero: single emotional hero image of a pet memorial piece with tagline + CTA to request quote (not carousel)

**Bilingual Setup**
- Plugin: Polylang
- URL structure: subdirectory (serenityshop.hu/ = magyar, serenityshop.hu/en/ = English)
- Default language: Hungarian
- Language switcher: header/navbar, text labels ("HU / EN"), not flag icons

**Hosting & Domain**
- Staging/dev: mm.wedopixels.hu (WordPress already installed, SSL active)
- Production: serenityshop.hu (registered, will migrate later)
- Server: VPS with full access (SSH + WP admin + database access)
- Web server: LiteSpeed — built-in caching via LiteSpeed Cache, no separate caching plugin needed
- All development happens on staging first

**Security & Admin**
- No WordPress security plugin — site runs through Cloudflare (WAF, DDoS, DNS)
- Backups: server-level snapshots (VPS provider), no WordPress backup plugin
- Admin users: 2 — one full admin (owner), one editor role (content management only)

### Claude's Discretion

- Exact Elementor widget configuration and template structure
- LiteSpeed Cache optimization settings
- WordPress hardening best practices (wp-config, file permissions, etc.)
- Child theme structure and organization
- Database optimization settings

### Deferred Ideas (OUT OF SCOPE)

None — discussion stayed within phase scope

</user_constraints>

## Standard Stack

### Core

| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| WordPress | 6.9+ | CMS platform | Current stable (December 2025), required for WooCommerce 10.5+ |
| WooCommerce | 10.5+ | E-commerce functionality | Latest stable (February 2026), requires WordPress 6.8+, adds Shop Manager role and product management |
| Polylang Pro | 3.7+ | Bilingual infrastructure | Industry standard for multilingual WordPress, SEO-friendly subdirectory URLs, hreflang automation |
| Polylang for WooCommerce | Latest | WooCommerce multilingual integration | Required addon for synchronizing products, categories, stock levels, and attributes across languages |
| Elementor Pro | 3.x+ | Page builder + widgets | Enables global widgets, template system, custom widget development, Theme Builder |
| Hello Elementor | 3.x+ | Parent theme | Official minimal theme (blank canvas), fastest loading, designed for Elementor, GitHub-maintained |
| LiteSpeed Cache | 6.5+ | Performance optimization | Server-native caching for LiteSpeed web servers, includes image optimization via QUIC.cloud, CDN integration |

### Supporting

| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| WP-CLI | 2.x+ | Command-line administration | Server management via SSH, plugin/theme updates, database operations, automated deployments |
| Query Monitor | 3.x+ | Performance debugging | Development/staging only — identifies slow queries, monitors database performance, tracks asset loading |
| Child Theme Configurator | 2.x+ | Child theme generator | Optional — simplifies child theme creation if not doing manually, handles stylesheet enqueuing |

### Alternatives Considered

| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| Polylang | WPML | WPML has broader plugin compatibility and translation memory but significantly more expensive ($99+/year vs Polylang Pro ~$99 one-time), heavier performance impact |
| Hello Elementor | Astra / Blocksy | Astra/Blocksy offer more built-in customization options but add weight; Hello is the minimalist choice for pure Elementor builds |
| LiteSpeed Cache | WP Rocket / W3 Total Cache | WP Rocket is excellent but requires separate license; LiteSpeed Cache is native to LiteSpeed servers and free with better integration |
| Child Theme Configurator | Manual child theme | Manual gives full control but Child Theme Configurator speeds development for standard setups |

**Installation:**

Core WordPress and WooCommerce are already installed on staging (mm.wedopixels.hu). For remaining plugins:

```bash
# Via WP-CLI (SSH access required)
wp plugin install polylang --activate
wp plugin install elementor --activate
wp plugin install elementor-pro --activate
wp plugin install litespeed-cache --activate

# Child theme setup (manual approach)
# Create directory: wp-content/themes/hello-child/
# Add style.css with template header pointing to "hello-elementor"
# Add functions.php with parent stylesheet enqueue
# Activate via wp theme activate hello-child
```

Or install via WordPress admin: Plugins > Add New > Upload Plugin (for owned premium plugins).

## Architecture Patterns

### Recommended Project Structure

```
wp-content/
├── themes/
│   ├── hello-elementor/           # Parent theme (never edit directly)
│   └── hello-child/                # Child theme (all customizations here)
│       ├── style.css               # Required: template header + custom CSS
│       ├── functions.php           # Required: enqueue parent styles, custom functions
│       ├── assets/                 # Optional: custom images, fonts, compiled CSS/JS
│       │   ├── css/
│       │   ├── js/
│       │   └── images/
│       ├── elementor/              # Optional: custom Elementor widgets
│       │   └── widgets/
│       │       └── custom-widget.php
│       ├── languages/              # Optional: translation files (.pot, .po, .mo)
│       └── inc/                    # Optional: helper functions, hooks
├── plugins/
│   ├── elementor/                  # Core Elementor
│   ├── elementor-pro/              # Elementor Pro (global widgets, Theme Builder)
│   ├── polylang/                   # Polylang core
│   ├── polylang-wc/                # Polylang for WooCommerce addon
│   ├── woocommerce/                # WooCommerce core
│   └── litespeed-cache/            # LiteSpeed Cache plugin
└── uploads/
    └── elementor/                  # Elementor templates, CSS cache
```

### Pattern 1: Child Theme Setup

**What:** A child theme inherits all functionality from the parent theme (Hello Elementor) while allowing safe customizations that survive parent theme updates.

**When to use:** Always when customizing a WordPress theme. Editing parent themes directly loses all changes on updates.

**Example:**

```php
// style.css (required header)
/*
 Theme Name:   Hello Child
 Template:     hello-elementor
 Description:  Custom child theme for Serenity shop
 Version:      1.0.0
 Text Domain:  hello-child
*/

// functions.php (enqueue parent stylesheet)
<?php
function hello_child_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('parent-style'),
        wp_get_theme()->get('Version')
    );
}
add_action( 'wp_enqueue_scripts', 'hello_child_enqueue_styles' );
```

**Source:** [WordPress Child Themes Official Documentation](https://developer.wordpress.org/themes/advanced-topics/child-themes/)

### Pattern 2: Custom Elementor Widget Registration

**What:** Extend Elementor's widget library with custom PHP widgets that integrate with Elementor's editor and use the design system (global colors/fonts).

**When to use:** When replicating specific Agntix design patterns that require custom HTML/CSS beyond standard Elementor widgets.

**Example:**

```php
// functions.php - Register custom widget
function register_custom_elementor_widgets( $widgets_manager ) {
    require_once( __DIR__ . '/elementor/widgets/custom-widget.php' );
    $widgets_manager->register( new \Custom_Elementor_Widget() );
}
add_action( 'elementor/widgets/register', 'register_custom_elementor_widgets' );

// elementor/widgets/custom-widget.php
class Custom_Elementor_Widget extends \Elementor\Widget_Base {
    public function get_name() {
        return 'custom_widget';
    }

    public function get_title() {
        return __( 'Custom Widget', 'hello-child' );
    }

    public function get_icon() {
        return 'eicon-code';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function register_controls() {
        // Control sections for editor
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'hello-child' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        // Add controls here
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        // Output HTML here
    }
}
```

**Source:** [Elementor Widget Development Documentation](https://developers.elementor.com/docs/widgets/simple-example/)

### Pattern 3: Polylang Subdirectory URL Configuration

**What:** Configure Polylang to use subdirectory URL structure (/en/) with Hungarian as default language (no prefix) and English as secondary language (/en/).

**When to use:** Must be configured during initial setup before creating any content — restructuring URLs after content creation causes broken links and SEO issues.

**Example:**

```php
// After Polylang activation, configure via admin UI:
// Languages > Settings > URL modifications
// - Enable "The language is set from the directory name in pretty permalinks"
// - Result: serenityshop.hu/ = Hungarian, serenityshop.hu/en/ = English

// Optional: Programmatic configuration check
if ( function_exists( 'pll_the_languages' ) ) {
    // Ensure Hungarian is default
    $default_lang = pll_default_language();
    if ( $default_lang !== 'hu' ) {
        // Log warning or update via Polylang settings
    }
}

// Language switcher in theme header (text labels, not flags)
<?php
if ( function_exists( 'pll_the_languages' ) ) {
    pll_the_languages( array(
        'show_flags' => 0,
        'show_names' => 1,
        'display_names_as' => 'slug', // Shows "HU / EN"
        'hide_if_empty' => 0,
    ) );
}
?>
```

**Source:** [Polylang URL Modifications Documentation](https://polylang.pro/documentation/support/guides/url-modifications/)

### Pattern 4: LiteSpeed Cache Standard Configuration

**What:** Enable LiteSpeed Cache with "Standard" preset for balanced performance without aggressive optimization that might break functionality.

**When to use:** Initial setup — start conservative, then fine-tune based on PageSpeed Insights testing.

**Example:**

```bash
# Via WP-CLI after plugin activation
wp litespeed-option set cache 1
wp litespeed-option set cache_mobile 1
wp litespeed-option set cache_rest 1
wp litespeed-option set cache_login 1
wp litespeed-option set cache_favicon 1

# Via admin UI:
# LiteSpeed Cache > Cache > Cache Tab
# - Enable Cache: ON
# - Cache Logged-in Users: OFF (for WooCommerce cart functionality)
# - Cache REST API: ON
# - Cache Mobile: ON

# Image Optimization (requires QUIC.cloud account)
# LiteSpeed Cache > Image Optimization
# - Optimize Original Images: ON
# - Optimize Losslessly: ON
# - Create WebP Versions: ON
# - WordPress Image Quality: 85

# Exclude WooCommerce dynamic pages from cache
# LiteSpeed Cache > Cache > Excludes
# - Do Not Cache URIs: /cart/, /checkout/, /my-account/
# - Do Not Cache Query Strings: add-to-cart, removed_item
```

**Source:** [LiteSpeed Cache Settings Guide 2026](https://onlinemediamasters.com/litespeed-cache-settings/)

### Pattern 5: WordPress Hardening Without Plugins

**What:** Security hardening via wp-config.php settings, file permissions, and server-level protection (Cloudflare) without relying on WordPress security plugins.

**When to use:** Initial server setup and ongoing maintenance — security as infrastructure, not application layer.

**Example:**

```php
// wp-config.php additions (above "That's all, stop editing!")

// Disable file editing via dashboard (prevent code injection if admin compromised)
define( 'DISALLOW_FILE_EDIT', true );

// Security keys and salts (generate fresh from https://api.wordpress.org/secret-key/1.1/salt/)
define('AUTH_KEY',         'put your unique phrase here');
define('SECURE_AUTH_KEY',  'put your unique phrase here');
// ... (all 8 keys)

// Force SSL for admin and login
define( 'FORCE_SSL_ADMIN', true );

// Limit post revisions to prevent database bloat
define( 'WP_POST_REVISIONS', 5 );

// Enable WordPress debug logging (staging only, disable on production)
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
@ini_set( 'display_errors', 0 );
```

```bash
# File permissions (via SSH)
# Directories: 755 (owner read/write/execute, group+others read/execute)
# Files: 644 (owner read/write, group+others read-only)
find /path/to/wordpress/ -type d -exec chmod 755 {} \;
find /path/to/wordpress/ -type f -exec chmod 644 {} \;

# wp-config.php: 600 or 640 (only owner can read/write)
chmod 600 wp-config.php

# .htaccess: 644 (standard, allows web server to read)
chmod 644 .htaccess
```

```apache
# .htaccess additions for security

# Protect wp-config.php from direct access
<Files "wp-config.php">
    Require all denied
</Files>

# Block access to wp-includes (except for core assets)
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    RewriteRule ^wp-admin/includes/ - [F,L]
    RewriteRule !^wp-includes/ - [S=3]
    RewriteRule ^wp-includes/[^/]+\.php$ - [F,L]
    RewriteRule ^wp-includes/js/tinymce/langs/.+\.php - [F,L]
    RewriteRule ^wp-includes/theme-compat/ - [F,L]
</IfModule>
```

**Source:** [WordPress Hardening Official Documentation](https://developer.wordpress.org/advanced-administration/security/hardening/)

### Anti-Patterns to Avoid

- **Editing parent theme directly:** All customizations should go in child theme — parent theme updates will overwrite direct edits
- **Installing content before Polylang setup:** Polylang must be configured BEFORE creating pages, posts, or products — retrofitting translations causes synchronization issues, broken permalinks, and orphaned content
- **Using @import for stylesheet enqueuing:** Deprecated method that increases page load time; use `wp_enqueue_style()` in functions.php instead
- **Aggressive caching without exclusions:** Caching WooCommerce cart/checkout pages breaks user sessions and prevents dynamic pricing; always exclude dynamic WooCommerce pages from cache
- **Hand-rolling security:** Don't build custom authentication, SQL escaping, or nonce validation — use WordPress core functions (`wp_verify_nonce()`, `$wpdb->prepare()`, `esc_html()`, `sanitize_text_field()`)
- **Loading all Elementor widgets:** Disabling unused Elementor widgets (Elementor > Settings > Features) reduces JavaScript bloat and improves page load times
- **Using Elementor Section/Column legacy system:** New Container element produces cleaner, more efficient markup than Section/Column; use Containers for better performance and DOM size
- **Skipping mobile testing:** With mobile-first indexing (Google uses mobile version for ranking), desktop-only testing misses viewport issues, touch target sizing, and 4G connection performance

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| Database queries | Raw SQL or manual escaping | `$wpdb->prepare()`, WP_Query | WordPress handles SQL injection prevention, caching, and multisite compatibility; custom SQL misses query caching and introduces security vulnerabilities |
| Translation/i18n | Custom language switching logic | Polylang + `__()`/`_e()` functions | Polylang handles URL rewriting, database schema, SEO (hreflang tags), and plugin compatibility; custom solutions break with plugin updates and miss RTL language support |
| Image optimization | Custom compression scripts | LiteSpeed Cache + QUIC.cloud | Image optimization involves WebP conversion, responsive srcset generation, lazy loading, and CDN integration; LiteSpeed handles all this with automatic updates for new formats (e.g., AVIF) |
| Caching logic | Custom transient/cache functions | LiteSpeed Cache (server-native) | Server-level caching is 10-100x faster than application-level; custom caching misses edge cases (logged-in users, dynamic content, cache purging on updates) and introduces stale content bugs |
| User roles/capabilities | Custom permission checks | WordPress roles (`add_role()`, `add_cap()`) | WordPress role system integrates with REST API, admin UI, and all plugins; custom systems break plugin compatibility and introduce privilege escalation bugs |
| SSL/HTTPS management | Custom HTTP-to-HTTPS redirects | WordPress `FORCE_SSL_ADMIN` + server config | Mixed content detection requires parsing all HTML output and rewriting URLs; WordPress core + server-level redirects handle this correctly, including edge cases (AJAX, REST API, admin-ajax.php) |
| Backup systems | Custom database export scripts | Server-level snapshots (VPS provider) | Full-system snapshots include files, database, server config, and cron jobs; custom WordPress backup plugins miss server config and introduce restore failures from PHP memory limits or timeouts |
| Security scanning | Custom malware detection | Cloudflare WAF + WordPress core updates | Security involves threat intelligence, zero-day exploit detection, rate limiting, geo-blocking, and virtual patching; custom solutions lag behind threat databases and miss distributed attacks |

**Key insight:** WordPress ecosystem has solved common problems with battle-tested solutions. Custom implementations introduce maintenance burden, security vulnerabilities, and compatibility issues. Use core WordPress functions, official plugins (Polylang, Elementor), and server-native tools (LiteSpeed Cache, VPS snapshots) rather than reinventing solutions.

## Common Pitfalls

### Pitfall 1: Polylang Setup Timing

**What goes wrong:** Installing Polylang after creating content (pages, posts, products, menus) forces manual translation of all existing content, breaks internal links, orphans media library items to single language, and causes SEO issues from URL structure changes.

**Why it happens:** Polylang modifies WordPress database schema (adds language taxonomy, term relationships) and permalink structure — existing content doesn't automatically associate with languages.

**How to avoid:**
1. Install and configure Polylang immediately after WordPress installation, before any content creation
2. Set default language (Hungarian) and add secondary language (English) via Languages > Settings
3. Configure URL structure (subdirectory) via Languages > Settings > URL modifications
4. Create language-specific menus before adding menu items
5. Install Polylang for WooCommerce addon BEFORE creating WooCommerce products

**Warning signs:**
- Products appear only in one language with no "Add translation" button in admin
- Language switcher shows same page URL for both languages
- Menu items don't change when switching languages
- Permalinks break after adding new language

**Recovery:** If Polylang is installed late, use Polylang's bulk translation UI (Languages > Tools) to associate existing content with default language, then manually create translations. Consider database backup before bulk operations.

**Sources:** [Polylang Launch Guide](https://polylang.pro/launch-multilingual-wordpress/), [Polylang Common Issues](https://coolplugins.net/polylang-plugin-issues-and-solutions/)

### Pitfall 2: Elementor DOM Bloat

**What goes wrong:** Excessive use of Sections, Columns, Inner Sections, and wrapper divs creates DOM sizes of 1,500+ elements, causing slow rendering on mobile devices, poor PageSpeed scores (below 70), high Cumulative Layout Shift (CLS), and browser memory issues.

**Why it happens:** Elementor's legacy Section/Column system wraps content in multiple nested divs for flexbox layouts. Each widget adds container elements. Heavy themes (not Hello) add additional wrappers.

**How to avoid:**
1. Use Hello Elementor parent theme (minimal markup) instead of heavy themes
2. Enable Elementor > Settings > Experiments > "Optimized DOM Output" (reduces wrapper divs)
3. Use Container element instead of Section/Column (cleaner markup, better performance)
4. Limit widgets per page: aim for <30 widgets, <10 sections, <15 columns
5. Avoid nested Inner Sections — restructure layout to use fewer containers
6. Disable unused Elementor widgets (Elementor > Settings > Features)
7. Use global widgets for repeated elements (footer, header) instead of duplicating

**Warning signs:**
- PageSpeed Insights reports "Avoid an excessive DOM size" (>1,000 elements)
- Mobile performance score <70 despite image optimization and caching
- Chrome DevTools Performance tab shows long rendering times
- Elementor editor becomes slow when editing page

**Measurement:** PageSpeed Insights > Diagnostics > "Avoid an excessive DOM size" — target <800 elements total, <32 depth, <60 children per node.

**Sources:** [Elementor Performance Guide](https://shortpixel.com/blog/elementor-performance-problems/), [Speed Up Elementor](https://onlinemediamasters.com/slow-elementor-website/)

### Pitfall 3: WooCommerce Page Caching

**What goes wrong:** Caching WooCommerce cart, checkout, or account pages serves stale HTML with wrong user data (shows other customers' cart contents, wrong order totals, wrong logged-in state), breaks AJAX add-to-cart functionality, and prevents dynamic pricing/shipping calculations.

**Why it happens:** Cache plugins serve pre-rendered HTML from cache without executing PHP — WooCommerce pages require dynamic PHP execution to load session data, calculate cart totals, and check user authentication.

**How to avoid:**
1. **Exclude WooCommerce pages from cache:** Configure LiteSpeed Cache > Cache > Excludes:
   - Do Not Cache URIs: `/cart/`, `/checkout/`, `/my-account/`, `/wc-api/*`
   - Do Not Cache Query Strings: `add-to-cart`, `removed_item`, `order-received`
2. **Use ESI (Edge Side Includes) for partial caching:** LiteSpeed Cache supports ESI to cache page framework while keeping cart widget/totals dynamic
3. **Enable "Cache Logged-in Users: OFF"** for WooCommerce sites
4. **Test cart functionality after enabling cache:** Add product, check cart, proceed to checkout, verify totals update correctly

**Warning signs:**
- Cart shows wrong number of items or wrong products
- Add to cart button doesn't update cart count in header
- Checkout page shows another customer's shipping address
- "You must be logged in" error when already logged in

**Testing:** Open site in incognito window, add product to cart, open second incognito window, verify second window doesn't show first window's cart items.

**Sources:** [LiteSpeed Cache WooCommerce Settings](https://onlinemediamasters.com/litespeed-cache-settings/), [WooCommerce Performance Best Practices](https://developer.woocommerce.com/docs/best-practices/performance/performance-optimization/)

### Pitfall 4: Mixed Content After SSL Migration

**What goes wrong:** After enabling HTTPS, browsers show "Not Secure" warning due to mixed content (HTTPS page loading HTTP resources like images, scripts, stylesheets), causing broken images, blocked scripts, and lost user trust/SEO penalties.

**Why it happens:** WordPress database stores absolute URLs (`http://example.com/image.jpg`) in post content, meta fields, and options. Enabling SSL doesn't automatically update these URLs to `https://`. Hardcoded theme/plugin URLs also cause issues.

**How to avoid:**
1. **Before SSL migration:** Create full database backup
2. **After SSL installation:** Update WordPress Address and Site Address in Settings > General to use `https://`
3. **Update database URLs:** Use WP-CLI search-replace or plugin (Really Simple SSL, Better Search Replace):
   ```bash
   wp search-replace 'http://mm.wedopixels.hu' 'https://mm.wedopixels.hu' --all-tables --dry-run
   wp search-replace 'http://mm.wedopixels.hu' 'https://mm.wedopixels.hu' --all-tables
   ```
4. **Force HTTPS in wp-config.php:**
   ```php
   define( 'FORCE_SSL_ADMIN', true );
   if ( $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https' ) {
       $_SERVER['HTTPS'] = 'on';
   }
   ```
5. **Add .htaccess redirect:**
   ```apache
   RewriteEngine On
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```
6. **Test with browser console:** Open site, check Console tab for "Mixed Content" warnings, fix reported URLs

**Warning signs:**
- Browser shows "Not Secure" or broken padlock icon
- Browser console shows "Mixed Content" errors
- Images don't load (broken image icons)
- Cloudflare Flexible SSL enabled instead of Full SSL (causes infinite redirect loops)

**Testing:** Open site in Chrome, check DevTools > Security tab for mixed content report. Use [Why No Padlock](https://www.whynopadlock.com/) to scan for mixed content.

**Sources:** [WordPress HTTPS Migration Guide](https://www.wpzoom.com/blog/wordpress-https-migration/), [Fix Mixed Content WordPress](https://www.hostinger.com/tutorials/fix-mixed-content-wordpress)

### Pitfall 5: Staging-to-Production Database Overwrite

**What goes wrong:** Pushing full database from staging to production overwrites live user data (customer orders, user accounts, form submissions, comments), destroys production environment settings (domain URLs, file paths), and breaks active user sessions.

**Why it happens:** Developers test on staging, assume "push to production" means migrating everything, and accidentally overwrite production database with staging data.

**How to avoid:**
1. **Never push full database from staging to production after launch** — only push code changes (themes, plugins, uploads)
2. **Use selective table synchronization:** Push only structural tables (options for settings, postmeta for content) while preserving production user data (wp_users, wp_usermeta, wp_woocommerce_order*)
3. **Document environment-specific settings:** Use `.env` files or WordPress constants for environment-specific configuration (database credentials, API keys, debug mode)
4. **WordPress migration best practice:**
   - **Code/theme changes:** Deploy via Git, FTP, or WP-CLI plugin updates
   - **Content changes (pre-launch):** Migrate full database via WP Migrate DB or All-in-One WP Migration
   - **Post-launch updates:** Manual content sync or use WP Sync DB plugin for selective table sync
5. **Always backup production before any deployment**
6. **Test on staging first, deploy code to production, verify manually**

**Warning signs:**
- Production shows staging domain URLs (mm.wedopixels.hu) instead of production URLs
- Customer orders from last week are missing
- Production admin login doesn't work (staging credentials were pushed)
- Production shows test content ("Lorem ipsum", test products) instead of live content

**Testing:** After deployment, verify production still shows live data (check recent orders in WooCommerce > Orders, verify user count matches pre-deployment, test checkout flow).

**Recovery:** Restore production database from backup immediately. Re-deploy only code changes (theme files, plugin files) via SFTP or Git.

**Sources:** [WordPress Staging to Production Workflow](https://pantheon.io/learning-center/wordpress/staging-to-production), [WP Staging Best Practices](https://wbcomdesigns.com/wordpress-dev-staging-production/)

### Pitfall 6: Cloudflare Flexible SSL Infinite Redirect

**What goes wrong:** Site enters infinite redirect loop (ERR_TOO_MANY_REDIRECTS) and becomes inaccessible after enabling Cloudflare SSL, caused by Cloudflare Flexible SSL mode combined with WordPress FORCE_SSL settings.

**Why it happens:** Cloudflare Flexible SSL encrypts connection between visitor and Cloudflare but uses HTTP between Cloudflare and origin server. WordPress detects HTTP connection and redirects to HTTPS, Cloudflare receives HTTPS redirect and sends HTTP to origin again, creating loop.

**How to avoid:**
1. **Use Cloudflare "Full (strict)" SSL mode** instead of "Flexible":
   - Cloudflare Dashboard > SSL/TLS > Overview > Full (strict)
   - Requires valid SSL certificate on origin server (already present on mm.wedopixels.hu)
2. **Verify origin server has SSL certificate installed** before enabling Cloudflare SSL
3. **Set WordPress to detect Cloudflare's forwarded protocol:**
   ```php
   // wp-config.php
   if ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) &&
        $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https' ) {
       $_SERVER['HTTPS'] = 'on';
   }
   define( 'FORCE_SSL_ADMIN', true );
   ```
4. **Enable Cloudflare "Always Use HTTPS"** redirect rule after verifying Full SSL works

**Warning signs:**
- Browser shows ERR_TOO_MANY_REDIRECTS error
- Browser address bar shows http:// briefly before error
- Cloudflare SSL/TLS mode is set to "Flexible"
- Can't access wp-admin (redirect loop)

**Testing:** Before enabling Cloudflare, verify direct origin server access via HTTPS works (bypass Cloudflare via hosts file or direct IP). After enabling Cloudflare, test https:// in incognito window.

**Recovery:** Disable Cloudflare proxy (set DNS to "DNS only" mode) via Cloudflare dashboard, access WordPress admin directly, fix wp-config.php if needed, re-enable Cloudflare with Full (strict) SSL.

**Sources:** [Cloudflare SSL Best Practices](https://www.cloudways.com/blog/wordpress-post-migration-checklist/), [Fix Cloudflare Redirect Loop](https://www.icdsoft.com/blog/how-to-fix-wordpress-ssl-issues-full-guide-to-https-mixed-content-and-security-warnings/)

### Pitfall 7: Polylang + WooCommerce Product Translation Without Addon

**What goes wrong:** Products appear untranslatable in admin (no "Add translation" button), product pages don't show in secondary language, cart/checkout break on language switch, and stock levels desynchronize between languages.

**Why it happens:** WooCommerce uses custom post types and meta fields that Polylang core doesn't automatically recognize. Without "Polylang for WooCommerce" addon, product data doesn't synchronize across translations.

**How to avoid:**
1. **Install "Polylang for WooCommerce" addon immediately after Polylang core** — not optional for WooCommerce sites
2. **Run Polylang setup wizard** after addon activation (automatically configures WooCommerce integration)
3. **Verify product translation UI appears** in WooCommerce > Products edit screen (language flags + "Add translation" link)
4. **Create product translations BEFORE adding variations** — variation data must be synchronized manually if base product already has variations
5. **Enable automatic synchronization** in Polylang > Settings > WooCommerce:
   - Sync product categories, tags, attributes
   - Sync stock levels across translations
   - Sync galleries and featured images

**Warning signs:**
- No language flags visible in WooCommerce > Products list
- Product pages show 404 error on language switch
- Cart shows product title in wrong language
- Stock level changes on Hungarian product don't reflect on English translation
- Checkout fails with "Product not available" error after language switch

**Testing:** Create product in Hungarian, add translation in English, verify both URLs work, add product to cart in Hungarian, switch to English, verify cart still shows product.

**Recovery:** If products exist before addon installation: backup database, install addon, run Polylang setup wizard, use Polylang > Languages > Products to bulk-assign existing products to default language, manually create translations.

**Sources:** [Polylang for WooCommerce Setup Guide](https://polylang.pro/how-to-create-a-multilingual-store-with-polylang-and-woocommerce/), [WooCommerce Multilingual Compatibility](https://woocustomdev.com/multilingual-plugins-for-woocommerce/)

## Code Examples

Verified patterns from official sources:

### WordPress Internationalization (i18n) for Theme

```php
// functions.php - Load theme text domain for translations
function hello_child_load_textdomain() {
    load_child_theme_textdomain( 'hello-child', get_stylesheet_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'hello_child_load_textdomain' );

// In theme templates - Always wrap strings in translation functions
<h1><?php _e( 'Welcome to Serenity Shop', 'hello-child' ); ?></h1>
<p><?php echo esc_html__( 'Custom pet memorials', 'hello-child' ); ?></p>

// With variables - Use sprintf for dynamic content
$product_name = 'Memorial Statue';
echo sprintf(
    __( 'You are viewing: %s', 'hello-child' ),
    esc_html( $product_name )
);

// Generate .pot file via WP-CLI
wp i18n make-pot /path/to/theme/ /path/to/theme/languages/hello-child.pot

// Generate .po and .mo files from .pot (manual or via Poedit)
// Hungarian: hello-child-hu_HU.po + hello-child-hu_HU.mo
// English: hello-child-en_US.po + hello-child-en_US.mo
```

**Source:** [WordPress i18n Documentation](https://developer.wordpress.org/themes/functionality/internationalization/)

### Elementor Global Widget (Reusable Component)

```php
// After creating widget in Elementor editor:
// Right-click widget > Save as Global
// Edit global widget once, changes reflect everywhere

// Programmatically detect global widgets in custom code
if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
    // Editor mode - show controls
} else {
    // Frontend - render cached output
}

// Use Template Widget for sections (Pro feature)
// Create template: Templates > Saved Templates > Add New > Section
// Insert via Elementor widget: Add > Template > Select saved template
// Update template once, all instances update automatically
```

**Source:** [Elementor Global Widget Guide](https://theplusaddons.com/blog/how-to-use-elementor-global-widget/)

### WooCommerce Custom User Role (Editor with Shop Access)

```php
// functions.php - Create custom role for content editor with shop management
function create_shop_content_editor_role() {
    if ( ! get_role( 'shop_content_editor' ) ) {
        add_role(
            'shop_content_editor',
            __( 'Shop Content Editor', 'hello-child' ),
            array(
                // Editor capabilities (content management)
                'edit_posts'             => true,
                'edit_others_posts'      => true,
                'edit_published_posts'   => true,
                'publish_posts'          => true,
                'delete_posts'           => true,
                'delete_others_posts'    => true,
                'delete_published_posts' => true,
                'read'                   => true,
                'upload_files'           => true,

                // WooCommerce product management
                'edit_products'          => true,
                'edit_others_products'   => true,
                'edit_published_products' => true,
                'publish_products'       => true,
                'delete_products'        => true,
                'manage_product_terms'   => true,
                'edit_product_terms'     => true,
                'assign_product_terms'   => true,

                // Prevent settings/plugin access
                'manage_options'         => false,
                'edit_theme_options'     => false,
                'install_plugins'        => false,
                'activate_plugins'       => false,
            )
        );
    }
}
add_action( 'init', 'create_shop_content_editor_role' );

// Assign role to user via WP-CLI
// wp user set-role <user-id> shop_content_editor

// Or via admin UI: Users > Edit User > Role > Shop Content Editor
```

**Source:** [WooCommerce Roles and Capabilities](https://woocommerce.com/document/roles-capabilities/), [WordPress Custom User Roles](https://wpvibes.com/blog/managing-user-roles-permissions-in-wordpress/)

### WP-CLI Batch Commands for Theme/Plugin Updates

```bash
# Check for updates (safe, read-only)
wp core check-update
wp plugin list --update=available
wp theme list --update=available

# Update WordPress core (always backup first)
wp core update
wp core update-db  # Update database schema if needed

# Update plugins (security plugins first)
wp plugin update litespeed-cache  # Update cache plugin first
wp plugin update polylang polylang-pro  # Update bilingual infrastructure
wp plugin update woocommerce  # Update WooCommerce
wp plugin update elementor elementor-pro  # Update page builder

# Update all plugins (use with caution on production)
wp plugin update --all

# Flush caches after updates
wp cache flush  # Object cache
wp litespeed-purge all  # LiteSpeed Cache
wp rewrite flush  # Permalink cache

# Database optimization (run periodically)
wp db optimize  # Optimize database tables
wp transient delete --all  # Clear expired transients

# Verify site health after updates
wp core verify-checksums  # Verify core files integrity
wp plugin verify-checksums --all  # Verify plugin files integrity
```

**Source:** [WP-CLI Commands Guide 2026](https://www.techedubyte.com/wp-cli-commands-wordpress-updates-2026/), [WP-CLI Official Handbook](https://make.wordpress.org/cli/handbook/)

### Polylang Language Switcher (Custom Placement)

```php
// In theme header.php or Elementor custom widget
// Text labels (HU / EN), no flags, clean design
<div class="language-switcher">
    <?php
    if ( function_exists( 'pll_the_languages' ) ) {
        $args = array(
            'show_flags'        => 0,        // No flag icons
            'show_names'        => 1,        // Show language names
            'display_names_as'  => 'slug',   // Display as "HU" / "EN" not "Hungarian"
            'hide_if_empty'     => 0,        // Always show switcher
            'echo'              => 0,        // Return instead of echo
        );

        $switcher = pll_the_languages( $args );

        // Custom formatting for "HU / EN" with separator
        $languages = explode( '</li>', $switcher );
        $output = array();

        foreach ( $languages as $lang ) {
            if ( trim( $lang ) ) {
                // Extract text between <a> tags
                preg_match( '/<a[^>]*>(.*?)<\/a>/', $lang, $matches );
                if ( isset( $matches[1] ) ) {
                    $output[] = strip_tags( $lang, '<a>' );
                }
            }
        }

        echo implode( ' <span class="lang-sep">/</span> ', $output );
    }
    ?>
</div>

<!-- Styling -->
<style>
.language-switcher {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    color: #141414;
}

.language-switcher a {
    color: #141414;
    text-decoration: none;
    transition: color 0.3s;
}

.language-switcher a:hover,
.language-switcher .lang-item-first a {  /* Current language */
    color: #2E2D2D;
    font-weight: 700;
}

.language-switcher .lang-sep {
    color: #999;
    font-weight: 400;
}
</style>
```

**Source:** [Polylang Language Switcher Customization](https://polylang.wordpress.com/documentation/setting-up-a-wordpress-multilingual-site-with-polylang/settings/)

### Cloudflare API: Purge Cache After Content Update

```php
// functions.php - Auto-purge Cloudflare cache when WooCommerce product updated
function purge_cloudflare_cache_on_product_update( $post_id ) {
    // Only run on product updates, not drafts/revisions
    if ( 'product' !== get_post_type( $post_id ) || wp_is_post_revision( $post_id ) ) {
        return;
    }

    // Cloudflare credentials (store in wp-config.php or .env)
    $zone_id = defined( 'CLOUDFLARE_ZONE_ID' ) ? CLOUDFLARE_ZONE_ID : '';
    $api_key = defined( 'CLOUDFLARE_API_KEY' ) ? CLOUDFLARE_API_KEY : '';
    $email   = defined( 'CLOUDFLARE_EMAIL' ) ? CLOUDFLARE_EMAIL : '';

    if ( empty( $zone_id ) || empty( $api_key ) || empty( $email ) ) {
        return;
    }

    // Purge entire cache (safe, LiteSpeed Cache will rebuild on next visit)
    $api_url = "https://api.cloudflare.com/client/v4/zones/{$zone_id}/purge_cache";

    $response = wp_remote_post( $api_url, array(
        'headers' => array(
            'X-Auth-Email' => $email,
            'X-Auth-Key'   => $api_key,
            'Content-Type' => 'application/json',
        ),
        'body' => json_encode( array( 'purge_everything' => true ) ),
    ) );

    // Log response for debugging (staging only)
    if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
        error_log( 'Cloudflare cache purge: ' . print_r( $response, true ) );
    }
}
add_action( 'woocommerce_update_product', 'purge_cloudflare_cache_on_product_update' );

// Or use WP-CLI to purge Cloudflare cache manually
// wp litespeed-purge all  # Purges LiteSpeed Cache
// Then use Cloudflare dashboard or API to purge Cloudflare edge cache
```

**Source:** [Cloudflare API Documentation](https://developers.cloudflare.com/api/), [WooCommerce Performance Optimization](https://kinsta.com/blog/woocommerce-optimization/)

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| Elementor Section/Column layout | Container element | Elementor 3.16 (2023) | 30-50% reduction in DOM size, better mobile performance, cleaner CSS generation |
| @import stylesheets in child theme | wp_enqueue_style() in functions.php | WordPress 3.3 (2011) | Parallel CSS loading vs sequential, faster page render, proper dependency management |
| WPML for multilingual | Polylang (especially with WooCommerce) | Polylang matured ~2020 | Lower cost ($99 vs $199/year), better performance, simpler UI for non-enterprise sites |
| Manual SSL certificate renewal | Let's Encrypt auto-renewal | Let's Encrypt stable 2016 | Free SSL, automatic 90-day renewal, no downtime from expired certificates |
| Page cache plugins (W3 Total Cache, WP Super Cache) | Server-native caching (LiteSpeed Cache) | LiteSpeed Cache mature 2020+ | 10-100x faster than PHP-based caching, edge-side includes (ESI) for dynamic content |
| Cloudflare Flexible SSL | Cloudflare Full (strict) SSL | Best practice clarified ~2019 | Eliminates MITM vulnerability between Cloudflare and origin, prevents redirect loops |
| WordPress 6.7 | WordPress 6.9 (current) | Released Dec 2025 | WooCommerce 10.5 requires WP 6.8+, improved block editor performance, PHP 8.0+ support |
| WooCommerce 6.x | WooCommerce 10.5 | Released Feb 2026 | WordPress 6.9 compatibility, improved mobile checkout, better stock management |
| Security plugins (Wordfence, Sucuri) | Cloudflare WAF + WordPress hardening | Cloudflare WAF matured 2021+ | Server-level protection faster than PHP plugins, no plugin overhead, better threat intelligence |
| Manual backups via plugins | VPS provider snapshots | Infrastructure best practice | Full system backup (files + DB + server config), instant rollback, no PHP memory limits |

**Deprecated/outdated:**
- **Elementor Section/Column system:** Still supported but "legacy" — Container element is future, produces cleaner code. Convert old layouts via Elementor > Tools > Convert Section to Container.
- **@import in CSS:** Deprecated since CSS2.1 for performance reasons — blocks parallel loading. Modern WordPress uses `wp_enqueue_style()` with dependency management.
- **WPML for small sites:** Still dominant for enterprise/agencies with translation memory needs, but Polylang offers better value and performance for single-site WooCommerce shops.
- **Cloudflare Flexible SSL:** Deprecated for security — leaves origin-to-Cloudflare connection unencrypted. Use Full (strict) with Let's Encrypt certificate.
- **WordPress security plugins for Cloudflare users:** Redundant — Cloudflare WAF provides better protection at edge, faster than PHP-based scanning. Only add WordPress-level security if NOT using Cloudflare WAF.
- **Manual database cleanup plugins:** Still useful but heavy — VPS cron jobs or WP-CLI scheduled commands (`wp transient delete --all`, `wp db optimize`) more efficient for server-level optimization.

## Open Questions

### 1. Agntix Theme License and Access

**What we know:** Context states "All required plugins already owned and available" and reference site is https://wp.aqlova.com/agntix/modern-shop/

**What's unclear:**
- Is Agntix theme already purchased and licensed?
- Do we have access to Agntix theme files for analysis, or only public demo site inspection?
- If only demo access, can we replicate design legally via custom Elementor widgets (clean-room implementation)?

**Recommendation:**
- **If Agntix licensed:** Install Agntix theme as reference, use Elementor to customize it, create child theme for modifications
- **If not licensed:** Analyze demo site's public HTML/CSS/JS (browser DevTools), create custom Elementor widgets that replicate visual design without copying code — this is legal "design inspiration" vs copyright infringement
- Clarify with user before planning phase

### 2. QUIC.cloud Account for LiteSpeed Image Optimization

**What we know:** LiteSpeed Cache plugin includes image optimization (WebP conversion, lossless compression) via QUIC.cloud CDN, which requires separate account registration

**What's unclear:**
- Does VPS hosting provider include QUIC.cloud access, or requires separate signup?
- What's the cost model (free tier limits, paid plans)?
- Is QUIC.cloud CDN needed for subdirectory multilingual setup (potential URL rewriting conflicts)?

**Recommendation:**
- **Phase 1 planning:** Include task to register QUIC.cloud account and test integration
- **Alternative if QUIC.cloud incompatible:** Use ShortPixel or Imagify plugin for image optimization (both have WooCommerce integration and Polylang compatibility)
- Test with small batch of images on staging before committing to optimization strategy

### 3. Staging-to-Production Migration Timing

**What we know:** All development happens on staging (mm.wedopixels.hu), production is serenityshop.hu (registered but not yet active)

**What's unclear:**
- When is production migration scheduled (Phase 1 end, or later phase)?
- Is production domain already pointed to VPS (DNS configured), or needs DNS migration from registrar?
- Migration approach: Full site migration (All-in-One WP Migration), or manual database export + file sync?

**Recommendation:**
- **If production migration in Phase 1:** Add migration plan task (DNS cutover, database search-replace for domain URLs, SSL certificate generation for serenityshop.hu, Cloudflare setup)
- **If production migration deferred:** Keep Phase 1 scope to staging only, add note that production URLs in wp-config and database will need search-replace during future migration
- Clarify timeline with user

### 4. WooCommerce Product Import Strategy

**What we know:** Site will have 6 product types (szobor, urna, tábla, Funko Pop, kulcstartó, lámpa), requirement PROD-01 lists these products

**What's unclear:**
- Are product photos and descriptions already prepared, or need creation in later phase?
- Product data format: Excel/CSV for bulk import, or manual entry?
- Product variations: Do all products have size/color/material options that need WooCommerce variation setup?

**Recommendation:**
- **Phase 1 scope:** Set up WooCommerce + Polylang product infrastructure only, create 1-2 demo products to validate translation workflow
- **Phase 2 scope:** Bulk product import with real photos and bilingual descriptions
- If product data not ready, Phase 1 can proceed with placeholder products to test checkout and quote request system

### 5. WordPress Debug Mode for Staging vs Production

**What we know:** WordPress hardening includes debug settings in wp-config.php, staging is for development/testing

**What's unclear:**
- Should staging environment have WP_DEBUG enabled for development visibility, or disabled to match production?
- Query Monitor plugin (performance debugging) — install on staging only, or production too for ongoing monitoring?

**Recommendation:**
- **Staging:** Enable WP_DEBUG, WP_DEBUG_LOG, WP_DEBUG_DISPLAY for development visibility, install Query Monitor
- **Production:** Disable all debug modes, remove Query Monitor, enable error logging to file only (not screen)
- Add staging/production environment detection in wp-config.php:
  ```php
  if ( strpos( $_SERVER['HTTP_HOST'], 'mm.wedopixels.hu' ) !== false ) {
      // Staging environment
      define( 'WP_DEBUG', true );
      define( 'WP_DEBUG_LOG', true );
      define( 'WP_DEBUG_DISPLAY', false );
  } else {
      // Production environment
      define( 'WP_DEBUG', false );
  }
  ```

## Sources

### Primary (HIGH confidence)

- [WordPress Official Developer Documentation](https://developer.wordpress.org/) - Hardening, child themes, internationalization, file permissions
- [WooCommerce Official Documentation](https://woocommerce.com/documentation/) - Roles, performance optimization, product management
- [WooCommerce Developer Resources](https://developer.woocommerce.com/) - Performance best practices, API integration, compatibility
- [Polylang Official Documentation](https://polylang.pro/documentation/) - URL modifications, WooCommerce integration, setup wizard
- [Elementor Developers Documentation](https://developers.elementor.com/) - Widget development, hooks, performance optimization
- [LiteSpeed Cache Official Docs](https://docs.litespeedtech.com/lscache/lscwp/) - Configuration, optimization settings, QUIC.cloud integration
- [Cloudflare Developer Documentation](https://developers.cloudflare.com/) - WAF configuration, SSL settings, DDoS protection, API usage
- [WP-CLI Official Handbook](https://make.wordpress.org/cli/handbook/) - Command reference, remote execution, batch operations

### Secondary (MEDIUM confidence)

- [WordPress 6.9 Release Notes](https://wordpress.org/news/) - Current stable version (December 2025), WooCommerce compatibility requirements
- [WooCommerce 10.5 Release Notes](https://developer.woocommerce.com/releases/) - Latest stable (February 2026), WordPress 6.8+ requirement
- [Agntix Modern Shop Demo Analysis](https://wp.aqlova.com/agntix/modern-shop/) - WebFetch analysis, color palette (#F4F0EA, #141414, #ffffff), Inter font, grid-based layout
- [Polylang Launch Guide](https://polylang.pro/launch-multilingual-wordpress/) - 15 expert tips verified against official docs
- [Elementor Performance Guide 2026](https://onlinemediamasters.com/slow-elementor-website/) - Community best practices verified with official experiments
- [LiteSpeed Cache Settings Guide 2026](https://onlinemediamasters.com/litespeed-cache-settings/) - Standard preset recommendations cross-verified with official docs
- [WordPress HTTPS Migration Guide](https://www.wpzoom.com/blog/wordpress-https-migration/) - Mixed content resolution verified with WPBeginner guide
- [WooCommerce Performance Optimization](https://developer.woocommerce.com/docs/best-practices/performance/performance-optimization/) - Official developer documentation with performance benchmarks

### Tertiary (LOW confidence - requires validation)

- [WordPress Common Mistakes 2026](https://webdesignerindia.medium.com/7-wordpress-mistakes-hurt-business-websites-2026-08552cbc0adf) - Medium article, general pitfalls, needs official doc verification
- [Polylang Common Issues](https://coolplugins.net/polylang-plugin-issues-and-solutions/) - Third-party plugin developer insights, useful but not official Polylang docs
- [Elementor Theme Alternatives 2026](https://theplusaddons.com/blog/best-hello-elementor-theme-alternatives/) - Plugin vendor blog, compare against official Elementor blog recommendations
- Community forum posts (WordPress.org support forums, GitHub issues) - Useful for discovering edge cases but require verification against official docs before inclusion in plan

## Metadata

**Confidence breakdown:**
- **Standard stack:** HIGH - All versions verified from official plugin repositories (wordpress.org, woocommerce.com, polylang.pro), requirements cross-checked with compatibility matrices
- **Architecture patterns:** HIGH - Code examples sourced from WordPress Developer documentation, Elementor developer docs, official GitHub repositories with active maintenance
- **Pitfalls:** MEDIUM-HIGH - Mix of official documentation (hardening, performance) and community-verified patterns (Polylang timing issues, Cloudflare SSL), all cross-referenced with multiple sources
- **Agntix reference site:** MEDIUM - Analysis based on WebFetch of public demo site, visual inspection, DevTools analysis; not official documentation but verifiable design patterns

**Research date:** 2026-02-10
**Valid until:** 2026-03-31 (45 days) - WordPress and WooCommerce have monthly release cycles; major version changes (WordPress 7.0 planned February 2026) may affect recommendations. LiteSpeed Cache and Polylang have quarterly updates. Re-verify before Phase 6 (Launch Optimization) for latest PageSpeed best practices and Core Web Vitals thresholds.
