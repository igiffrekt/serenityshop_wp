<?php
/**
 * Serenity Child Theme Functions
 *
 * Child theme for Hello Elementor — Serenity pet memorial webshop.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SERENITY_CHILD_VERSION', '1.1.0' );
define( 'SERENITY_CHILD_DIR', get_stylesheet_directory() );
define( 'SERENITY_CHILD_URI', get_stylesheet_directory_uri() );

// Load component shortcodes
require_once SERENITY_CHILD_DIR . '/includes/shortcodes.php';

/**
 * Enqueue parent and child theme styles
 */
function serenity_enqueue_styles() {
    // Parent theme stylesheet
    wp_enqueue_style(
        'hello-elementor',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme( 'hello-elementor' )->get( 'Version' )
    );

    // Child theme stylesheet (declaration only)
    wp_enqueue_style(
        'serenity-child',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'hello-elementor' ),
        SERENITY_CHILD_VERSION
    );

    // Base design system (colors, typography, spacing)
    wp_enqueue_style(
        'serenity-base',
        SERENITY_CHILD_URI . '/assets/css/serenity-base.css',
        array( 'serenity-child' ),
        SERENITY_CHILD_VERSION
    );

    // Elementor-specific overrides
    wp_enqueue_style(
        'serenity-elementor',
        SERENITY_CHILD_URI . '/assets/css/serenity-elementor.css',
        array( 'serenity-base' ),
        SERENITY_CHILD_VERSION
    );

    // Component styles (hero, product cards, testimonials, etc.)
    wp_enqueue_style(
        'serenity-components',
        SERENITY_CHILD_URI . '/assets/css/serenity-components.css',
        array( 'serenity-base' ),
        SERENITY_CHILD_VERSION
    );

    // Animations & transitions
    wp_enqueue_style(
        'serenity-animations',
        SERENITY_CHILD_URI . '/assets/css/serenity-animations.css',
        array( 'serenity-base' ),
        SERENITY_CHILD_VERSION
    );

    // Animation JS (scroll observer, sticky header, marquee, mobile menu)
    wp_enqueue_script(
        'serenity-animations',
        SERENITY_CHILD_URI . '/assets/js/serenity-animations.js',
        array(),
        SERENITY_CHILD_VERSION,
        true
    );

    // Header & footer styles
    wp_enqueue_style(
        'serenity-header-footer',
        SERENITY_CHILD_URI . '/assets/css/serenity-header-footer.css',
        array( 'serenity-base' ),
        SERENITY_CHILD_VERSION
    );

    // Header JavaScript (sticky + mobile menu)
    wp_enqueue_script(
        'serenity-header',
        SERENITY_CHILD_URI . '/assets/js/serenity-header.js',
        array(),
        SERENITY_CHILD_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'serenity_enqueue_styles' );

/**
 * Load child theme text domain for translations
 */
function serenity_load_textdomain() {
    load_child_theme_textdomain(
        'serenity-child',
        SERENITY_CHILD_DIR . '/languages'
    );
}
add_action( 'after_setup_theme', 'serenity_load_textdomain' );

/**
 * Register Elementor global colors and fonts via Elementor kit
 * This sets the default Design System in Elementor editor
 */
function serenity_register_elementor_defaults( $kit ) {
    // Global colors will be set via Elementor UI > Site Settings > Global Colors
    // This function registers theme support for Elementor features
}

/**
 * Enable Elementor Container experiment (modern layout, no legacy Section/Column)
 * Note: Container is stable and active by default in Elementor 3.35.x+
 * Experiments are configured via options, not this hook
 */

/**
 * Disable unused Elementor widgets for better performance
 */
function serenity_disable_unused_elementor_widgets( $widgets_manager ) {
    // Unregister widgets not needed for pet memorial shop
    $unused_widgets = array(
        'google-maps',      // Not needed
        'soundcloud',       // Not needed
        'toggle',           // Rarely used
        'tabs',             // Rarely used
        'progress',         // Not needed
        'counter',          // Not needed
        'alert',            // Not needed
        'audio',            // Not needed
    );

    foreach ( $unused_widgets as $widget_name ) {
        $widgets_manager->unregister( $widget_name );
    }
}
add_action( 'elementor/widgets/register', 'serenity_disable_unused_elementor_widgets', 15 );

