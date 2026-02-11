<?php
/**
 * Serenity Component Shortcodes
 *
 * Renders themed components that match the Agntix Modern Shop aesthetic.
 * Each shortcode outputs HTML using CSS classes from serenity-components.css.
 *
 * @package Serenity_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Helper: get translated string via Polylang or fallback.
 */
if ( ! function_exists( 'serenity_pll__' ) ) {
    function serenity_pll__( $string ) {
        if ( function_exists( 'pll__' ) ) {
            return pll__( $string );
        }
        return __( $string, 'serenity-child' );
    }
}

/* =========================================================================
   1. HERO SECTION
   [serenity_hero subtitle="..." title="..." description="..." btn_text="..." btn_url="..." btn_style="primary" image=""]
   ========================================================================= */

add_shortcode( 'serenity_hero', 'serenity_hero_shortcode' );
function serenity_hero_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'subtitle'    => '',
        'title'       => '',
        'description' => '',
        'btn_text'    => '',
        'btn_url'     => '',
        'btn_style'   => 'primary', // primary|accent|dark|outline
        'btn2_text'   => '',
        'btn2_url'    => '',
        'btn2_style'  => 'outline',
        'image'       => '', // background image URL
    ), $atts, 'serenity_hero' );

    $style = '';
    if ( $atts['image'] ) {
        $style = ' style="background-image:url(' . esc_url( $atts['image'] ) . ')"';
    }

    ob_start();
    ?>
    <section class="serenity-hero"<?php echo $style; ?>>
        <?php if ( $atts['image'] ) : ?>
            <div class="serenity-hero__overlay"></div>
        <?php endif; ?>
        <div class="serenity-hero__content">
            <?php if ( $atts['subtitle'] ) : ?>
                <p class="serenity-hero__subtitle"><?php echo esc_html( $atts['subtitle'] ); ?></p>
            <?php endif; ?>
            <?php if ( $atts['title'] ) : ?>
                <h1 class="serenity-hero__title"><?php echo wp_kses_post( $atts['title'] ); ?></h1>
            <?php endif; ?>
            <?php if ( $atts['description'] ) : ?>
                <p class="serenity-hero__description"><?php echo esc_html( $atts['description'] ); ?></p>
            <?php endif; ?>
            <?php if ( $atts['btn_text'] ) : ?>
                <div class="serenity-hero__actions">
                    <a href="<?php echo esc_url( $atts['btn_url'] ); ?>" class="serenity-btn serenity-btn-<?php echo esc_attr( $atts['btn_style'] ); ?>">
                        <?php echo esc_html( $atts['btn_text'] ); ?>
                    </a>
                    <?php if ( $atts['btn2_text'] ) : ?>
                        <a href="<?php echo esc_url( $atts['btn2_url'] ); ?>" class="serenity-btn serenity-btn-<?php echo esc_attr( $atts['btn2_style'] ); ?>">
                            <?php echo esc_html( $atts['btn2_text'] ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

/* =========================================================================
   2. PRODUCT GRID
   [serenity_products columns="4" count="8" category="" orderby="date"]
   ========================================================================= */

add_shortcode( 'serenity_products', 'serenity_products_shortcode' );
function serenity_products_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'columns'  => 4,
        'count'    => 8,
        'category' => '',
        'orderby'  => 'date',
        'order'    => 'DESC',
    ), $atts, 'serenity_products' );

    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => intval( $atts['count'] ),
        'orderby'        => sanitize_text_field( $atts['orderby'] ),
        'order'          => sanitize_text_field( $atts['order'] ),
        'post_status'    => 'publish',
    );

    if ( $atts['category'] ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => array_map( 'trim', explode( ',', $atts['category'] ) ),
            ),
        );
    }

    $products = new WP_Query( $args );

    if ( ! $products->have_posts() ) {
        return '';
    }

    $cols = intval( $atts['columns'] );

    ob_start();
    ?>
    <div class="serenity-product-grid" style="grid-template-columns:repeat(<?php echo $cols; ?>,1fr)">
        <?php while ( $products->have_posts() ) : $products->the_post(); ?>
            <?php
            global $product;
            if ( ! $product ) {
                continue;
            }
            $image     = wp_get_attachment_image( $product->get_image_id(), 'woocommerce_thumbnail' );
            $permalink = get_permalink();
            $cats      = wc_get_product_category_list( $product->get_id() );
            ?>
            <div class="serenity-product-card animate-on-scroll" data-animation="fade-up">
                <a href="<?php echo esc_url( $permalink ); ?>" class="serenity-product-card__image">
                    <?php if ( $product->is_on_sale() ) : ?>
                        <span class="serenity-product-card__badge"><?php esc_html_e( 'Sale', 'serenity-child' ); ?></span>
                    <?php endif; ?>
                    <?php echo $image ? $image : '<div style="aspect-ratio:1/1;background:var(--serenity-beige)"></div>'; ?>
                </a>
                <div class="serenity-product-card__info">
                    <?php if ( $cats ) : ?>
                        <span class="serenity-product-card__category"><?php echo wp_strip_all_tags( $cats ); ?></span>
                    <?php endif; ?>
                    <h3 class="serenity-product-card__title">
                        <a href="<?php echo esc_url( $permalink ); ?>"><?php the_title(); ?></a>
                    </h3>
                    <span class="serenity-product-card__price"><?php echo $product->get_price_html(); ?></span>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    <?php
    wp_reset_postdata();
    return ob_get_clean();
}

