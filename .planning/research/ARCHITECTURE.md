# Architecture Research

**Domain:** Premium bilingual WordPress webshop with quote-based ordering
**Researched:** 2026-02-09
**Confidence:** MEDIUM

## Standard Architecture

### System Overview (Phase 1: Template-Based)

```
┌─────────────────────────────────────────────────────────────┐
│                    PRESENTATION LAYER                        │
├─────────────────────────────────────────────────────────────┤
│  ┌─────────┐  ┌─────────┐  ┌─────────┐  ┌─────────┐        │
│  │ Product │  │  Quote  │  │Language │  │  Admin  │        │
│  │  Pages  │  │  Form   │  │Switcher │  │  Panel  │        │
│  └────┬────┘  └────┬────┘  └────┬────┘  └────┬────┘        │
│       │            │            │            │              │
├───────┴────────────┴────────────┴────────────┴──────────────┤
│                    APPLICATION LAYER                         │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────────────────────────────────────────────┐   │
│  │              WordPress Core + Theme                   │   │
│  │  ┌────────────┐  ┌────────────┐  ┌────────────┐     │   │
│  │  │ WooCommerce│  │WPML/Polylang│  │Quote Plugin│     │   │
│  │  │   Engine   │  │   Engine    │  │  Handler   │     │   │
│  │  └────────────┘  └────────────┘  └────────────┘     │   │
│  └──────────────────────────────────────────────────────┘   │
├─────────────────────────────────────────────────────────────┤
│                      DATA LAYER                              │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐    │
│  │wp_posts  │  │wp_postmeta│ │wp_options│  │uploads/  │    │
│  │(Products)│  │(CustomData)│ │(Settings)│  │ (Images) │    │
│  └──────────┘  └──────────┘  └──────────┘  └──────────┘    │
└─────────────────────────────────────────────────────────────┘
```

### System Overview (Later Phases: Custom Development)

```
┌─────────────────────────────────────────────────────────────┐
│                    PRESENTATION LAYER                        │
├─────────────────────────────────────────────────────────────┤
│  ┌─────────┐  ┌─────────┐  ┌─────────┐  ┌─────────┐        │
│  │Product  │  │Step-by- │  │Chatbot  │  │  Admin  │        │
│  │ Catalog │  │  Step   │  │  Widget │  │Dashboard│        │
│  │         │  │Configure│  │         │  │         │        │
│  └────┬────┘  └────┬────┘  └────┬────┘  └────┬────┘        │
│       │            │            │            │              │
├───────┴────────────┴────────────┴────────────┴──────────────┤
│                    APPLICATION LAYER                         │
├─────────────────────────────────────────────────────────────┤
│  ┌────────────┐  ┌────────────┐  ┌────────────┐            │
│  │   Custom   │  │  REST API  │  │  AI Tools  │            │
│  │   Theme    │  │ Endpoints  │  │  (Internal)│            │
│  └─────┬──────┘  └─────┬──────┘  └─────┬──────┘            │
│        │                │                │                  │
│  ┌─────┴────────────────┴────────────────┴──────────┐       │
│  │          Core WordPress + WooCommerce              │       │
│  │  ┌────────────┐  ┌────────────┐  ┌────────────┐  │       │
│  │  │Translation │  │  Chatbot   │  │Configurator│  │       │
│  │  │   Engine   │  │Integration │  │   Logic    │  │       │
│  │  └────────────┘  └────────────┘  └────────────┘  │       │
│  └───────────────────────────────────────────────────┘       │
├─────────────────────────────────────────────────────────────┤
│                      DATA LAYER                              │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐    │
│  │ Products │  │Quote Data│  │  Config  │  │  Media   │    │
│  │  & Meta  │  │& Uploads │  │ Options  │  │ Library  │    │
│  └──────────┘  └──────────┘  └──────────┘  └──────────┘    │
└─────────────────────────────────────────────────────────────┘
```

### Component Responsibilities

| Component | Responsibility | Typical Implementation |
|-----------|----------------|------------------------|
| **Theme Layer** | Visual presentation, template structure, responsive design | Initially: Premium WordPress theme (e.g., Divi, Astra)<br>Later: Custom child theme or fully custom theme |
| **WooCommerce Core** | Product management, order/quote data structures, admin interfaces | WooCommerce plugin (remains constant across phases) |
| **Quote Handler** | Form processing, file uploads, quote request workflow | Phase 1: YITH Request a Quote or similar plugin<br>Later: Custom implementation via REST API |
| **Translation Engine** | Bilingual content, language switching, URL structure | Polylang (recommended) or WPML<br>Manages posts, products, taxonomies |
| **Product Configurator** | Step-by-step product customization, visual preview | Phase 1: Not implemented<br>Later: Custom blocks + REST API or plugin like WP Configurator |
| **Chatbot Integration** | FAQ automation, pricing guidance, customer interaction | Later phase: API-based integration (OpenAI/custom)<br>RAG technology for knowledge retrieval |
| **File Upload Manager** | Pet photo uploads, storage, processing | WordPress Media Library integration<br>Custom metadata for quote association |
| **Admin Dashboard** | Product availability toggle, quote management, order processing | WordPress admin + WooCommerce admin<br>Custom meta boxes for special fields |
| **AI Line Art Tool** | Convert pet photos to line art (internal use) | Custom WordPress admin tool<br>API integration with image processing service |

