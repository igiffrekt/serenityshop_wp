<?php
/**
 * Single product content template — Serenity override
 *
 * Wraps the WooCommerce single product in Serenity layout with
 * a quote CTA button replacing Add to Cart.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Serenity_Child
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked woocommerce_output_all_notices - 10
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
    echo get_the_password_form();
    return;
}

// Build quote form URL (Polylang-aware)
$quote_page = get_page_by_path( 'ajanlatkeres' );
if ( ! $quote_page ) {
    $quote_page = get_page_by_path( 'quote-request' );
}
$quote_url = $quote_page ? add_query_arg( 'product', $product->get_id(), get_permalink( $quote_page->ID ) ) : '';
$quote_label = function_exists( 'pll__' ) ? pll__( 'Request a Quote' ) : __( 'Request a Quote', 'serenity-child' );
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'serenity-single-product', $product ); ?>>

    <div class="serenity-single-product__gallery">
        <?php
        /**
         * Hook: woocommerce_before_single_product_summary.
         *
         * @hooked woocommerce_show_product_sale_flash - 10
         * @hooked woocommerce_show_product_images - 20
         */
        do_action( 'woocommerce_before_single_product_summary' );
        ?>
    </div>

    <div class="serenity-single-product__summary summary entry-summary">
        <?php
        /**
         * Hook: woocommerce_single_product_summary.
         *
         * @hooked woocommerce_template_single_title - 5
         * @hooked woocommerce_template_single_rating - 10
         * @hooked woocommerce_template_single_price - 10
         * @hooked woocommerce_template_single_excerpt - 20
         * @hooked woocommerce_template_single_add_to_cart - 30 (hidden via CSS)
         * @hooked serenity_production_timeline_display - 35 (from functions.php)
         * @hooked woocommerce_template_single_meta - 40
         * @hooked woocommerce_template_single_sharing - 50
         * @hooked WC_Structured_Data::generate_product_data() - 60
         */
        do_action( 'woocommerce_single_product_summary' );
        ?>

        <?php // Quote CTA — replaces Add to Cart for quote-based model ?>
        <?php if ( $quote_url && $product->is_in_stock() ) : ?>
            <div class="serenity-single-product__cta">
                <a href="<?php echo esc_url( $quote_url ); ?>" class="serenity-btn serenity-btn-primary serenity-btn-lg">
                    <?php echo esc_html( $quote_label ); ?>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="serenity-single-product__details">
        <?php
        /**
         * Hook: woocommerce_after_single_product_summary.
         *
         * @hooked woocommerce_output_product_data_tabs - 10
         * @hooked woocommerce_upsell_display - 15
         * @hooked woocommerce_output_related_products - 20
         */
        do_action( 'woocommerce_after_single_product_summary' );
        ?>
    </div>
</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
