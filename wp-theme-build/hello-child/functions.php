<?php
/**
 * Serenity Child Theme Functions
 *
 * Child theme for Hello Elementor — Serenity pet memorial webshop.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SERENITY_CHILD_VERSION', '1.0.0' );
define( 'SERENITY_CHILD_DIR', get_stylesheet_directory() );
define( 'SERENITY_CHILD_URI', get_stylesheet_directory_uri() );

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
        'accordion',        // Will use if needed in FAQ (Phase 4), skip for now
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
