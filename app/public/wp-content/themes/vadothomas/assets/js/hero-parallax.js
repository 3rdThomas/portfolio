/**
 * Hero au scroll : texte qui rétrécit (scale) + opacité qui baisse.
 *
 * Idée générale :
 * - On écoute le scroll sur la fenêtre
 * - On calcule la progression de scroll par rapport à la hauteur du hero
 * - On adapte `transform: scale()` et `opacity` du bloc `.hero-container`
 *
 * Pour ajuster l’effet :
 * - change `minScale` pour avoir un zoom final plus ou moins fort
 * - change `minOpacity` pour garder un peu de visibilité du texte en bas de page
 */
(function() {
    'use strict';

    /**
     * Initialise l’effet seulement si on trouve la section .hero
     * et son contenu `.hero-container`.
     */
    function initHeroParallax() {
        const hero = document.querySelector('.hero');
        const heroContent = document.querySelector('.hero-container');
        if (!hero || !heroContent) return;

        // Valeurs minimales atteintes en bas du hero
        const minScale = 0.5;  // zoom minimal du texte
        const minOpacity = 0;  // opacité minimale du texte
        let ticking = false;

        /**
         * Calcule la progression de scroll et applique les styles.
         * Cette fonction est appelée dans un `requestAnimationFrame`
         * pour éviter de surcharger le thread principal.
         */
        function updateParallax() {
            const scrollY = window.scrollY || window.pageYOffset;
            const heroHeight = hero.offsetHeight;
            if (scrollY <= heroHeight) {
                const t = scrollY / heroHeight;
                const scale = 1 - t * (1 - minScale);
                const opacity = 1 - t * (1 - minOpacity);
                heroContent.style.transform = 'scale(' + scale + ')';
                heroContent.style.opacity = Math.max(minOpacity, opacity);
            } else {
                heroContent.style.transform = 'scale(' + minScale + ')';
                heroContent.style.opacity = minOpacity;
            }
            ticking = false;
        }

        /**
         * Handler de scroll : on limite les appels grâce au flag `ticking`
         * pour ne lancer qu’un `requestAnimationFrame` à la fois.
         */
        function onScroll() {
            if (!ticking) {
                requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }

        // Écoute du scroll sur toute la page
        window.addEventListener('scroll', onScroll, { passive: true });
        updateParallax();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeroParallax);
    } else {
        initHeroParallax();
    }
})();
