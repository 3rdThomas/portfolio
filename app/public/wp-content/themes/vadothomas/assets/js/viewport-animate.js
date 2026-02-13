/**
 * Animations à l’entrée dans la viewport (style Framer Motion)
 * Cible les éléments .js-animate-in avec data-animate (fadeUp, fadeIn, fadeLeft, fadeRight, scale)
 * et optionnel data-delay, data-duration, data-stagger (sur le parent pour les enfants)
 */
(function() {
    'use strict';

    const DEFAULT_THRESHOLD = 0.12;
    const DEFAULT_ROOT_MARGIN = '0px 0px -8% 0px';

    function initViewportAnimate() {
        const elements = document.querySelectorAll('.js-animate-in');
        if (!elements.length) return;

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const delay = parseInt(el.getAttribute('data-delay'), 10) || 0;
                const duration = parseInt(el.getAttribute('data-duration'), 10) || 0;
                if (duration) el.style.transitionDuration = duration + 'ms';
                setTimeout(function() {
                    el.classList.add('in-view');
                    observer.unobserve(el);
                }, delay);
            });
        }, {
            threshold: DEFAULT_THRESHOLD,
            rootMargin: DEFAULT_ROOT_MARGIN
        });

        elements.forEach(function(el) {
            el.classList.add('animate-ready');
            observer.observe(el);
        });

        // Stagger des enfants : parent avec data-stagger, enfants .js-animate-in
        document.querySelectorAll('[data-stagger]').forEach(function(parent) {
            const children = parent.querySelectorAll(':scope > .js-animate-in, :scope > * > .js-animate-in');
            const stagger = parseInt(parent.getAttribute('data-stagger'), 10) || 80;
            children.forEach(function(child, i) {
                child.setAttribute('data-delay', (parseInt(child.getAttribute('data-delay'), 10) || 0) + i * stagger);
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initViewportAnimate);
    } else {
        initViewportAnimate();
    }
})();
