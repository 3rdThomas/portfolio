/**
 * Transition entre pages : fade blanc au clic, fade out à l'arrivée
 */
(function() {
    'use strict';

    const FADE_DURATION = 400;

    function initPageTransition() {
        const overlay = document.querySelector('.page-transition-overlay');
        if (!overlay) return;

        // À l'arrivée sur la page : retirer la classe pour faire disparaître le blanc
        function fadeOutOnLoad() {
            document.documentElement.classList.remove('page-transition-in');
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(fadeOutOnLoad, 50);
            });
        } else {
            setTimeout(fadeOutOnLoad, 50);
        }

        // Intercepter les clics sur les liens internes
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (!link || link.target === '_blank' || link.hasAttribute('download')) return;

            const href = link.getAttribute('href');
            if (!href || href === '#' || href.startsWith('#')) return;

            try {
                const url = new URL(href, window.location.origin);
                if (url.origin !== window.location.origin) return;
            } catch (_) {
                return;
            }

            e.preventDefault();
            document.documentElement.classList.add('page-transition-in');
            setTimeout(function() {
                window.location.href = href;
            }, FADE_DURATION);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPageTransition);
    } else {
        initPageTransition();
    }
})();
