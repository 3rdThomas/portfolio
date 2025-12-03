/**
 * Motaphoto Theme Scripts
 */
console.log('Scripts loaded');

jQuery(document).ready(function($) {
    console.log('jQuery ready');

    // MENU MOBILE
    var menuToggle = $('.menu-toggle');
    var navigation = $('#site-navigation');
    
    menuToggle.on('click', function(e) {
        e.preventDefault();
        console.log('Menu clicked');
        $(this).toggleClass('active');
        navigation.toggleClass('toggled');
        $('body').toggleClass('menu-open');
    });

    // MODALE CONTACT
    var modal = $('#contact-modal');
    
    function openModal() {
        console.log('Opening modal');
        modal.fadeIn(300);
        $('body').addClass('modal-open');
        // Fermer le menu mobile si ouvert
        menuToggle.removeClass('active');
        navigation.removeClass('toggled');
        $('body').removeClass('menu-open');
    }

    function closeModal() {
        console.log('Closing modal');
        modal.fadeOut(300);
        $('body').removeClass('modal-open');
    }

    // Ouvrir modale sur clic des liens contenant "contact"
    $(document).on('click', '.main-navigation a, .footer-navigation a', function(e) {
        var text = $(this).text().toLowerCase().trim();
        console.log('Link clicked:', text);
        if (text === 'contact') {
            e.preventDefault();
            openModal();
        }
    });

    // Fermer modale
    $('.modal-close, .modal-overlay').on('click', function(e) {
        e.preventDefault();
        closeModal();
    });

    // Fermer modale avec Échap
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && modal.is(':visible')) {
            closeModal();
        }
    });

    console.log('All scripts initialized');
});