/**
 * Theme setup — add support for common WordPress features
 */
function serenity_theme_setup() {
    // Featured images
    add_theme_support( 'post-thumbnails' );

    // WooCommerce support
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Title tag managed by WordPress
    add_theme_support( 'title-tag' );

    // HTML5 markup
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 350,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Navigation menus
    register_nav_menus( array(
        'primary' => __( 'Primary Navigation', 'serenity-child' ),
        'footer'  => __( 'Footer Navigation', 'serenity-child' ),
    ) );
}
add_action( 'after_setup_theme', 'serenity_theme_setup' );

/**
 * Custom Polylang language switcher shortcode for Elementor
 * Renders "HU / EN" text labels (not flags) per user decision
 */
function serenity_language_switcher_shortcode( $atts ) {
    if ( ! function_exists( 'pll_the_languages' ) ) {
        return '';
    }

    $languages = pll_the_languages( array(
        'show_flags'       => 0,
        'show_names'       => 1,
        'display_names_as' => 'slug',
        'hide_if_empty'    => 0,
        'echo'             => 0,
        'raw'              => 1,
    ) );

    if ( empty( $languages ) ) {
        return '';
    }

    $output = '<div class="serenity-lang-switcher">';
    $items = array();

    foreach ( $languages as $lang ) {
        $class = $lang['current_lang'] ? 'lang-active' : '';
        $slug  = strtoupper( $lang['slug'] );
        $url   = esc_url( $lang['url'] );
        $items[] = sprintf(
            '<a href="%s" class="lang-item %s" hreflang="%s" lang="%s">%s</a>',
            $url,
            $class,
            esc_attr( $lang['slug'] ),
            esc_attr( $lang['slug'] ),
            esc_html( $slug )
        );
    }

    $output .= implode( ' <span class="lang-sep">/</span> ', $items );
    $output .= '</div>';

    return $output;
}
add_shortcode( 'serenity_lang_switcher', 'serenity_language_switcher_shortcode' );

/**
 * Polylang + WooCommerce page integration
 * Translates WooCommerce page IDs (shop, cart, checkout) based on current language.
 * This replaces the "Polylang for WooCommerce" addon for basic page translation.
 */
add_filter( 'option_woocommerce_shop_page_id', 'serenity_pll_wc_page_id' );
add_filter( 'option_woocommerce_cart_page_id', 'serenity_pll_wc_page_id' );
add_filter( 'option_woocommerce_checkout_page_id', 'serenity_pll_wc_page_id' );
add_filter( 'option_woocommerce_myaccount_page_id', 'serenity_pll_wc_page_id' );
function serenity_pll_wc_page_id( $page_id ) {
    if ( function_exists( 'pll_get_post' ) && $page_id ) {
        $translated = pll_get_post( $page_id );
        if ( $translated ) {
            return $translated;
        }
    }
    return $page_id;
}

/**
 * Fix Polylang + WooCommerce shop page query conflict.
 *
 * Polylang re-injects page_id after WooCommerce clears it during pre_get_posts,
 * causing the product archive query to include "wp_posts.ID = <shop_page_id>"
 * which returns 0 products. This hook runs late (priority 99) to ensure the
 * page_id constraint is removed for translated shop pages.
 */
add_action( 'pre_get_posts', 'serenity_fix_pll_wc_shop_query', 99 );
function serenity_fix_pll_wc_shop_query( $q ) {
    if ( is_admin() || ! $q->is_main_query() ) {
        return;
    }

    if ( ! function_exists( 'pll_current_language' ) || ! function_exists( 'wc_get_page_id' ) ) {
        return;
    }

    // WooCommerce converts the shop page query to post_type=product but
    // Polylang leaves 'pagename' set. WordPress resolves pagename to a page ID
    // inside get_posts() (AFTER pre_get_posts) which adds "ID = <page>"
    // to the SQL — returning 0 products. When WooCommerce has already set
    // post_type to 'product' and pagename is still present, clear it.
    if ( 'product' === $q->get( 'post_type' ) && $q->get( 'pagename' ) ) {
        $q->set( 'pagename', '' );
        $q->set( 'name', '' );
        $q->set( 'page_id', 0 );
        $q->set( 'p', 0 );
        $q->is_page              = false;
        $q->is_singular          = false;
        $q->is_post_type_archive = true;
        $q->is_archive           = true;
    }
}

