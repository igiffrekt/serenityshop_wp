<?php
/**
 * Product card template for shop archive — Serenity override
 *
 * Replaces the default WooCommerce product loop item with
 * the serenity-product-card component styling.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Serenity_Child
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
    return;
}

$permalink    = get_permalink();
$image        = $product->get_image( 'woocommerce_thumbnail' );
$cats         = wc_get_product_category_list( $product->get_id() );
$is_on_sale   = $product->is_on_sale();
$is_in_stock  = $product->is_in_stock();
?>
<li <?php wc_product_class( 'serenity-product-card', $product ); ?>>
    <a href="<?php echo esc_url( $permalink ); ?>" class="serenity-product-card__image">
        <?php if ( $is_on_sale ) : ?>
            <span class="serenity-product-card__badge"><?php esc_html_e( 'Sale', 'serenity-child' ); ?></span>
        <?php elseif ( ! $is_in_stock ) : ?>
            <span class="serenity-product-card__badge" style="background-color:var(--serenity-mid-gray);color:var(--serenity-white)"><?php esc_html_e( 'Sold out', 'serenity-child' ); ?></span>
        <?php endif; ?>
        <?php echo $image; ?>
    </a>
    <div class="serenity-product-card__info">
        <?php if ( $cats ) : ?>
            <span class="serenity-product-card__category"><?php echo wp_strip_all_tags( $cats ); ?></span>
        <?php endif; ?>
        <h2 class="serenity-product-card__title">
            <a href="<?php echo esc_url( $permalink ); ?>"><?php the_title(); ?></a>
        </h2>
        <?php if ( $product->get_price_html() ) : ?>
            <span class="serenity-product-card__price"><?php echo $product->get_price_html(); ?></span>
        <?php endif; ?>
    </div>
</li>
