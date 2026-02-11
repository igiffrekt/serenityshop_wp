/**
 * Serenity Header JavaScript
 *
 * Handles:
 * - Sticky header scroll behavior (show/hide)
 * - Mobile hamburger menu toggle
 * - Off-canvas menu with focus trap
 * - Escape key to close mobile menu
 * - Body scroll lock when menu is open
 *
 * @package Serenity_Child
 */
(function () {
    'use strict';

    var header = document.querySelector('.serenity-header');
    var hamburger = document.querySelector('.serenity-header__hamburger');
    var mobileMenu = document.getElementById('serenity-mobile-menu');
    var closeBtn = document.querySelector('.serenity-mobile-menu__close');
    var overlay = document.querySelector('.serenity-mobile-menu__overlay');

    if (!header) return;

    /* ======================================================================
       STICKY HEADER — Show/hide on scroll
       ====================================================================== */
    var lastScrollY = 0;
    var scrollThreshold = 80;
    var ticking = false;

    function onScroll() {
        var currentScrollY = window.pageYOffset || document.documentElement.scrollTop;

        if (currentScrollY > scrollThreshold) {
            header.classList.add('header-scrolled');
        } else {
            header.classList.remove('header-scrolled');
        }

        // Hide header on scroll down, show on scroll up
        if (currentScrollY > lastScrollY && currentScrollY > 200) {
            header.classList.add('header-hidden');
        } else {
            header.classList.remove('header-hidden');
        }

        lastScrollY = currentScrollY;
        ticking = false;
    }

    window.addEventListener('scroll', function () {
        if (!ticking) {
            window.requestAnimationFrame(onScroll);
            ticking = true;
        }
    }, { passive: true });

    /* ======================================================================
       MOBILE MENU — Open/Close
       ====================================================================== */
    if (!mobileMenu || !hamburger) return;

    var focusableSelector = 'a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])';
    var previousFocusElement = null;

    function openMobileMenu() {
        previousFocusElement = document.activeElement;
        mobileMenu.classList.add('is-open');
        mobileMenu.setAttribute('aria-hidden', 'false');
        hamburger.setAttribute('aria-expanded', 'true');
        document.body.classList.add('serenity-menu-open');

        // Focus the close button after transition
        setTimeout(function () {
            if (closeBtn) closeBtn.focus();
        }, 100);
    }

    function closeMobileMenu() {
        mobileMenu.classList.remove('is-open');
        mobileMenu.setAttribute('aria-hidden', 'true');
        hamburger.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('serenity-menu-open');

        // Return focus to hamburger
        if (previousFocusElement) {
            previousFocusElement.focus();
            previousFocusElement = null;
        }
    }

    hamburger.addEventListener('click', function () {
        var isOpen = mobileMenu.classList.contains('is-open');
        if (isOpen) {
            closeMobileMenu();
        } else {
            openMobileMenu();
        }
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', closeMobileMenu);
    }

    if (overlay) {
        overlay.addEventListener('click', closeMobileMenu);
    }

    // Escape key closes menu
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && mobileMenu.classList.contains('is-open')) {
            closeMobileMenu();
        }
    });

    /* ======================================================================
       FOCUS TRAP — Keep focus within mobile menu while open
       ====================================================================== */
    var panel = document.querySelector('.serenity-mobile-menu__panel');

    if (panel) {
        panel.addEventListener('keydown', function (e) {
            if (e.key !== 'Tab') return;
            if (!mobileMenu.classList.contains('is-open')) return;

            var focusable = panel.querySelectorAll(focusableSelector);
            if (focusable.length === 0) return;

            var first = focusable[0];
            var last = focusable[focusable.length - 1];

            if (e.shiftKey) {
                if (document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                }
            } else {
                if (document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        });
    }

    /* ======================================================================
       RESIZE — Close mobile menu if window resizes past breakpoint
       ====================================================================== */
    var resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            if (window.innerWidth > 1024 && mobileMenu.classList.contains('is-open')) {
                closeMobileMenu();
            }
        }, 150);
    });

})();