## Recommended Project Structure

### Phase 1: Template-Based Structure

```
wp-content/
├── themes/
│   ├── [parent-theme]/        # Premium theme (e.g., Astra, GeneratePress)
│   └── serenity-child/         # Child theme for customizations
│       ├── style.css           # Child theme stylesheet
│       ├── functions.php       # Custom hooks, enqueues
│       ├── woocommerce/        # WooCommerce template overrides
│       │   ├── single-product.php
│       │   └── archive-product.php
│       ├── templates/          # Custom page templates
│       │   └── quote-request.php
│       └── assets/
│           ├── css/            # Custom styles
│           ├── js/             # Custom scripts
│           └── images/         # Branding assets
├── plugins/
│   ├── woocommerce/            # Core e-commerce
│   ├── polylang/               # Bilingual functionality (recommended)
│   ├── yith-woocommerce-request-a-quote/  # Quote workflow
│   └── serenity-helpers/       # Custom functionality plugin (site-specific code)
│       ├── serenity-helpers.php
│       ├── includes/
│       │   ├── quote-handler.php
│       │   └── product-meta.php
│       └── assets/
└── uploads/
    └── quote-uploads/          # Organized pet photo uploads
```

### Later Phases: Custom Development Structure

```
wp-content/
├── themes/
│   └── serenity-custom/        # Custom theme (forked or from scratch)
│       ├── style.css
│       ├── functions.php
│       ├── inc/                # Theme functionality
│       │   ├── theme-setup.php
│       │   ├── woocommerce.php
│       │   └── blocks/         # Custom Gutenberg blocks
│       │       ├── product-configurator/
│       │       └── chatbot-widget/
│       ├── woocommerce/        # Full WooCommerce template control
│       ├── templates/
│       │   ├── configurator.php
│       │   └── quote-flow.php
│       └── assets/
│           ├── src/            # Source files (React, SCSS)
│           └── dist/           # Compiled assets
├── plugins/
│   ├── woocommerce/
│   ├── polylang/
│   └── serenity-core/          # Custom plugin for all business logic
│       ├── serenity-core.php
│       ├── includes/
│       │   ├── api/            # REST API endpoints
│       │   │   ├── class-quote-endpoint.php
│       │   │   ├── class-configurator-endpoint.php
│       │   │   └── class-chatbot-endpoint.php
│       │   ├── admin/          # Admin interfaces
│       │   │   ├── class-availability-toggle.php
│       │   │   └── class-ai-line-art-tool.php
│       │   ├── configurator/   # Product configurator logic
│       │   ├── chatbot/        # Chatbot integration
│       │   └── integrations/   # Third-party integrations
│       └── assets/
└── uploads/
    ├── quote-uploads/
    └── generated-line-art/     # AI-generated images
```

### Structure Rationale

- **Child Theme Approach (Phase 1):** Allows template-based start while preserving ability to receive parent theme updates. Keeps customizations separate and maintainable. All site-specific functionality goes in a custom plugin, not the child theme, for portability.

- **Custom Theme Approach (Later Phases):** When customizations become extensive, a custom theme provides full control without parent theme overhead. Can start as a forked child theme that becomes standalone.

- **Plugin-Based Business Logic:** Following WordPress best practices, all site-specific functionality (quote handling, configurator, chatbot, API endpoints) lives in a custom plugin, not the theme. This ensures functionality persists across theme changes.

- **Separation of Concerns:** Theme handles presentation, plugin handles business logic, WooCommerce handles product/order data structures.

## Architectural Patterns

### Pattern 1: Child Theme Progressive Enhancement

**What:** Start with a well-coded parent theme (Genesis Framework, GeneratePress, Astra) and progressively override only what's needed via a child theme. Keep customizations minimal initially.

**When to use:** Phase 1 when speed-to-market matters and customization needs are moderate (custom colors, fonts, layout tweaks, template overrides).

