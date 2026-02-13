/**
 * Lightbox vanilla JS - single projet
 * Ouverture au clic, fermeture (X, overlay, ESC), navigation prev/next (boutons + clavier)
 */
(function () {
    'use strict';

    var lightbox = document.getElementById('lightbox');
    if (!lightbox) return;

    var overlay = lightbox.querySelector('[data-close]');
    var btnClose = lightbox.querySelector('.lightbox__close');
    var btnPrev = lightbox.querySelector('[data-prev]');
    var btnNext = lightbox.querySelector('[data-next]');
    var img = lightbox.querySelector('.lightbox__img');

    var triggers = [];
    var currentIndex = 0;
    var focusables = [];

    function getFocusables() {
        return lightbox.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
    }

    function open(index) {
        if (index < 0 || index >= triggers.length) return;
        currentIndex = index;
        var t = triggers[index];
        var src = t.getAttribute('data-src');
        var alt = t.getAttribute('data-alt') || '';
        img.src = src;
        img.alt = alt;
        lightbox.hidden = false;
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        focusables = getFocusables();
        if (focusables.length) focusables[0].focus();
    }

    function close() {
        lightbox.setAttribute('aria-hidden', 'true');
        lightbox.hidden = true;
        document.body.style.overflow = '';
    }

    function goPrev() {
        if (triggers.length <= 1) return;
        currentIndex = (currentIndex - 1 + triggers.length) % triggers.length;
        var t = triggers[currentIndex];
        img.src = t.getAttribute('data-src');
        img.alt = t.getAttribute('data-alt') || '';
    }

    function goNext() {
        if (triggers.length <= 1) return;
        currentIndex = (currentIndex + 1) % triggers.length;
        var t = triggers[currentIndex];
        img.src = t.getAttribute('data-src');
        img.alt = t.getAttribute('data-alt') || '';
    }

    function onKeydown(e) {
        if (lightbox.getAttribute('aria-hidden') === 'true') return;
        switch (e.key) {
            case 'Escape':
                e.preventDefault();
                close();
                break;
            case 'ArrowLeft':
                e.preventDefault();
                goPrev();
                break;
            case 'ArrowRight':
                e.preventDefault();
                goNext();
                break;
            case 'Tab':
                if (focusables.length === 0) break;
                var i = Array.prototype.indexOf.call(focusables, document.activeElement);
                if (e.shiftKey && i <= 0) {
                    e.preventDefault();
                    focusables[focusables.length - 1].focus();
                } else if (!e.shiftKey && i >= focusables.length - 1) {
                    e.preventDefault();
                    focusables[0].focus();
                }
                break;
        }
    }

    triggers = Array.prototype.slice.call(document.querySelectorAll('.js-lightbox-trigger'));
    if (triggers.length === 0) return;

    triggers.forEach(function (trigger, index) {
        trigger.addEventListener('click', function () {
            open(index);
        });
    });

    if (overlay) overlay.addEventListener('click', close);
    if (btnClose) btnClose.addEventListener('click', close);
    if (btnPrev) btnPrev.addEventListener('click', goPrev);
    if (btnNext) btnNext.addEventListener('click', goNext);

    document.addEventListener('keydown', onKeydown);
})();