/**
 * WooCommerce Quote-Based Model Configuration
 * Hide Add to Cart buttons and customize availability messaging
 */

// Hide Add to Cart button via CSS (keeps the form so Product Add-Ons fields render)
add_action('wp_head', 'serenity_hide_add_to_cart_css');
function serenity_hide_add_to_cart_css() {
    if (is_product()) {
        echo '<style>
            .single_add_to_cart_button,
            .woocommerce-variation-add-to-cart .button,
            .quantity { display: none !important; }
        </style>';
    }
}

// Hide Add to Cart on shop/archive pages
add_filter('woocommerce_loop_add_to_cart_link', '__return_empty_string');

// Custom "Currently unavailable" message for out-of-stock products
add_filter('woocommerce_get_availability_text', 'serenity_custom_out_of_stock_message', 10, 2);
function serenity_custom_out_of_stock_message($availability, $product) {
    if (!$product->is_in_stock()) {
        return __('Currently unavailable', 'serenity-child');
    }
    return $availability;
}

// Register strings for Polylang translation
add_action('init', 'serenity_register_polylang_strings');
function serenity_register_polylang_strings() {
    if (function_exists('pll_register_string')) {
        pll_register_string('out-of-stock-message', 'Currently unavailable', 'Serenity Theme');
        pll_register_string('quote-cta-text', 'Request a Quote', 'Serenity Theme');
        pll_register_string('quote-cta-text-hu', 'Ajanlatkeres', 'Serenity Theme');
    }
}

/**
 * Quote Request System — Phase 3
 * CF7 special mail tags for quote emails
 */
add_filter('wpcf7_special_mail_tags', 'serenity_add_quote_id_mail_tag', 10, 4);
function serenity_add_quote_id_mail_tag($output, $name, $html, $mail_tag) {
    if ($name === '_quote_id') {
        $output = 'QUOTE-' . date('YmdHis');
    }
    if ($name === '_production_timeline') {
        // Check current Polylang language for bilingual output
        $lang = function_exists('pll_current_language') ? pll_current_language() : 'hu';
        if ($lang === 'en') {
            $output = 'Standard: 2-10 weeks | Rush (+20%): 1-2 weeks | Express (+50%): 3-7 days';
        } else {
            $output = 'Standard: 2-10 het | Surgos (+20%): 1-2 het | Expressz (+50%): 3-7 nap';
        }
    }
    if ($name === '_admin_url') {
        $output = admin_url('admin.php?page=flamingo_inbound');
    }
    return $output;
}

/**
 * Save quote ID to Flamingo post meta
 */
add_action('flamingo_add_inbound', 'serenity_save_quote_meta', 10, 1);
function serenity_save_quote_meta($args) {
    // Get the most recent flamingo_inbound post
    $posts = get_posts(array(
        'post_type' => 'flamingo_inbound',
        'posts_per_page' => 1,
        'orderby' => 'date',
        'order' => 'DESC',
    ));
    if (!empty($posts)) {
        $post_id = $posts[0]->ID;
        $quote_id = sprintf('QUOTE-%s-%04d', date('Ymd'), $post_id);
        update_post_meta($post_id, '_quote_id', $quote_id);

        // Save product field if present in submission
        $submission = get_post_meta($post_id, '_field_product', true);
        if ($submission) {
            update_post_meta($post_id, '_product_type', $submission);
        }
    }
}

/**
 * CF7 shortcode attribute filter for product context
 */
add_filter('shortcode_atts_wpcf7', 'serenity_cf7_product_context', 10, 3);
function serenity_cf7_product_context($out, $pairs, $atts) {
    if (isset($atts['product_id'])) {
        $out['product_id'] = intval($atts['product_id']);
    }
    return $out;
}

/**
 * File upload validation for pet photos
 */
