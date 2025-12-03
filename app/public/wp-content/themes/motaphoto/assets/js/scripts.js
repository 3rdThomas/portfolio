/**
 * Motaphoto Theme Scripts
 * 
 * @package Motaphoto
 */

(function($) {
    'use strict';

    /**
     * Mobile Menu Toggle
     */
    const mobileMenuInit = function() {
        const menuToggle = $('.menu-toggle');
        const navigation = $('#site-navigation');

        menuToggle.on('click', function() {
            $(this).toggleClass('active');
            navigation.toggleClass('toggled');
            $(this).attr('aria-expanded', navigation.hasClass('toggled'));
        });
    };

    /**
     * Smooth Scroll
     */
    const smoothScrollInit = function() {
        $('a[href*="#"]:not([href="#"])').on('click', function() {
            if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') && 
                location.hostname === this.hostname) {
                let target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 100
                    }, 800);
                    return false;
                }
            }
        });
    };

    /**
     * Back to Top Button
     */
    const backToTopInit = function() {
        // Create back to top button if it doesn't exist
        if ($('#back-to-top').length === 0) {
            $('body').append('<button id="back-to-top" class="back-to-top" aria-label="Retour en haut"><span>↑</span></button>');
        }

        const backToTop = $('#back-to-top');

        $(window).on('scroll', function() {
            if ($(this).scrollTop() > 300) {
                backToTop.fadeIn();
            } else {
                backToTop.fadeOut();
            }
        });

        backToTop.on('click', function() {
            $('html, body').animate({scrollTop: 0}, 800);
            return false;
        });
    };

    /**
     * Initialize all functions
     */
    $(document).ready(function() {
        mobileMenuInit();
        smoothScrollInit();
        backToTopInit();
    });

})(jQuery);