**Trade-offs:**
- **Pros:** Fast setup, inherits parent theme security updates, reduced development time, well-tested foundation
- **Cons:** Limited by parent theme architecture, potential bloat from unused parent theme features, harder to make radical design changes

**Example:**
```php
// serenity-child/functions.php
<?php
// Enqueue parent and child theme styles
add_action( 'wp_enqueue_scripts', 'serenity_child_enqueue_styles' );
function serenity_child_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style', get_stylesheet_uri(), array('parent-style') );
}

// Add custom WooCommerce hooks
add_filter( 'woocommerce_product_tabs', 'serenity_custom_product_tabs' );
function serenity_custom_product_tabs( $tabs ) {
    $tabs['quote_info'] = array(
        'title' => __( 'Request a Quote', 'serenity' ),
        'priority' => 50,
        'callback' => 'serenity_quote_tab_content'
    );
    return $tabs;
}
```

### Pattern 2: Plugin-Based Business Logic (Site-Specific Plugin)

**What:** All custom functionality that's not presentation-related goes into a site-specific plugin. This includes quote handling, custom post types, REST API endpoints, admin interfaces, and integrations.

**When to use:** Always. From Phase 1 onwards. Theme is for presentation, plugin is for functionality.

**Trade-offs:**
- **Pros:** Functionality survives theme changes, easier to test in isolation, clearer separation of concerns, portable across environments
- **Cons:** Adds one more component to maintain, requires understanding of plugin development patterns

**Example:**
```php
// plugins/serenity-helpers/serenity-helpers.php
<?php
/**
 * Plugin Name: Serenity Helpers
 * Description: Custom functionality for Serenity pet memorial webshop
 */

// Register custom quote request post type
add_action( 'init', 'serenity_register_quote_post_type' );
function serenity_register_quote_post_type() {
    register_post_type( 'quote_request', array(
        'public' => false,
        'show_ui' => true,
        'capability_type' => 'post',
        'supports' => array( 'title', 'editor', 'custom-fields' ),
        'labels' => array( 'name' => 'Quote Requests' )
    ));
}

// Custom REST API endpoint for quote submission
add_action( 'rest_api_init', 'serenity_register_quote_endpoint' );
function serenity_register_quote_endpoint() {
    register_rest_route( 'serenity/v1', '/quote', array(
        'methods' => 'POST',
        'callback' => 'serenity_handle_quote_submission',
        'permission_callback' => '__return_true'
    ));
}
```

### Pattern 3: WooCommerce Product Meta Extension

**What:** Extend WooCommerce product data model with custom fields using hooks and the postmeta table. Store product-specific data like production time, material requirements, availability status.

**When to use:** When products need additional structured data beyond standard WooCommerce fields.

**Trade-offs:**
- **Pros:** Native integration with WooCommerce admin, survives WooCommerce updates, uses WordPress's native meta system
- **Cons:** Not type-safe, requires sanitization/validation on every save, can get messy with many custom fields

**Example:**
```php
// Add custom field to product admin
add_action( 'woocommerce_product_options_general_product_data', 'serenity_add_custom_fields' );
function serenity_add_custom_fields() {
    woocommerce_wp_text_input( array(
        'id' => '_production_days',
        'label' => __( 'Production Time (days)', 'serenity' ),
        'desc_tip' => true,
        'description' => __( 'How many days to produce this item', 'serenity' ),
        'type' => 'number'
    ));

    woocommerce_wp_checkbox( array(
        'id' => '_currently_available',
        'label' => __( 'Currently Available', 'serenity' ),
        'description' => __( 'Check to show on site', 'serenity' )
    ));
}

// Save custom fields
add_action( 'woocommerce_process_product_meta', 'serenity_save_custom_fields' );
function serenity_save_custom_fields( $post_id ) {
    $production_days = isset( $_POST['_production_days'] ) ? sanitize_text_field( $_POST['_production_days'] ) : '';
    update_post_meta( $post_id, '_production_days', $production_days );

    $available = isset( $_POST['_currently_available'] ) ? 'yes' : 'no';
    update_post_meta( $post_id, '_currently_available', $available );
}
```

### Pattern 4: REST API Controller Pattern for Custom Endpoints

**What:** Use WordPress REST API controller pattern for later phases when building custom configurator, chatbot endpoints, or admin tools. Organize endpoints with namespacing, versioning, and proper request/response handling.

**When to use:** Later phases (configurator, chatbot, AI tools). Not needed in Phase 1.

**Trade-offs:**
- **Pros:** Standard WordPress pattern, versioning support, built-in request validation, permission callbacks
- **Cons:** More boilerplate code, requires understanding of REST API infrastructure