add_filter('wpcf7_validate_file*', 'serenity_validate_pet_photos', 10, 2);
add_filter('wpcf7_validate_file', 'serenity_validate_pet_photos', 10, 2);
function serenity_validate_pet_photos($result, $tag) {
    $name = $tag->name;
    if ($name !== 'pet-photos') {
        return $result;
    }

    if (!isset($_FILES[$name]) || empty($_FILES[$name]['name'][0])) {
        return $result;
    }

    $files = $_FILES[$name];
    $names = is_array($files['name']) ? $files['name'] : array($files['name']);
    $sizes = is_array($files['size']) ? $files['size'] : array($files['size']);
    $tmp_names = is_array($files['tmp_name']) ? $files['tmp_name'] : array($files['tmp_name']);

    // Max 5 files
    if (count($names) > 5) {
        $result->invalidate($tag, 'Maximum 5 images allowed.');
        return $result;
    }

    // Max 25MB total
    $total_size = array_sum($sizes);
    if ($total_size > 25 * 1024 * 1024) {
        $result->invalidate($tag, 'Total file size exceeds 25MB.');
        return $result;
    }

    // Check minimum dimensions (500px)
    foreach ($tmp_names as $i => $tmp) {
        if (empty($tmp)) continue;
        $info = @getimagesize($tmp);
        if ($info && ($info[0] < 500 || $info[1] < 500)) {
            $result->invalidate($tag, sprintf(
                'Image "%s" is too small (%dx%d). Minimum 500x500 pixels.',
                $names[$i], $info[0], $info[1]
            ));
            return $result;
        }
    }

    return $result;
}

/**
 * Register quote form strings for Polylang translation
 */
add_action('init', 'serenity_register_quote_form_strings');
function serenity_register_quote_form_strings() {
    if (!function_exists('pll_register_string')) return;

    // Form section headers
    pll_register_string('quote-form-info', 'Your Information', 'Serenity Quote Form');
    pll_register_string('quote-form-product', 'Product Details', 'Serenity Quote Form');
    pll_register_string('quote-form-photos', 'Pet Photos', 'Serenity Quote Form');
    pll_register_string('quote-form-additional', 'Additional Information', 'Serenity Quote Form');

    // Form labels
    pll_register_string('quote-your-name', 'Your name', 'Serenity Quote Form');
    pll_register_string('quote-email', 'Email address', 'Serenity Quote Form');
    pll_register_string('quote-phone', 'Phone number', 'Serenity Quote Form');
    pll_register_string('quote-choose-product', 'Choose product', 'Serenity Quote Form');
    pll_register_string('quote-options', 'Product options', 'Serenity Quote Form');
    pll_register_string('quote-urgency', 'Production urgency', 'Serenity Quote Form');
    pll_register_string('quote-upload', 'Upload pet photos (max 5 images, 5MB each, JPG/PNG/WebP)', 'Serenity Quote Form');
    pll_register_string('quote-notes', 'Tell us about your pet and any special requests', 'Serenity Quote Form');
    pll_register_string('quote-referral', 'How did you find us?', 'Serenity Quote Form');
    pll_register_string('quote-submit', 'Send Quote Request', 'Serenity Quote Form');

    // Email template strings
    pll_register_string('quote-email-subject', 'Quote Request Received', 'Serenity Quote Form');
    pll_register_string('quote-email-dear', 'Dear', 'Serenity Quote Form');
    pll_register_string('quote-email-thanks', 'Thank you for your quote request! We have received your inquiry for a custom', 'Serenity Quote Form');
    pll_register_string('quote-email-next', 'We will review your pet photos and product requirements within 1-2 business days and send you a personalized quote via email.', 'Serenity Quote Form');

    // Production timeline
    pll_register_string('production-timeline-label', 'Production timeline', 'Serenity Quote Form');
    pll_register_string('production-timeline-standard', 'Standard: 2-10 weeks', 'Serenity Quote Form');
    pll_register_string('production-timeline-rush', 'Rush (+20%): 1-2 weeks', 'Serenity Quote Form');
    pll_register_string('production-timeline-express', 'Express (+50%): 3-7 days', 'Serenity Quote Form');
}

/**
 * Display production timeline on single product pages
 */