/* =========================================================================
   3. CATEGORY GRID
   [serenity_categories count="6" hide_empty="1"]
   ========================================================================= */

add_shortcode( 'serenity_categories', 'serenity_categories_shortcode' );
function serenity_categories_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'count'      => 6,
        'hide_empty' => 1,
        'orderby'    => 'name',
    ), $atts, 'serenity_categories' );

    $categories = get_terms( array(
        'taxonomy'   => 'product_cat',
        'number'     => intval( $atts['count'] ),
        'hide_empty' => (bool) $atts['hide_empty'],
        'orderby'    => sanitize_text_field( $atts['orderby'] ),
        'exclude'    => array( get_option( 'default_product_cat' ) ),
    ) );

    if ( is_wp_error( $categories ) || empty( $categories ) ) {
        return '';
    }

    ob_start();
    ?>
    <div class="serenity-category-grid">
        <?php foreach ( $categories as $cat ) :
            $thumbnail_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
            $image        = $thumbnail_id ? wp_get_attachment_image( $thumbnail_id, 'medium' ) : '';
            $link         = get_term_link( $cat );
        ?>
            <a href="<?php echo esc_url( $link ); ?>" class="serenity-category-grid__item animate-on-scroll" data-animation="scale-in">
                <div class="serenity-category-grid__image">
                    <?php echo $image ? $image : '<div style="width:100%;aspect-ratio:1/1;background:var(--serenity-beige)"></div>'; ?>
                </div>
                <h3 class="serenity-category-grid__name"><?php echo esc_html( $cat->name ); ?></h3>
                <p class="serenity-category-grid__count">
                    <?php echo esc_html( sprintf( _n( '%d product', '%d products', $cat->count, 'serenity-child' ), $cat->count ) ); ?>
                </p>
            </a>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}

/* =========================================================================
   4. TESTIMONIALS
   [serenity_testimonials]
     Uses inner [serenity_testimonial] shortcodes or pulls from a custom field.
   [/serenity_testimonials]

   [serenity_testimonial name="..." role="..." stars="5" avatar=""]Quote text[/serenity_testimonial]
   ========================================================================= */

add_shortcode( 'serenity_testimonials', 'serenity_testimonials_shortcode' );
function serenity_testimonials_shortcode( $atts, $content = '' ) {
    $inner = do_shortcode( $content );

    ob_start();
    ?>
    <div class="serenity-testimonials">
        <div class="serenity-testimonials__track">
            <?php echo $inner; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

add_shortcode( 'serenity_testimonial', 'serenity_testimonial_shortcode' );
function serenity_testimonial_shortcode( $atts, $content = '' ) {
    $atts = shortcode_atts( array(
        'name'   => '',
        'role'   => '',
        'stars'  => 5,
        'avatar' => '',
    ), $atts, 'serenity_testimonial' );

    $stars = intval( $atts['stars'] );

    ob_start();
    ?>
    <div class="serenity-testimonial-card">
        <?php if ( $atts['avatar'] ) : ?>
            <img src="<?php echo esc_url( $atts['avatar'] ); ?>" alt="<?php echo esc_attr( $atts['name'] ); ?>" class="serenity-testimonial-card__avatar" width="70" height="70" loading="lazy" />
        <?php endif; ?>
        <?php if ( $stars > 0 ) : ?>
            <div class="serenity-testimonial-card__stars" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'serenity-child' ), $stars ) ); ?>">
                <?php echo str_repeat( '&#9733;', $stars ); ?>
            </div>
        <?php endif; ?>
        <p class="serenity-testimonial-card__quote"><?php echo esc_html( trim( $content ) ); ?></p>
        <?php if ( $atts['name'] ) : ?>
            <p class="serenity-testimonial-card__name"><?php echo esc_html( $atts['name'] ); ?></p>
        <?php endif; ?>
        <?php if ( $atts['role'] ) : ?>
            <p class="serenity-testimonial-card__role"><?php echo esc_html( $atts['role'] ); ?></p>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

