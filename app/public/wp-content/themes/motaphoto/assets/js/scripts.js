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

    // Ouvrir modale et préremplir le champ référence depuis le bouton Contact de la photo
    $(document).on('click', '.btn-contact', function(e) {
        e.preventDefault();
        var reference = $(this).data('reference');
        console.log('Contact button clicked, reference:', reference);
        
        // Ouvrir la modale
        openModal();
        
        // Préremplir le champ référence après un court délai pour laisser le formulaire se charger
        setTimeout(function() {
            // Chercher le champ avec le label "RÉF. PHOTO" ou un input avec un name/id contenant "ref" ou "reference"
            var refField = $('input[name*="ref"], input[name*="reference"], input[id*="ref"], input[id*="reference"]');
            
            // Si aucun champ trouvé, essayer de trouver par le label
            if (refField.length === 0) {
                $('label').each(function() {
                    var labelText = $(this).text().toUpperCase();
                    if (labelText.indexOf('RÉF') !== -1 || labelText.indexOf('REF') !== -1) {
                        var fieldId = $(this).attr('for');
                        if (fieldId) {
                            refField = $('#' + fieldId);
                        }
                    }
                });
            }
            
            if (refField.length > 0 && reference) {
                refField.val(reference).trigger('change');
                console.log('Reference field filled with:', reference);
            } else {
                console.log('Reference field not found or no reference provided');
            }
        }, 300);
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