**Example:**
```php
// Configurator REST API endpoint
class Serenity_Configurator_Controller extends WP_REST_Controller {

    public function register_routes() {
        $namespace = 'serenity/v1';

        register_rest_route( $namespace, '/configurator/(?P<id>\d+)', array(
            array(
                'methods' => WP_REST_Server::READABLE,
                'callback' => array( $this, 'get_product_config' ),
                'permission_callback' => '__return_true',
                'args' => array(
                    'id' => array(
                        'validate_callback' => function($param) {
                            return is_numeric($param);
                        }
                    )
                )
            ),
            array(
                'methods' => WP_REST_Server::CREATABLE,
                'callback' => array( $this, 'save_configuration' ),
                'permission_callback' => '__return_true'
            )
        ));
    }

    public function get_product_config( $request ) {
        $product_id = $request['id'];
        $config_data = get_post_meta( $product_id, '_configurator_options', true );

        return new WP_REST_Response( array(
            'product_id' => $product_id,
            'options' => $config_data
        ), 200 );
    }
}
```

### Pattern 5: Translation Content Duplication (Polylang/WPML)

**What:** Bilingual content is stored as separate posts/products with language relationships managed by the translation plugin. Each language version is a distinct entity in the database.

**When to use:** From Phase 1. Critical for Hungarian + English support.

**Trade-offs:**
- **Pros:** Each language fully customizable, WordPress-native approach (uses taxonomies), works with all WooCommerce features
- **Cons:** Content must be duplicated (not auto-translated), more admin work to maintain both versions, potential for content drift between languages

**Example:**
```php
// Polylang language switcher in header
<?php if ( function_exists( 'pll_the_languages' ) ) : ?>
    <div class="language-switcher">
        <?php pll_the_languages( array(
            'dropdown' => 0,
            'show_names' => 1,
            'display_names_as' => 'slug',
            'show_flags' => 1,
            'hide_current' => 0
        )); ?>
    </div>
<?php endif; ?>

// Get translated product
$product_id = get_the_ID();
if ( function_exists( 'pll_get_post' ) ) {
    $en_product_id = pll_get_post( $product_id, 'en' );
    $hu_product_id = pll_get_post( $product_id, 'hu' );
}
```

### Pattern 6: Incremental Theme Migration (Strangler Fig Pattern)

**What:** For later phases, migrate from template theme to custom theme incrementally by building custom templates/blocks one at a time while keeping the parent theme active. Gradually replace components until fully custom.

**When to use:** When transitioning from Phase 1 template-based to custom development. Reduces risk of breaking changes.

**Trade-offs:**
- **Pros:** No "big bang" migration, test components in production before full switch, business continuity during transition
- **Cons:** Temporary complexity of running two systems, requires careful planning of what to migrate first

**Example:**
```php
// Custom template that uses new architecture for specific content types
// themes/serenity-custom/singular.php (new)
// themes/serenity-child/single.php (old, fallback)

// Gradual migration controller
add_filter( 'template_include', 'serenity_gradual_migration' );
function serenity_gradual_migration( $template ) {
    if ( is_singular( 'product' ) ) {
        // Check if new custom template exists
        $custom_template = locate_template( 'serenity-custom/single-product.php' );
        if ( $custom_template ) {
            return $custom_template;
        }
    }
    return $template; // Fall back to child theme template
}
```

## Data Flow

### Quote Request Flow (Phase 1)

```
[Customer] → [Product Page] → [Request Quote Button]
    ↓
[Quote Form Modal/Page]
    - Customer name, email, phone
    - Product selection
    - Quantity
    - Pet photo uploads (1-3 images)
    - Additional notes
    ↓
[Form Submission] → [Quote Plugin Handler]
    ↓
[File Upload Processing]
    - Store in /uploads/quote-uploads/{year}/{month}/
    - Create attachment post in wp_posts
    - Associate with quote request
    ↓
[Create Quote Request]
    - Store as WooCommerce order with "quote-requested" status
    - OR store as custom post_type "quote_request"
    - Save customer data as order meta / post meta
    ↓
[Email Notifications]
    - Send to customer: "Quote request received"
    - Send to admin: "New quote request #{ID}"
    ↓
[Admin Reviews Quote]
    - View uploaded pet photos
    - Calculate pricing
    - Add quote amount to order
    ↓
[Admin Sends Quote]
    - Update order status to "quote-sent"
    - Email customer with pricing, payment instructions
    ↓
[Customer Accepts]
    - Customer replies via email/phone
    - Admin updates status to "quote-accepted"
    - Customer makes bank transfer/Revolut payment
    ↓
[Admin Confirms Payment]
    - Mark order as "processing"
    - Begin production
```

### Product Configurator Flow (Later Phase)