/* =========================================================================
   5. MARQUEE / TRUST BANNER
   [serenity_marquee items="Free Shipping,Handcrafted,Premium Quality,Made in Hungary" speed="30"]
   ========================================================================= */

add_shortcode( 'serenity_marquee', 'serenity_marquee_shortcode' );
function serenity_marquee_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'items' => '',
        'speed' => 30,
    ), $atts, 'serenity_marquee' );

    if ( empty( $atts['items'] ) ) {
        return '';
    }

    $items = array_map( 'trim', explode( ',', $atts['items'] ) );
    $speed = intval( $atts['speed'] );

    ob_start();
    ?>
    <div class="serenity-marquee">
        <div class="serenity-marquee__track" style="animation-duration:<?php echo $speed; ?>s">
            <?php foreach ( $items as $item ) : ?>
                <span class="serenity-marquee__item">
                    <span class="serenity-marquee__separator"></span>
                    <?php echo esc_html( $item ); ?>
                </span>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

/* =========================================================================
   6. FEATURES / USP BLOCKS
   [serenity_features]
     [serenity_feature icon="truck" title="Free Shipping" description="On orders over 50,000 Ft"]
     [serenity_feature icon="shield" title="Secure Payment" description="Bank transfer & Revolut"]
     [serenity_feature icon="heart" title="Handcrafted" description="Each piece is unique"]
   [/serenity_features]
   ========================================================================= */

add_shortcode( 'serenity_features', 'serenity_features_shortcode' );
function serenity_features_shortcode( $atts, $content = '' ) {
    $inner = do_shortcode( $content );

    ob_start();
    ?>
    <div class="serenity-features">
        <?php echo $inner; ?>
    </div>
    <?php
    return ob_get_clean();
}

add_shortcode( 'serenity_feature', 'serenity_feature_shortcode' );
function serenity_feature_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'icon'        => '',
        'title'       => '',
        'description' => '',
    ), $atts, 'serenity_feature' );

    // Simple SVG icon map — covers common USP icons
    $icons = array(
        'truck'    => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>',
        'shield'   => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>',
        'heart'    => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"></path></svg>',
        'star'     => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>',
        'clock'    => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>',
        'check'    => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>',
        'gift'     => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 010-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 000-5C13 2 12 7 12 7z"></path></svg>',
        'package'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>',
        'printer'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>',
        'paw'      => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="8" cy="6" rx="2" ry="2.5"></ellipse><ellipse cx="16" cy="6" rx="2" ry="2.5"></ellipse><ellipse cx="5" cy="11" rx="2" ry="2.5"></ellipse><ellipse cx="19" cy="11" rx="2" ry="2.5"></ellipse><path d="M12 18c-2.5 0-4.5-1.5-5-3.5-.3-1.2.3-2.5 1.5-3 1-.5 2.2-.5 3.5-.5s2.5 0 3.5.5c1.2.5 1.8 1.8 1.5 3-.5 2-2.5 3.5-5 3.5z"></path></svg>',
    );

    $icon_svg = isset( $icons[ $atts['icon'] ] ) ? $icons[ $atts['icon'] ] : '';

    ob_start();
    ?>
    <div class="serenity-feature">
        <?php if ( $icon_svg ) : ?>
            <div class="serenity-feature__icon" aria-hidden="true">
                <?php echo $icon_svg; ?>
            </div>
        <?php endif; ?>
        <div class="serenity-feature__body">
            <?php if ( $atts['title'] ) : ?>
                <h4 class="serenity-feature__title"><?php echo esc_html( $atts['title'] ); ?></h4>
            <?php endif; ?>
            <?php if ( $atts['description'] ) : ?>
                <p class="serenity-feature__description"><?php echo esc_html( $atts['description'] ); ?></p>
            <?php endif; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