add_action('woocommerce_single_product_summary', 'serenity_production_timeline_display', 35);
function serenity_production_timeline_display() {
    $lang = function_exists('pll_current_language') ? pll_current_language() : 'hu';

    if ($lang === 'en') {
        $title = 'Production Timeline';
        $items = array(
            array('label' => 'Standard', 'time' => '2-10 weeks', 'note' => ''),
            array('label' => 'Rush', 'time' => '1-2 weeks', 'note' => '+20% surcharge'),
            array('label' => 'Express', 'time' => '3-7 days', 'note' => '+50% surcharge'),
        );
    } else {
        $title = 'Gyartasi idovonal';
        $items = array(
            array('label' => 'Standard', 'time' => '2-10 het', 'note' => ''),
            array('label' => 'Surgos', 'time' => '1-2 het', 'note' => '+20% felar'),
            array('label' => 'Expressz', 'time' => '3-7 nap', 'note' => '+50% felar'),
        );
    }

    echo '<div class="serenity-production-timeline">';
    echo '<h4>' . esc_html($title) . '</h4>';
    echo '<ul>';
    foreach ($items as $item) {
        echo '<li>';
        echo '<strong>' . esc_html($item['label']) . '</strong>: ' . esc_html($item['time']);
        if ($item['note']) {
            echo ' <span class="timeline-note">(' . esc_html($item['note']) . ')</span>';
        }
        echo '</li>';
    }
    echo '</ul>';
    echo '</div>';
}

/**
 * Register trust content strings for Polylang translation
 * Phase 4: Privacy policy, contact info, trust pages
 */
add_action('init', 'serenity_register_trust_content_strings');
function serenity_register_trust_content_strings() {
    if (!function_exists('pll_register_string')) return;

    // Footer/nav labels
    pll_register_string('privacy-policy-label', 'Privacy Policy', 'Serenity Trust Content');
    pll_register_string('payment-info-label', 'Payment Information', 'Serenity Trust Content');
    pll_register_string('faq-label', 'FAQ', 'Serenity Trust Content');
    pll_register_string('contact-email-label', 'Email', 'Serenity Trust Content');
    pll_register_string('contact-instagram-label', 'Instagram', 'Serenity Trust Content');
    pll_register_string('follow-instagram', 'Follow us on Instagram', 'Serenity Trust Content');
    pll_register_string('contact-us', 'Contact us', 'Serenity Trust Content');
}

/**
 * Custom Flamingo admin columns for quote overview
 */
add_filter('manage_flamingo_inbound_posts_columns', 'serenity_flamingo_columns');
function serenity_flamingo_columns($columns) {
    // Preserve all existing columns and insert custom columns before 'date'
    // This ensures Flamingo's internal columns remain intact
    $new_columns = array();

    foreach ($columns as $key => $label) {
        if ($key === 'date') {
            // Insert custom columns before date
            $new_columns['quote_id'] = __('Quote ID', 'serenity-child');
            $new_columns['product'] = __('Product', 'serenity-child');
            $new_columns['urgency'] = __('Urgency', 'serenity-child');
        }
        $new_columns[$key] = $label;
    }

    // If no date column exists, append custom columns at the end
    if (!isset($columns['date'])) {
        $new_columns['quote_id'] = __('Quote ID', 'serenity-child');
        $new_columns['product'] = __('Product', 'serenity-child');
        $new_columns['urgency'] = __('Urgency', 'serenity-child');
    }

    return $new_columns;
}

add_action('manage_flamingo_inbound_posts_custom_column', 'serenity_flamingo_column_content', 10, 2);
function serenity_flamingo_column_content($column, $post_id) {
    switch ($column) {
        case 'quote_id':
            $quote_id = get_post_meta($post_id, '_quote_id', true);
            echo $quote_id ? esc_html($quote_id) : '&mdash;';
            break;

        case 'product':
            // Flamingo stores fields in post meta under _field_{name}
            // Try post meta first, then Flamingo's internal storage
            $product = get_post_meta($post_id, '_field_product', true);
            if (!$product) {
                // Try Flamingo's serialized meta
                $meta = get_post_meta($post_id, '_meta', true);
                if (is_array($meta) && isset($meta['product'])) {
                    $product = $meta['product'];
                }
            }
            echo $product ? esc_html($product) : '&mdash;';
            break;

        case 'urgency':
            $urgency = get_post_meta($post_id, '_field_urgency', true);
            if (!$urgency) {
                $meta = get_post_meta($post_id, '_meta', true);
                if (is_array($meta) && isset($meta['urgency'])) {
                    $urgency = $meta['urgency'];
                }
            }
            if ($urgency) {
                // Color code urgency for quick visual
                if (stripos($urgency, 'express') !== false || stripos($urgency, 'expressz') !== false) {
                    echo '<span style="color:#d32f2f;font-weight:600;">' . esc_html($urgency) . '</span>';
                } elseif (stripos($urgency, 'rush') !== false || stripos($urgency, 'surgos') !== false) {
                    echo '<span style="color:#f57c00;font-weight:600;">' . esc_html($urgency) . '</span>';
                } else {
                    echo esc_html($urgency);
                }
            } else {
                echo '&mdash;';
            }
            break;
    }
}