```
[Customer] → [Product Page] → [Configure Now Button]
    ↓
[Step 1: Product Type]
    - Statue size selection
    - Plaque shape selection
    - Lamp style selection
    ↓
[Step 2: Material/Finish]
    - PLA filament color options
    - Finish type (matte/glossy)
    ↓
[Step 3: Upload Photos]
    - Drag & drop pet photos
    - Photo preview/crop
    - Multiple angles if needed
    ↓
[Step 4: Customization]
    - Add text/engraving
    - Choose base style
    - Optional extras
    ↓
[Live Preview Rendering]
    - API call to backend: POST /serenity/v1/configurator/preview
    - Return layered image composition
    - Update preview in real-time
    ↓
[Step 5: Review & Quote]
    - Show final configuration
    - Calculate dynamic price
    - Display production timeline
    ↓
[Submit Configuration]
    - POST /serenity/v1/configurator/submit
    - Create quote request with configuration JSON
    - Store uploaded images
    - Return quote request ID
    ↓
[Quote Flow] (same as above from "Admin Reviews Quote")
```

### Chatbot Interaction Flow (Later Phase)

```
[Customer] → [Page Load]
    ↓
[Chatbot Widget Appears]
    - JavaScript loads chatbot UI
    - Initialize session
    ↓
[Customer Asks Question]
    - "How much for a 15cm statue?"
    - "How long does production take?"
    - "Can you make a Funko Pop of my cat?"
    ↓
[API Request]
    - POST /serenity/v1/chatbot/query
    - Payload: { "message": "...", "session_id": "...", "language": "hu" }
    ↓
[Backend Processing]
    - RAG retrieval from knowledge base (FAQs, pricing, product info)
    - OpenAI API call with context
    - Generate response in correct language
    ↓
[API Response]
    - Return: { "response": "...", "suggested_actions": [...] }
    ↓
[Display Response]
    - Show answer in chat widget
    - Offer action buttons: "View Products", "Request Quote", "See Examples"
    ↓
[Customer Clicks Action]
    - "Request Quote" → Open quote form pre-filled
    - "View Products" → Navigate to product page
```

### Translation Data Flow

```
[Admin Creates Product in Hungarian]
    - Product post created with pll_language = 'hu'
    - Taxonomies (categories, tags) in Hungarian
    ↓
[Admin Adds English Translation]
    - Duplicate product created with pll_language = 'en'
    - Relationship stored in wp_term_relationships (language taxonomy)
    - Meta field pll_translations stores linked post IDs
    ↓
[Customer Visits Site]
    - Language detection: browser language, cookie, URL structure
    - If /en/ in URL → show English content
    - If /hu/ in URL → show Hungarian content
    ↓
[Query Filtering]
    - All WooCommerce queries filtered by current language
    - pll_current_language() determines active language
    - Only products matching current language shown
    ↓
[Customer Switches Language]
    - Click language switcher
    - Polylang redirects to equivalent page in new language
    - Uses pll_get_post() to find translated version
```

## Scaling Considerations

| Scale | Architecture Adjustments |
|-------|--------------------------|
| **0-1k monthly visitors** | Phase 1 architecture sufficient: Shared hosting, template theme + plugins, standard WordPress caching (WP Super Cache), Polylang for bilingual, YITH Quote plugin |
| **1k-10k monthly visitors** | Optimize Phase 1: Managed WordPress hosting (SiteGround, Kinsta), Object caching (Redis/Memcached) especially for WPML/Polylang queries, Image optimization (Smush, ShortPixel), CDN for static assets (Cloudflare), Database query optimization |
| **10k-50k monthly visitors** | Transition to Phase 2+: Consider custom theme to reduce bloat, Move business logic to custom plugin with optimized queries, Implement lazy loading for product images, Database indexing on custom meta queries, Consider WooCommerce HPOS (High Performance Order Storage) |
| **50k+ monthly visitors** | Advanced optimization: Headless architecture consideration (WooCommerce backend, React/Next.js frontend), API-based product configurator, Dedicated image processing service for AI line art, Load balancing, Database read replicas, Full-page caching strategies |

### Scaling Priorities

1. **First bottleneck: Bilingual plugin database queries**
   - **What breaks:** WPML/Polylang adds 20+ database queries per page. With thousands of visitors, database CPU spikes.
   - **How to fix:** Implement object caching (Redis/Memcached). This reduces language-filtered queries from 20+ to 2-3 cached lookups. CRITICAL for bilingual performance.

