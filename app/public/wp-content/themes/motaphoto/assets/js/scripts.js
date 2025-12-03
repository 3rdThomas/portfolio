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
            $('body').toggleClass('menu-open');
            $(this).attr('aria-expanded', navigation.hasClass('toggled'));
        });

        // Fermer le menu si on clique sur un lien
        $('.main-navigation a').on('click', function() {
            menuToggle.removeClass('active');
            navigation.removeClass('toggled');
            $('body').removeClass('menu-open');
            menuToggle.attr('aria-expanded', 'false');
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

    // Gestion de la modale de contact
    const contactModal = {
        init: function() {
            this.modal = $('#contact-modal');
            this.openButtons = $('.open-contact-modal a, .contact-button');
            this.closeButton = $('.modal-close');
            this.overlay = $('.modal-overlay');
            
            this.bindEvents();
        },

        bindEvents: function() {
            // Ouvrir la modale
            this.openButtons.on('click', (e) => {
                e.preventDefault();
                this.open();
            });

            // Fermer la modale - bouton close
            this.closeButton.on('click', () => {
                this.close();
            });

            // Fermer la modale - clic sur l'overlay
            this.overlay.on('click', () => {
                this.close();
            });

            // Fermer la modale - touche Échap
            $(document).on('keydown', (e) => {
                if (e.key === 'Escape' && this.modal.is(':visible')) {
                    this.close();
                }
            });
        },

        open: function() {
            this.modal.fadeIn(300);
            $('body').addClass('modal-open');
        },

        close: function() {
            this.modal.fadeOut(300);
            $('body').removeClass('modal-open');
        }
    };

    // Mobile menu toggle (si vous en avez besoin)
    $('.menu-toggle').on('click', function() {
        $(this).toggleClass('toggled');
        $('#primary-menu').toggleClass('toggled');
    });

    // Initialiser la modale au chargement du DOM
    $(document).ready(function() {
        contactModal.init();
    });

})(jQuery);

