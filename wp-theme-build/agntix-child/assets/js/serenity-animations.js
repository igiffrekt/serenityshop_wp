/**
 * Serenity Animations — Vanilla JS
 *
 * 1. Scroll-triggered entrance animations (IntersectionObserver)
 * 2. Marquee content duplication for seamless loop
 *
 * Sticky header and mobile menu are handled by Agntix parent theme.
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
    // 2. MARQUEE DUPLICATION
    // =========================================================================

    function initMarquee() {
        var marquees = document.querySelectorAll('.serenity-marquee__track');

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
    // INIT ON DOM READY
    // =========================================================================

    document.addEventListener('DOMContentLoaded', function () {
        initScrollAnimations();
        initMarquee();
    });
})();