2. **Second bottleneck: Uploaded image processing**
   - **What breaks:** As quote requests grow, /uploads/ directory size blooms. Media library becomes slow. Image processing on-server taxes CPU.
   - **How to fix:**
     - Offload media to S3/cloud storage (WP Offload Media plugin)
     - Implement image processing queue (WP Cron or external service)
     - Lazy-load images on frontend
     - Consider external image optimization API

3. **Third bottleneck: WooCommerce admin with many products**
   - **What breaks:** With 50+ products × 2 languages × variations, WooCommerce admin product list loads slowly.
   - **How to fix:**
     - Enable WooCommerce HPOS (moves orders out of wp_posts table)
     - Limit products loaded per page
     - Add database indexes on custom meta fields
     - Use admin-ajax caching

## Anti-Patterns

### Anti-Pattern 1: Theme-Dependent Business Logic

**What people do:** Put quote handling, custom post types, REST API endpoints, and other business logic directly in the theme's `functions.php`.

**Why it's wrong:** When you change themes (Phase 1 → custom theme), all functionality breaks. Data relationships may be lost. Testing becomes impossible without the theme active.

**Do this instead:** Create a site-specific plugin (`serenity-helpers` or `serenity-core`) and put ALL business logic there. Theme should only handle presentation (templates, styles, basic hooks for layout).

### Anti-Pattern 2: Ignoring Translation Architecture From Start

**What people do:** Build the site in Hungarian only, then try to retrofit English later. Or use auto-translation plugins that translate on-the-fly.

**Why it's wrong:** Retrofitting translation is painful—requires duplicating all products, reorganizing URLs, fixing hardcoded strings. Auto-translation quality is poor for product descriptions and technical terminology. Polylang/WPML must be installed BEFORE content is created for cleanest setup.

**Do this instead:** Install and configure Polylang/WPML in Phase 1 before creating any products. Set up URL structure (/en/, /hu/). Create products in both languages from the beginning. Use translation-ready strings with `__()` in code from day one.

### Anti-Pattern 3: Overusing Plugins Instead of Custom Code

**What people do:** Install 15+ plugins for every feature: slider plugin, testimonial plugin, contact form plugin, quote plugin, configurator plugin, chatbot plugin, etc.

**Why it's wrong:** Plugin conflicts, performance degradation (each plugin loads assets), update management nightmare, limited customization, vendor lock-in. Premium plugins may have licensing issues or discontinue support.

**Do this instead:** Phase 1 can use targeted plugins (WooCommerce, Polylang, one quote plugin). Later phases should consolidate into custom plugin with exactly what you need. Build custom blocks instead of installing block plugins. Use WordPress core features (custom post types, REST API) instead of plugin ecosystems.

### Anti-Pattern 4: Storing Configuration Data in Theme Options

**What people do:** Use theme customizer or theme-specific settings panels to store product availability toggles, chatbot API keys, configurator settings, business logic configuration.

**Why it's wrong:** Data is tied to the theme. Switching themes loses all settings. Can't test settings in development without importing theme_mods. Security risk if API keys stored in theme database options.

**Do this instead:** Store configuration in the site-specific plugin's options. Use WordPress Settings API or custom admin pages. For sensitive data (API keys), use wp-config.php constants or environment variables. Settings should be independent of theme.

### Anti-Pattern 5: Frontend-Only File Upload Validation

**What people do:** Validate file uploads (size, type, dimensions) only in JavaScript on the quote form. Trust the upload without server-side verification.

**Why it's wrong:** Security vulnerability. Malicious users can bypass JavaScript validation and upload anything. Could result in storage abuse, malware uploads, or site compromise.

**Do this instead:** Always validate server-side. Check MIME type, file size, file extension. Use WordPress's `wp_check_filetype()` and `wp_handle_upload()`. Sanitize filenames. Store uploads outside web root if possible, or use .htaccess restrictions. Never trust client-side validation alone.

### Anti-Pattern 6: Building Custom Configurator Without WooCommerce Integration

**What people do:** Build a standalone product configurator that doesn't integrate with WooCommerce's product system. Store configuration data in separate tables or posts.

**Why it's wrong:** Breaks WooCommerce order flow, inventory management, reporting. Creates data silos. Hard to maintain consistency between configurator products and regular products.

**Do this instead:** Extend WooCommerce's product system. Use product variations or product meta for configuration options. Store configuration JSON as order item meta when quote is created. Let WooCommerce manage the product/order lifecycle. Build configurator UI on top of WooCommerce, not alongside it.

## Integration Points

### External Services