/**
 * Rank Math SEO — Set product brand for structured data
 * All products are from the Serenity Memorials brand
 */
add_filter( 'rank_math/snippet/rich_snippet_product_entity', 'serenity_set_product_brand' );
function serenity_set_product_brand( $entity ) {
    $entity['brand'] = array(
        '@type' => 'Brand',
        'name'  => 'Serenity Memorials',
    );
    return $entity;
}

/**
 * Add x-default hreflang tag pointing to Hungarian (default language)
 * Polylang Pro generates hu/en hreflang tags but not x-default by default
 */
add_filter( 'pll_rel_hreflang_attributes', 'serenity_add_xdefault_hreflang' );
function serenity_add_xdefault_hreflang( $hreflangs ) {
    // x-default should point to the default language (Hungarian)
    if ( isset( $hreflangs['hu'] ) ) {
        $hreflangs['x-default'] = $hreflangs['hu'];
    }
    return $hreflangs;
}

/**
 * Add hreflang annotations to Rank Math XML sitemap
 * Polylang Pro + Rank Math require explicit sitemap URL filtering
 */
add_filter( 'rank_math/sitemap/entry', 'serenity_add_sitemap_hreflang', 10, 3 );
function serenity_add_sitemap_hreflang( $url, $type, $object ) {
    // Only process if Polylang is active
    if ( ! function_exists( 'pll_get_post_translations' ) && ! function_exists( 'pll_get_term_translations' ) ) {
        return $url;
    }

    $translations = array();
    $post_id = null;

    // Get translations based on object type
    if ( $type === 'post' && isset( $object->ID ) ) {
        $post_id = $object->ID;
        $translations = function_exists( 'pll_get_post_translations' ) ? pll_get_post_translations( $post_id ) : array();
    } elseif ( $type === 'term' && isset( $object->term_id ) ) {
        $translations = function_exists( 'pll_get_term_translations' ) ? pll_get_term_translations( $object->term_id ) : array();
    }

    if ( empty( $translations ) ) {
        return $url;
    }

    // Build hreflang alternates array
    $hreflang_alternates = array();
    foreach ( $translations as $lang => $translation_id ) {
        if ( $type === 'post' ) {
            $translation_url = get_permalink( $translation_id );
        } elseif ( $type === 'term' ) {
            $translation_url = get_term_link( $translation_id );
        }

        if ( $translation_url && ! is_wp_error( $translation_url ) ) {
            $hreflang_alternates[] = array(
                'hreflang' => $lang,
                'href'     => $translation_url,
            );
        }
    }

    // Add x-default pointing to Hungarian (default language)
    if ( isset( $translations['hu'] ) ) {
        if ( $type === 'post' ) {
            $default_url = get_permalink( $translations['hu'] );
        } elseif ( $type === 'term' ) {
            $default_url = get_term_link( $translations['hu'] );
        }

        if ( $default_url && ! is_wp_error( $default_url ) ) {
            $hreflang_alternates[] = array(
                'hreflang' => 'x-default',
                'href'     => $default_url,
            );
        }
    }

    // Add alternates to URL entry if any exist
    if ( ! empty( $hreflang_alternates ) ) {
        $url['alternates'] = $hreflang_alternates;
    }

    return $url;
}

