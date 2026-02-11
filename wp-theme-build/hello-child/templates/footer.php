<?php
/**
 * Serenity Custom Footer Template
 *
 * Overrides Hello Elementor's default footer.
 * Matches Agntix Modern Shop aesthetic with dark background.
 *
 * @package Serenity_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$home_url = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );

// Helper: get translated string (Polylang or fallback)
if ( ! function_exists( 'serenity_pll__' ) ) {
    function serenity_pll__( $string ) {
        if ( function_exists( 'pll__' ) ) {
            return pll__( $string );
        }
        return __( $string, 'serenity-child' );
    }
}

// Build Polylang-aware page URLs
$faq_url     = '';
$contact_url = '';
$shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : $home_url;
$privacy_url = get_privacy_policy_url();

// Try to get FAQ and Contact pages by slug (Polylang will auto-translate)
$faq_page = get_page_by_path( 'gyik' );
if ( ! $faq_page ) {
    $faq_page = get_page_by_path( 'faq' );
}
if ( $faq_page ) {
    $faq_url = get_permalink( $faq_page->ID );
}

$contact_page = get_page_by_path( 'kapcsolat' );
if ( ! $contact_page ) {
    $contact_page = get_page_by_path( 'contact' );
}
if ( $contact_page ) {
    $contact_url = get_permalink( $contact_page->ID );
}
?>

<footer class="serenity-footer" role="contentinfo">
    <div class="serenity-footer__inner">
        <div class="serenity-footer__grid">

            <?php // Column 1: Brand ?>
            <div class="serenity-footer__col serenity-footer__brand">
                <a href="<?php echo esc_url( $home_url ); ?>" class="serenity-footer__logo" rel="home">
                    <?php echo esc_html( 'SERENITY' ); ?>
                </a>
                <p class="serenity-footer__tagline">
                    <?php echo esc_html( serenity_pll__( 'Unique 3D printed pet memorials' ) ); ?>
                </p>
                <ul class="serenity-footer__contact">
                    <li>
                        <a href="<?php echo esc_url( 'mailto:info@serenityshop.hu' ); ?>" aria-label="<?php esc_attr_e( 'Send email', 'serenity-child' ); ?>">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            <?php echo esc_html( 'info@serenityshop.hu' ); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url( 'https://instagram.com/serenity.memorials' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( serenity_pll__( 'Follow us on Instagram' ) ); ?>">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                            <?php echo esc_html( 'Instagram' ); ?>
                        </a>
                    </li>
                </ul>
            </div>

            <?php // Column 2: Store Links ?>
            <div class="serenity-footer__col">
                <h4 class="serenity-footer__heading">
                    <?php echo esc_html( serenity_pll__( 'Store' ) ); ?>
                </h4>
                <ul class="serenity-footer__links">
                    <li>
                        <a href="<?php echo esc_url( $home_url ); ?>">
                            <?php echo esc_html( serenity_pll__( 'Home' ) ); ?>
                        </a>
                    </li>
                    <?php if ( $faq_url ) : ?>
                    <li>
                        <a href="<?php echo esc_url( $faq_url ); ?>">
                            <?php echo esc_html( serenity_pll__( 'FAQ' ) ); ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if ( $contact_url ) : ?>
                    <li>
                        <a href="<?php echo esc_url( $contact_url ); ?>">
                            <?php echo esc_html( serenity_pll__( 'Contact' ) ); ?>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>

            <?php // Column 3: Shop Links ?>
            <div class="serenity-footer__col">
                <h4 class="serenity-footer__heading">
                    <?php echo esc_html( serenity_pll__( 'Shop' ) ); ?>
                </h4>
                <ul class="serenity-footer__links">
                    <li>
                        <a href="<?php echo esc_url( $shop_url ); ?>">
                            <?php echo esc_html( serenity_pll__( 'All Products' ) ); ?>
                        </a>
                    </li>
                </ul>
                <?php
                // Display product categories if they exist
                $product_cats = get_terms( array(
                    'taxonomy'   => 'product_cat',
                    'hide_empty' => true,
                    'number'     => 4,
                    'exclude'    => array( get_option( 'default_product_cat' ) ),
                ) );
                if ( ! is_wp_error( $product_cats ) && ! empty( $product_cats ) ) :
                ?>
                    <ul class="serenity-footer__links">
                        <?php foreach ( $product_cats as $cat ) : ?>
                        <li>
                            <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
                                <?php echo esc_html( $cat->name ); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <?php // Column 4: Newsletter ?>
            <div class="serenity-footer__col serenity-footer__newsletter">
                <h4 class="serenity-footer__heading">
                    <?php echo esc_html( serenity_pll__( 'Newsletter' ) ); ?>
                </h4>
                <p class="serenity-footer__newsletter-offer">
                    <?php echo esc_html( serenity_pll__( '-10% off your first order' ) ); ?>
                </p>
                <form class="serenity-footer__newsletter-form" action="<?php echo esc_url( $home_url ); ?>" method="post" aria-label="<?php esc_attr_e( 'Newsletter signup', 'serenity-child' ); ?>">
                    <?php wp_nonce_field( 'serenity_newsletter', 'serenity_newsletter_nonce' ); ?>
                    <label for="serenity-newsletter-email" class="screen-reader-text">
                        <?php esc_html_e( 'Email address', 'serenity-child' ); ?>
                    </label>
                    <div class="serenity-footer__newsletter-input-wrap">
                        <input
                            type="email"
                            id="serenity-newsletter-email"
                            name="newsletter_email"
                            placeholder="<?php echo esc_attr( serenity_pll__( 'Your email address' ) ); ?>"
                            required
                            autocomplete="email"
                        />
                        <button type="submit" name="serenity_newsletter_submit" aria-label="<?php esc_attr_e( 'Subscribe', 'serenity-child' ); ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <?php // Bottom Bar ?>
    <div class="serenity-footer__bottom">
        <div class="serenity-footer__bottom-inner">
            <p class="serenity-footer__copyright">
                <?php
                printf(
                    /* translators: %s: current year */
                    esc_html__( '&copy; %s Serenity Memorials. All rights reserved.', 'serenity-child' ),
                    esc_html( date( 'Y' ) )
                );
                ?>
            </p>
            <?php if ( $privacy_url ) : ?>
            <a href="<?php echo esc_url( $privacy_url ); ?>" class="serenity-footer__privacy">
                <?php echo esc_html( serenity_pll__( 'Privacy Policy' ) ); ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
</footer>