| Service | Integration Pattern | Notes |
|---------|---------------------|-------|
| **OpenAI API (Chatbot)** | REST API from PHP backend. Store API key in wp-config.php constant. Proxy requests through WordPress REST endpoint `/serenity/v1/chatbot/query` to avoid exposing key to frontend. | Rate limit API calls. Cache common responses. Implement fallback if API is down. CONFIDENCE: MEDIUM (based on WebSearch) |
| **Image Processing (AI Line Art)** | External API or Python service. WordPress admin tool sends uploaded pet photo to service via HTTP. Receives processed line art back. Stores in Media Library. | Internal tool only, not customer-facing. Could use OpenAI DALL-E API, Replicate API, or custom ML model. CONFIDENCE: LOW (needs phase-specific research) |
| **Revolut Payment** | Manual process in Phase 1 (customer pays via Revolut app, admin confirms). Later: Revolut Business API for payment links/invoices. Generate payment link when quote is sent, embed in email. | Revolut Business API requires verification. Alternative: keep manual process. CONFIDENCE: MEDIUM |
| **CDN (Cloudflare/other)** | DNS-level integration. Point domain to CDN, configure caching rules for static assets (images, CSS, JS). WordPress plugin (Cloudflare official plugin) for cache purging. | Critical for mobile performance (Instagram audience). Enable image optimization in CDN. CONFIDENCE: HIGH |
| **Email (SMTP)** | Replace wp_mail() with SMTP plugin (WP Mail SMTP, Postmark, SendGrid). Configure transactional emails for quote notifications. | Default WordPress mail often ends up in spam. Use dedicated SMTP service. CONFIDENCE: HIGH |

### Internal Boundaries

| Boundary | Communication | Notes |
|----------|---------------|-------|
| **Theme ↔ WooCommerce** | WordPress hooks/filters (`woocommerce_*` actions). Template overrides in `theme/woocommerce/` directory. Uses WooCommerce template hierarchy. | Theme should never directly modify WooCommerce plugin files. Always use hooks or template overrides. CONFIDENCE: HIGH |
| **Theme ↔ Site Plugin** | WordPress hooks/filters registered by plugin, called by theme. Plugin provides template tags/functions for theme to use (e.g., `serenity_get_quote_button()`). | Keeps clear separation. Plugin handles logic, theme handles display. CONFIDENCE: HIGH |
| **WooCommerce ↔ Quote System** | Quote plugin/custom code hooks into `woocommerce_add_to_cart` to replace with "Request Quote". Stores quotes as WooCommerce orders with custom status, OR as custom post type with relationship to products. | Using WooCommerce order system is simpler. Custom post type gives more control but requires more integration code. CONFIDENCE: MEDIUM |
| **Translation Plugin ↔ All Content** | Polylang/WPML filters all WordPress queries (`pre_get_posts`, `get_terms`) to return only current language. Adds `pll_language` taxonomy to posts/products. | Plugin operates at query level, transparent to most code. Custom queries must respect language filtering. CONFIDENCE: HIGH (Polylang docs verified) |
| **Configurator ↔ WooCommerce** | Configurator uses WooCommerce product variations OR stores configuration as product meta. On quote submission, configuration JSON saved as order item meta (`woocommerce_add_order_item_meta`). | Leverage WooCommerce's existing order/product infrastructure. Don't reinvent. CONFIDENCE: MEDIUM |
| **Chatbot Widget ↔ REST API** | Frontend JavaScript (chatbot UI) communicates with backend via REST API (`/wp-json/serenity/v1/chatbot/*`). Stateless requests with session ID. Backend handles AI processing, knowledge retrieval. | Standard API integration pattern. Use nonces for security if required. CONFIDENCE: HIGH |

## Build Order Implications

### Phase 1 (Template-Based Foundation)

**Build order:**
1. **WordPress + WooCommerce + Polylang installation** — Foundation must support bilingual from day one
2. **Parent theme selection & child theme setup** — Choose Genesis/Astra/GeneratePress, create child theme
3. **Bilingual product catalog creation** — Create all products in HU + EN simultaneously using Polylang
4. **Quote request plugin integration** — YITH Request a Quote or similar, configure file upload limits
5. **Payment instructions setup** — Custom WooCommerce checkout message with bank transfer + Revolut details
6. **Mobile optimization** — Test on actual mobile devices (Instagram audience priority)
7. **Email notification configuration** — SMTP setup, customize quote notification templates

**Dependencies:** Polylang MUST be installed before creating any content. Quote plugin configuration depends on products existing.

### Later Phases (Custom Development)

**Suggested build order for Phase 2+ features:**

1. **Admin product availability toggle** — Low complexity, high business value, no frontend dependencies
2. **Site-specific plugin creation** — Consolidate business logic, prepare for custom features
3. **Custom child theme enhancements** — Better mobile experience, Instagram-optimized imagery
4. **Chatbot integration (FAQ/pricing)** — Independent feature, can be built in isolation, high customer value
5. **Step-by-step configurator** — Complex, requires custom REST API, builds on existing quote flow
6. **AI line art generation tool** — Internal admin tool, no customer-facing dependencies, can be built anytime
7. **Custom theme migration** — Only if needed, can incrementally replace child theme templates