/* =========================================================================
   7. SECTION HEADER
   [serenity_section_header label="Our Products" title="Handcrafted Memorials" description="..."]
   ========================================================================= */

add_shortcode( 'serenity_section_header', 'serenity_section_header_shortcode' );
function serenity_section_header_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'label'       => '',
        'title'       => '',
        'description' => '',
    ), $atts, 'serenity_section_header' );

    ob_start();
    ?>
    <div class="serenity-section-header">
        <?php if ( $atts['label'] ) : ?>
            <p class="serenity-section-header__label"><?php echo esc_html( $atts['label'] ); ?></p>
        <?php endif; ?>
        <?php if ( $atts['title'] ) : ?>
            <h2 class="serenity-section-header__title"><?php echo wp_kses_post( $atts['title'] ); ?></h2>
        <?php endif; ?>
        <?php if ( $atts['description'] ) : ?>
            <p class="serenity-section-header__description"><?php echo esc_html( $atts['description'] ); ?></p>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

/* =========================================================================
   8. NEWSLETTER CTA SECTION
   [serenity_newsletter title="Stay Updated" highlight="10%" description="..." placeholder="..." btn_text="Subscribe" image=""]
   ========================================================================= */

add_shortcode( 'serenity_newsletter', 'serenity_newsletter_shortcode' );
function serenity_newsletter_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'title'       => 'Newsletter',
        'highlight'   => '',
        'description' => '',
        'placeholder' => 'Your email address',
        'btn_text'    => 'Subscribe',
        'image'       => '',
    ), $atts, 'serenity_newsletter' );

    $style = '';
    if ( $atts['image'] ) {
        $style = ' style="background-image:url(' . esc_url( $atts['image'] ) . ')"';
    }

    // Build title with highlighted word
    $title_html = esc_html( $atts['title'] );
    if ( $atts['highlight'] ) {
        $title_html = str_replace(
            esc_html( $atts['highlight'] ),
            '<span>' . esc_html( $atts['highlight'] ) . '</span>',
            $title_html
        );
    }

    // Check for feedback from newsletter handler
    $feedback = isset( $_GET['newsletter'] ) ? sanitize_text_field( $_GET['newsletter'] ) : '';
    $feedback_messages = array(
        'success' => serenity_pll__( 'Thank you for subscribing!' ),
        'exists'  => serenity_pll__( 'This email is already subscribed.' ),
        'invalid' => serenity_pll__( 'Please enter a valid email address.' ),
    );

    ob_start();
    ?>
    <section class="serenity-newsletter"<?php echo $style; ?>>
        <?php if ( $atts['image'] ) : ?>
            <div class="serenity-newsletter__overlay"></div>
        <?php endif; ?>
        <div class="serenity-newsletter__content">
            <h2 class="serenity-newsletter__title"><?php echo $title_html; ?></h2>
            <?php if ( $atts['description'] ) : ?>
                <p class="serenity-newsletter__description"><?php echo esc_html( $atts['description'] ); ?></p>
            <?php endif; ?>
            <?php if ( $feedback && isset( $feedback_messages[ $feedback ] ) ) : ?>
                <p class="serenity-newsletter__feedback serenity-newsletter__feedback--<?php echo esc_attr( $feedback ); ?>" role="alert">
                    <?php echo esc_html( $feedback_messages[ $feedback ] ); ?>
                </p>
            <?php endif; ?>
            <?php if ( $feedback !== 'success' ) : ?>
            <form class="serenity-newsletter__form" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="post" aria-label="<?php esc_attr_e( 'Newsletter signup', 'serenity-child' ); ?>">
                <?php wp_nonce_field( 'serenity_newsletter', 'serenity_newsletter_nonce' ); ?>
                <label for="serenity-newsletter-email-section" class="serenity-sr-only">
                    <?php esc_html_e( 'Email address', 'serenity-child' ); ?>
                </label>
                <input
                    type="email"
                    id="serenity-newsletter-email-section"
                    name="newsletter_email"
                    class="serenity-newsletter__input"
                    placeholder="<?php echo esc_attr( $atts['placeholder'] ); ?>"
                    required
                    autocomplete="email"
                />
                <button type="submit" name="serenity_newsletter_submit" class="serenity-newsletter__submit">
                    <?php echo esc_html( $atts['btn_text'] ); ?>
                </button>
            </form>
            <?php endif; ?>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
