/**
 * Animations à l’entrée dans la viewport (style Framer Motion).
 *
 * Principe :
 * - cibler les éléments `.js-animate-in`
 * - lire l’attribut `data-animate` (fadeUp, fadeIn, fadeLeft, fadeRight, scale, scaleUp)
 * - appliquer une classe `in-view` quand l’élément entre dans le viewport
 *
 * Options :
 * - `data-delay` (ms) : délai avant l’animation de cet élément
 * - `data-duration` (ms) : durée custom de la transition CSS
 * - `data-stagger` (ms) sur un parent : décalage progressif entre les enfants
 *
 * Pour utiliser l’anim sur un bloc :
 * - ajouter la classe `.js-animate-in`
 * - ajouter `data-animate="fadeUp"` (ou autre variante)
 */
(function() {
    'use strict';

    const DEFAULT_THRESHOLD = 0.12;
    const DEFAULT_ROOT_MARGIN = '0px 0px -8% 0px';

    /**
     * Initialise l’IntersectionObserver et prépare les éléments animés.
     */
    function initViewportAnimate() {
        const elements = document.querySelectorAll('.js-animate-in');
        if (!elements.length) return;

        // Observer qui surveille l’entrée des éléments dans la fenêtre
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                // Délai personnalisé par élément (ms), ex: data-delay="150"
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

        // Marquer chaque élément comme « prêt à être animé »
        elements.forEach(function(el) {
            el.classList.add('animate-ready');
            observer.observe(el);
        });

        // Stagger des enfants : parent avec data-stagger, enfants .js-animate-in
        // Exemple :
        // <div data-stagger="80">
        //   <p class="js-animate-in" data-animate="fadeUp">…</p>
        //   <p class="js-animate-in" data-animate="fadeUp">…</p>
        // </div>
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
