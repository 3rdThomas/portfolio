/**
 * Text Type Animation avec GSAP
 * Effet de typing pour le hero title
 */
(function() {
    'use strict';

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

        const typingSpeed = 55;
        const deletingSpeed = 25;
        const pauseDuration = 1500;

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
