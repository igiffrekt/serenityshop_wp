/**
 * Serenity Animations — Vanilla JS
 *
 * 1. Scroll-triggered entrance animations (IntersectionObserver)
 * 2. Sticky header with scroll-direction detection
 * 3. Marquee content duplication for seamless loop
 * 4. Mobile menu toggle with focus trap and Escape key
 *
 * No jQuery. No external libraries. Performance-first.
 */
(function () {
    'use strict';

    var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // =========================================================================
    // 1. SCROLL ANIMATION OBSERVER
    // =========================================================================

    function initScrollAnimations() {
        var elements = document.querySelectorAll('.animate-on-scroll');
        if (!elements.length) return;

        // If reduced motion, reveal all immediately
        if (prefersReducedMotion) {
            for (var i = 0; i < elements.length; i++) {
                elements[i].classList.add('animated');
            }
            return;
        }

        var observer = new IntersectionObserver(
            function (entries) {
                for (var i = 0; i < entries.length; i++) {
                    if (entries[i].isIntersecting) {
                        var el = entries[i].target;
                        var delay = el.getAttribute('data-delay');
                        if (delay) {
                            el.style.transitionDelay = delay + 'ms';
                        }
                        el.classList.add('animated');
                        observer.unobserve(el);
                    }
                }
            },
            { threshold: 0.15 }
        );

        for (var i = 0; i < elements.length; i++) {
            observer.observe(elements[i]);
        }
    }

    // =========================================================================
    // 2. STICKY HEADER WITH SCROLL DIRECTION
    // =========================================================================

    function initStickyHeader() {
        var header = document.querySelector('.serenity-header');
        if (!header) return;

        var lastScrollY = window.pageYOffset;
        var ticking = false;
        var scrollThreshold = 100;

        function onScroll() {
            var currentScrollY = window.pageYOffset;

            if (currentScrollY <= 0) {
                // At the very top
                header.classList.remove('header-hidden');
                header.classList.remove('header-scrolled');
            } else if (currentScrollY > lastScrollY && currentScrollY > scrollThreshold) {
                // Scrolling down past threshold
                header.classList.add('header-hidden');
            } else if (currentScrollY < lastScrollY) {
                // Scrolling up
                header.classList.remove('header-hidden');
                header.classList.add('header-scrolled');
            }

            lastScrollY = currentScrollY;
            ticking = false;
        }

        window.addEventListener(
            'scroll',
            function () {
                if (!ticking) {
                    requestAnimationFrame(onScroll);
                    ticking = true;
                }
            },
            { passive: true }
        );
    }

    // =========================================================================
    // 3. MARQUEE DUPLICATION
    // =========================================================================

    function initMarquee() {
        var marquees = document.querySelectorAll('.serenity-marquee-track');

        for (var i = 0; i < marquees.length; i++) {
            var track = marquees[i];
            // Clone all child nodes to create a seamless loop
            var children = track.children;
            var originalCount = children.length;

            if (originalCount === 0) continue;

            // Duplicate content until we have enough to fill the viewport
            // A single duplication (100% -> 200%) is sufficient for the
            // translateX(-50%) animation to loop seamlessly
            for (var j = 0; j < originalCount; j++) {
                var clone = children[j].cloneNode(true);
                clone.setAttribute('aria-hidden', 'true');
                track.appendChild(clone);
            }
        }

        // Pause marquee on reduced motion
        if (prefersReducedMotion) {
            for (var k = 0; k < marquees.length; k++) {
                marquees[k].style.animationPlayState = 'paused';
            }
        }
    }

    // =========================================================================
    // 4. MOBILE MENU TOGGLE
    // =========================================================================

    function initMobileMenu() {
        var toggleBtn = document.querySelector('.serenity-menu-toggle');
        var menu = document.querySelector('.serenity-mobile-menu');
        var overlay = document.querySelector('.serenity-mobile-overlay');
        var closeBtn = document.querySelector('.serenity-menu-close');

        if (!toggleBtn || !menu) return;

        var focusableSelector =
            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

        function openMenu() {
            menu.classList.add('menu-open');
            document.body.classList.add('menu-open');
            if (overlay) overlay.classList.add('menu-open');
            toggleBtn.setAttribute('aria-expanded', 'true');

            // Focus first focusable element in menu
            var firstFocusable = menu.querySelector(focusableSelector);
            if (firstFocusable) {
                firstFocusable.focus();
            }
        }

        function closeMenu() {
            menu.classList.remove('menu-open');
            document.body.classList.remove('menu-open');
            if (overlay) overlay.classList.remove('menu-open');
            toggleBtn.setAttribute('aria-expanded', 'false');
            toggleBtn.focus();
        }

        function trapFocus(e) {
            if (!menu.classList.contains('menu-open')) return;

            var focusableEls = menu.querySelectorAll(focusableSelector);
            if (!focusableEls.length) return;

            var firstEl = focusableEls[0];
            var lastEl = focusableEls[focusableEls.length - 1];

            if (e.key === 'Tab') {
                if (e.shiftKey) {
                    if (document.activeElement === firstEl) {
                        e.preventDefault();
                        lastEl.focus();
                    }
                } else {
                    if (document.activeElement === lastEl) {
                        e.preventDefault();
                        firstEl.focus();
                    }
                }
            }
        }

        toggleBtn.addEventListener('click', function () {
            if (menu.classList.contains('menu-open')) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', closeMenu);
        }

        if (overlay) {
            overlay.addEventListener('click', closeMenu);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && menu.classList.contains('menu-open')) {
                closeMenu();
            }
            trapFocus(e);
        });
    }

    // =========================================================================
    // INIT ON DOM READY
    // =========================================================================

    document.addEventListener('DOMContentLoaded', function () {
        initScrollAnimations();
        initStickyHeader();
        initMarquee();
        initMobileMenu();
    });
})();
