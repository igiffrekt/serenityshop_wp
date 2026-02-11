<?php
/**
 * Serenity Custom Header Template
 *
 * Overrides Hello Elementor's default header.
 * Matches Agntix Modern Shop aesthetic.
 *
 * @package Serenity_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$home_url = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
?>
<a class="serenity-skip-link screen-reader-text" href="#content">
    <?php esc_html_e( 'Skip to content', 'serenity-child' ); ?>
</a>

<header class="serenity-header" role="banner">
    <div class="serenity-header__inner">
        <?php // Logo ?>
        <a href="<?php echo esc_url( $home_url ); ?>" class="serenity-header__logo" rel="home" aria-label="<?php esc_attr_e( 'Serenity Memorials - Home', 'serenity-child' ); ?>">
            <?php echo esc_html( 'SERENITY' ); ?>
        </a>

        <?php // Desktop Navigation ?>
        <nav class="serenity-header__nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'serenity-child' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'serenity-header__menu',
                'menu_id'        => 'primary-menu',
                'depth'          => 2,
                'fallback_cb'    => false,
            ) );
            ?>
        </nav>

        <?php // Right-side actions ?>
        <div class="serenity-header__actions">
            <?php // Language Switcher ?>
            <?php echo do_shortcode( '[serenity_lang_switcher]' ); ?>

            <?php // WooCommerce Mini Cart ?>
            <?php if ( function_exists( 'WC' ) ) : ?>
                <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="serenity-header__cart" aria-label="<?php esc_attr_e( 'Shopping cart', 'serenity-child' ); ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 01-8 0"></path>
                    </svg>
                    <?php
                    $cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
                    if ( $cart_count > 0 ) :
                    ?>
                        <span class="serenity-header__cart-count"><?php echo esc_html( $cart_count ); ?></span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>

            <?php // Mobile Hamburger ?>
            <button class="serenity-header__hamburger" aria-expanded="false" aria-controls="serenity-mobile-menu" aria-label="<?php esc_attr_e( 'Open menu', 'serenity-child' ); ?>">
                <span class="serenity-header__hamburger-line"></span>
                <span class="serenity-header__hamburger-line"></span>
                <span class="serenity-header__hamburger-line"></span>
            </button>
        </div>
    </div>
</header>

<?php // Mobile Off-canvas Menu ?>
<div class="serenity-mobile-menu" id="serenity-mobile-menu" aria-hidden="true" role="dialog" aria-label="<?php esc_attr_e( 'Mobile navigation', 'serenity-child' ); ?>">
    <div class="serenity-mobile-menu__overlay" tabindex="-1"></div>
    <div class="serenity-mobile-menu__panel">
        <div class="serenity-mobile-menu__header">
            <a href="<?php echo esc_url( $home_url ); ?>" class="serenity-header__logo" rel="home">
                <?php echo esc_html( 'SERENITY' ); ?>
            </a>
            <button class="serenity-mobile-menu__close" aria-label="<?php esc_attr_e( 'Close menu', 'serenity-child' ); ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <nav class="serenity-mobile-menu__nav" role="navigation" aria-label="<?php esc_attr_e( 'Mobile navigation', 'serenity-child' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'serenity-mobile-menu__list',
                'menu_id'        => 'mobile-menu',
                'depth'          => 2,
                'fallback_cb'    => false,
            ) );
            ?>
        </nav>
        <div class="serenity-mobile-menu__footer">
            <?php echo do_shortcode( '[serenity_lang_switcher]' ); ?>
        </div>
    </div>
</div>