**Critical path:** Availability toggle → Chatbot (independent) → Configurator (depends on quote flow being solid)

**Parallelizable work:** Chatbot and availability toggle can be developed simultaneously. AI line art tool is completely independent.

## Sources

**Quote-based webshop architecture:**
- [NP Quote Request for WooCommerce](https://wordpress.org/plugins/woo-rfq-for-woocommerce/)
- [YITH Request a Quote for WooCommerce](https://wordpress.org/plugins/yith-woocommerce-request-a-quote/)
- [Quotes for WooCommerce](https://wordpress.org/plugins/quotes-for-woocommerce/)
- [WooCommerce Trends of 2026](https://zetamatic.com/blog/2025/12/woocommerce-trends-of-2026/)

**Product configurator patterns:**
- [Top 9 WooCommerce Product Configurator Plugins for 2026](https://wpconfigurator.com/blog/best-woocommerce-product-configurator/)
- [Product Configurator for WooCommerce](https://wordpress.org/plugins/product-configurator-for-woocommerce/)
- [WP Configurator](https://wpconfigurator.com/)

**Bilingual architecture:**
- [PolyLang Vs WPML Comparison](https://webnus.net/polylang-vs-wpml-multilingual-wordpress-comparison/)
- [Best Practices for Building Multilingual WordPress Sites](https://quicksilvertranslate.com/28369/best-practices-for-building-multilingual-wordpress-sites/)
- [Polylang vs WPML: Final Showdown](https://centus.com/blog/polylang-vs-wpml)

**File upload architecture:**
- [Best Instant Quote WordPress Plugin in 2026](https://formidableforms.com/instant-quote-wordpress-plugin/)
- [5 Best WordPress Request a Quote Plugins](https://www.wpbeginner.com/showcase/best-wordpress-request-a-quote-plugins-instant-quotes/)

**Migration strategies:**
- [WordPress Theme Migrator](https://github.com/alleyinteractive/wp-theme-migrator)
- [Can You Migrate to Custom WordPress Development?](https://whitelabelcoders.com/blog/can-you-migrate-to-custom-wordpress-development/)
- [Custom WordPress Development in 2026](https://hyfuntech.com/custom-wordpress-development-guide-in-2026)

**Chatbot integration:**
- [Best 6 WooCommerce AI Chatbots in 2026](https://www.jotform.com/ai/agents/best-chatbot-for-woocommerce/)
- [Best AI Chatbot for WooCommerce in 2026](https://purethemes.net/best-ai-chatbot-for-woocommerce-in-2025-real-comparison-not-another-fluff-piece/)
- [WooCommerce Chatbot: How to Add an AI Chat Agent](https://stepsai.co/blog/woocommerce-chatbot)

**Theme architecture:**
- [WordPress Child Themes – Theme Handbook](https://developer.wordpress.org/themes/advanced-topics/child-themes/)
- [WordPress Child Theme Pros and Cons](https://www.wpbeginner.com/beginners-guide/wordpress-child-theme-pros-cons/)
- [WordPress Child Theme: Everything You Need to Know](https://oceanwp.org/blog/wordpress-child-theme/)

**WooCommerce data structure:**
- [WooCommerce Database: Schema, Structure, & How it Works](https://webappick.com/woocommerce-database-schema-explained/)
- [How to Add WooCommerce Product Custom Fields](https://developer.woocommerce.com/docs/best-practices/data-management/adding-a-custom-field-to-variable-products/)
- [WooCommerce Data Architecture](https://watermelonwebworks.com/woocommerce-data-architecture/)

**REST API patterns:**
- [Adding Custom Endpoints – REST API Handbook](https://developer.wordpress.org/rest-api/extending-the-rest-api/adding-custom-endpoints/)
- [Creating Custom Endpoints for the WordPress REST API](https://www.sitepoint.com/creating-custom-endpoints-for-the-wordpress-rest-api/)
- [WordPress REST API Custom Routes & Endpoints](https://learn.wordpress.org/tutorial/wordpress-rest-api-custom-routes-endpoints/)

---
*Architecture research for: Serenity 3D Printed Pet Memorial Webshop*
*Researched: 2026-02-09*
*Confidence: MEDIUM — based on official WordPress/WooCommerce documentation, plugin documentation, and current 2026 ecosystem patterns from WebSearch. Specific integration details (Revolut API, AI line art) flagged as LOW confidence pending phase-specific research.*
