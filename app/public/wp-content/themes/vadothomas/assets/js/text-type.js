/**
 * Text Type Animation avec GSAP.
 * Effet de typing pour le hero title.
 *
 * Fonctionnement :
 * - on lit l’attribut `data-texts` du titre `.hero-title` (tableau JSON de textes)
 * - on insère deux spans : `.hero-title-text` + `.hero-title-cursor`
 * - on « tape » puis « efface » chaque texte, en boucle
 *
 * Paramétrage :
 * - modifie le tableau dans le HTML :
 *   <h2 class="hero-title" data-texts='["Texte 1","Texte 2"]'></h2>
 * - ajuste `typingSpeed`, `deletingSpeed`, `pauseDuration` pour changer le rythme
 */
(function() {
    'use strict';

    /**
     * Prépare le DOM du titre et lance la boucle de typing.
     */
    function initTextType() {
        const heroTitle = document.querySelector('.hero-title');
        if (!heroTitle) return;

        const texts = JSON.parse(heroTitle.getAttribute('data-texts') || '["IPSUM"]');
        if (!Array.isArray(texts) || texts.length === 0) return;

        // Créer le span pour le texte et le curseur
        const textSpan = document.createElement('span');
        textSpan.className = 'hero-title-text';
        const cursorSpan = document.createElement('span');
        cursorSpan.className = 'hero-title-cursor';
        cursorSpan.textContent = '|';
        
        heroTitle.innerHTML = '';
        heroTitle.appendChild(textSpan);
        heroTitle.appendChild(cursorSpan);

        let currentTextIndex = 0;
        let currentCharIndex = 0;
        let isDeleting = false;
        let displayedText = '';

        // Vitesses en millisecondes
        const typingSpeed = 60;     // temps entre chaque lettre tapée
        const deletingSpeed = 40;   // temps entre chaque lettre supprimée
        const pauseDuration = 900;  // pause en fin de mot avant effacement

        /**
         * Boucle principale de typing / deleting.
         * Gère l’état courant (texte en cours, index, mode suppression ou écriture).
         */
        function typeText() {
            const currentText = texts[currentTextIndex];

            if (isDeleting) {
                if (displayedText.length === 0) {
                    isDeleting = false;
                    currentTextIndex = (currentTextIndex + 1) % texts.length;
                    setTimeout(typeText, pauseDuration);
                    return;
                }
                displayedText = displayedText.slice(0, -1);
                textSpan.textContent = displayedText;
                setTimeout(typeText, deletingSpeed);
            } else {
                if (currentCharIndex < currentText.length) {
                    displayedText += currentText[currentCharIndex];
                    textSpan.textContent = displayedText;
                    currentCharIndex++;
                    setTimeout(typeText, typingSpeed);
                } else {
                    setTimeout(() => {
                        isDeleting = true;
                        currentCharIndex = 0;
                        typeText();
                    }, pauseDuration);
                }
            }
        }

        // Animation du curseur avec GSAP
        if (typeof gsap !== 'undefined') {
            gsap.to(cursorSpan, {
                opacity: 0,
                duration: 0.5,
                repeat: -1,
                yoyo: true,
                ease: 'power2.inOut'
            });
        } else {
            // Fallback CSS si GSAP n'est pas chargé
            cursorSpan.style.animation = 'blink 0.5s infinite';
        }

        // Démarrer l'animation
        setTimeout(typeText, 500);
    }

    // Attendre que le DOM soit prêt
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTextType);
    } else {
        initTextType();
    }
})();
