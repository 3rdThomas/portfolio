/**
 * Hero au scroll : texte qui rétrécit (scale) + opacité qui baisse
 */
(function() {
    'use strict';

    function initHeroParallax() {
        const hero = document.querySelector('.hero');
        const heroContent = document.querySelector('.hero-container');
        if (!hero || !heroContent) return;

        const minScale = 0.5;
        const minOpacity = 0;
        let ticking = false;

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

        function onScroll() {
            if (!ticking) {
                requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        updateParallax();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeroParallax);
    } else {
        initHeroParallax();
    }
})();