/**
 * =========================================================================
 * Custom Header & Footer — Override Hello Elementor
 * =========================================================================
 *
 * Hello Elementor renders header/footer via action hooks:
 * - 'hello_elementor_header' for the header
 * - 'hello_elementor_footer' for the footer
 *
 * We remove the default callbacks and attach our own templates.
 * This avoids duplicate rendering that occurs with get_header/get_footer hooks.
 */

/**
 * Disable Hello Elementor's built-in header/footer experiment
 * so Elementor Pro theme builder locations don't conflict.
 */
add_filter( 'hello_elementor_header_footer_experiment', '__return_false' );

/**
 * Replace Hello Elementor's header/footer output with custom templates.
 *
 * Hello Elementor hooks its default header at 'hello_elementor_header' priority 30
 * and footer at 'hello_elementor_footer' priority 30. We remove those and add ours.
 */
add_action( 'after_setup_theme', 'serenity_override_header_footer', 20 );
function serenity_override_header_footer() {
    // Remove Hello Elementor defaults (hooked at priority 30)
    remove_action( 'hello_elementor_header', 'hello_elementor_header_markup' );
    remove_action( 'hello_elementor_footer', 'hello_elementor_footer_markup' );

    // Add our custom templates
    add_action( 'hello_elementor_header', 'serenity_custom_header_markup' );
    add_action( 'hello_elementor_footer', 'serenity_custom_footer_markup' );
}

function serenity_custom_header_markup() {
    $template = SERENITY_CHILD_DIR . '/templates/header.php';
    if ( file_exists( $template ) ) {
        require $template;
    }
}

function serenity_custom_footer_markup() {
    $template = SERENITY_CHILD_DIR . '/templates/footer.php';
    if ( file_exists( $template ) ) {
        require $template;
    }
}

/**
 * Register footer Polylang strings for bilingual support.
 */
add_action( 'init', 'serenity_register_header_footer_strings' );
function serenity_register_header_footer_strings() {
    if ( ! function_exists( 'pll_register_string' ) ) {
        return;
    }

    // Header
    pll_register_string( 'skip-to-content', 'Skip to content', 'Serenity Header/Footer' );
    pll_register_string( 'primary-navigation', 'Primary navigation', 'Serenity Header/Footer' );
    pll_register_string( 'open-menu', 'Open menu', 'Serenity Header/Footer' );
    pll_register_string( 'close-menu', 'Close menu', 'Serenity Header/Footer' );
    pll_register_string( 'shopping-cart', 'Shopping cart', 'Serenity Header/Footer' );

    // Footer
    pll_register_string( 'footer-tagline', 'Unique 3D printed pet memorials', 'Serenity Header/Footer' );
    pll_register_string( 'footer-store', 'Store', 'Serenity Header/Footer' );
    pll_register_string( 'footer-home', 'Home', 'Serenity Header/Footer' );
    pll_register_string( 'footer-shop', 'Shop', 'Serenity Header/Footer' );
    pll_register_string( 'footer-all-products', 'All Products', 'Serenity Header/Footer' );
    pll_register_string( 'footer-newsletter', 'Newsletter', 'Serenity Header/Footer' );
    pll_register_string( 'footer-newsletter-offer', '-10% off your first order', 'Serenity Header/Footer' );
    pll_register_string( 'footer-email-placeholder', 'Your email address', 'Serenity Header/Footer' );
    pll_register_string( 'footer-copyright', '&copy; %s Serenity Memorials. All rights reserved.', 'Serenity Header/Footer' );
}

/**
 * Add 'content' ID to the main content wrapper for skip-link target.
 */
add_action( 'hello_elementor_content_before', 'serenity_content_anchor' );
function serenity_content_anchor() {
    echo '<div id="content"></div>';
}

/**
 * =========================================================================
 * Newsletter Signup Handler
 * =========================================================================
 *
 * Processes newsletter form submissions from footer and shortcode.
 * Stores subscribers as a custom post type for admin visibility,
 * and optionally forwards to Brevo (Sendinblue) API if configured.
 */

add_action( 'init', 'serenity_register_newsletter_cpt' );
function serenity_register_newsletter_cpt() {
    register_post_type( 'serenity_subscriber', array(
        'labels' => array(
            'name'          => __( 'Newsletter Subscribers', 'serenity-child' ),
            'singular_name' => __( 'Subscriber', 'serenity-child' ),
            'menu_name'     => __( 'Subscribers', 'serenity-child' ),
        ),
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-email-alt',
        'supports'     => array( 'title' ),
        'capabilities' => array(
            'create_posts' => 'do_not_allow',
        ),
        'map_meta_cap' => true,
    ) );
}

add_action( 'template_redirect', 'serenity_handle_newsletter_signup' );
function serenity_handle_newsletter_signup() {
    if ( ! isset( $_POST['serenity_newsletter_submit'] ) ) {
        return;
    }

    // Verify nonce
    if ( ! isset( $_POST['serenity_newsletter_nonce'] ) ||
         ! wp_verify_nonce( $_POST['serenity_newsletter_nonce'], 'serenity_newsletter' ) ) {
        return;
    }

    $email = isset( $_POST['newsletter_email'] ) ? sanitize_email( $_POST['newsletter_email'] ) : '';

    if ( ! is_email( $email ) ) {
        // Redirect back with error
        wp_safe_redirect( add_query_arg( 'newsletter', 'invalid', wp_get_referer() ) );
        exit;
    }

    // Check for duplicate
    $existing = get_posts( array(
        'post_type'  => 'serenity_subscriber',
        'title'      => $email,
        'post_status' => 'publish',
        'numberposts' => 1,
    ) );

    if ( ! empty( $existing ) ) {
        wp_safe_redirect( add_query_arg( 'newsletter', 'exists', wp_get_referer() ) );
        exit;
    }

    // Store subscriber
    $post_id = wp_insert_post( array(
        'post_type'   => 'serenity_subscriber',
        'post_title'  => $email,
        'post_status' => 'publish',
    ) );

    if ( $post_id ) {
        update_post_meta( $post_id, '_subscriber_lang', function_exists( 'pll_current_language' ) ? pll_current_language() : 'hu' );
        update_post_meta( $post_id, '_subscriber_source', wp_get_referer() );

        // Forward to Brevo API if key is configured
        $brevo_key = defined( 'SERENITY_BREVO_API_KEY' ) ? SERENITY_BREVO_API_KEY : '';
        $brevo_list = defined( 'SERENITY_BREVO_LIST_ID' ) ? SERENITY_BREVO_LIST_ID : 0;

        if ( $brevo_key && $brevo_list ) {
            wp_remote_post( 'https://api.brevo.com/v3/contacts', array(
                'headers' => array(
                    'api-key'      => $brevo_key,
                    'Content-Type' => 'application/json',
                ),
                'body' => wp_json_encode( array(
                    'email'            => $email,
                    'listIds'          => array( intval( $brevo_list ) ),
                    'updateEnabled'    => true,
                ) ),
                'timeout' => 10,
            ) );
        }
    }

    wp_safe_redirect( add_query_arg( 'newsletter', 'success', wp_get_referer() ) );
    exit;
}

/**
 * Register Polylang strings for component shortcodes.
 */
add_action( 'init', 'serenity_register_shortcode_strings' );
function serenity_register_shortcode_strings() {
    if ( ! function_exists( 'pll_register_string' ) ) {
        return;
    }

    // Product grid
    pll_register_string( 'product-sale-badge', 'Sale', 'Serenity Shortcodes' );
    pll_register_string( 'product-sold-out', 'Sold out', 'Serenity Shortcodes' );
    pll_register_string( 'product-singular', '%d product', 'Serenity Shortcodes' );
    pll_register_string( 'product-plural', '%d products', 'Serenity Shortcodes' );

    // Newsletter
    pll_register_string( 'newsletter-subscribe', 'Subscribe', 'Serenity Shortcodes' );
    pll_register_string( 'newsletter-email-label', 'Email address', 'Serenity Shortcodes' );
    pll_register_string( 'newsletter-signup-label', 'Newsletter signup', 'Serenity Shortcodes' );

    // Newsletter feedback messages
    pll_register_string( 'newsletter-success', 'Thank you for subscribing!', 'Serenity Shortcodes' );
    pll_register_string( 'newsletter-exists', 'This email is already subscribed.', 'Serenity Shortcodes' );
    pll_register_string( 'newsletter-invalid', 'Please enter a valid email address.', 'Serenity Shortcodes' );
}
