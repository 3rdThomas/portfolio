/**
 * Lightbox pour afficher les photos en plein écran
 * 
 * Fonctionnalités :
 * - Affichage des photos en plein écran avec overlay
 * - Navigation entre les photos (précédente/suivante)
 * - Affichage des informations (référence, catégorie)
 * - Navigation au clavier (flèches, Échap)
 * - Synchronisation après chargement AJAX
 */

(function($) {
    'use strict';

    // Variables globales
    var lightbox = $('#lightbox');
    var lightboxImage = $('.lightbox-image');
    var lightboxReference = $('.lightbox-info .lightbox-reference .lightbox-value');
    var lightboxCategory = $('.lightbox-info .lightbox-category .lightbox-value');
    var currentPhotos = [];
    var currentIndex = 0;

    /**
     * Initialise la liste des photos disponibles depuis les attributs data
     * Cette fonction est appelée au chargement et après chaque chargement AJAX
     */
    function initPhotos() {
        currentPhotos = [];
        $('.photo-block-icon-fullscreen').each(function() {
            currentPhotos.push({
                id: $(this).data('photo-id'),
                url: $(this).data('photo-url'),
                title: $(this).data('photo-title'),
                reference: $(this).data('photo-reference') || '',
                category: $(this).data('photo-category') || ''
            });
        });
    }

    /**
     * Ouvre la lightbox avec la photo à l'index spécifié
     * @param {number} index - Index de la photo dans currentPhotos
     */
    function openLightbox(index) {
        if (currentPhotos.length === 0) return;
        
        currentIndex = index;
        var photo = currentPhotos[currentIndex];
        
        // Mettre à jour l'image et les informations
        lightboxImage.attr('src', photo.url).attr('alt', photo.title);
        lightboxReference.text(photo.reference || '');
        lightboxCategory.text(photo.category || '');
        
        lightbox.fadeIn(300, function() {
            // Synchroniser la largeur de la zone d'info avec l'image après le fadeIn
            syncInfoWidth();
        });
        
        $('body').addClass('lightbox-open');
        
        // Gérer l'affichage des boutons de navigation avec placeholders pour maintenir le centrage
        var prevBtn = $('.lightbox-prev');
        var nextBtn = $('.lightbox-next');
        var prevPlaceholder = $('.lightbox-nav-placeholder-left');
        var nextPlaceholder = $('.lightbox-nav-placeholder-right');
        
        // Calculer la largeur d'un bouton pour le placeholder
        var buttonWidth = prevBtn.outerWidth() || nextBtn.outerWidth() || 150;
        
        // Afficher/masquer le bouton précédent et son placeholder
        if (currentIndex > 0) {
            prevBtn.show();
            prevPlaceholder.hide();
        } else {
            prevBtn.hide();
            prevPlaceholder.css('width', buttonWidth + 'px').show();
        }
        
        // Afficher/masquer le bouton suivant et son placeholder
        if (currentIndex < currentPhotos.length - 1) {
            nextBtn.show();
            nextPlaceholder.hide();
        } else {
            nextBtn.hide();
            nextPlaceholder.css('width', buttonWidth + 'px').show();
        }
    }

    /**
     * Synchronise la largeur de la zone d'info avec la largeur réelle de l'image
     * Nécessaire car l'image peut avoir une taille variable selon son aspect ratio
     */
    function syncInfoWidth() {
        var imageWidth = lightboxImage.outerWidth();
        if (imageWidth > 0) {
            $('.lightbox-info').css('width', imageWidth + 'px');
        }
    }

    // Réinitialiser la largeur quand l'image est chargée
    lightboxImage.on('load', function() {
        syncInfoWidth();
    });

    /**
     * Ferme la lightbox
     */
    function closeLightbox() {
        lightbox.fadeOut(300);
        $('body').removeClass('lightbox-open');
    }

    /**
     * Affiche la photo précédente
     */
    function prevPhoto() {
        if (currentIndex > 0) {
            openLightbox(currentIndex - 1);
        }
    }

    /**
     * Affiche la photo suivante
     */
    function nextPhoto() {
        if (currentIndex < currentPhotos.length - 1) {
            openLightbox(currentIndex + 1);
        }
    }

    // ==========================================================================
    // INITIALISATION
    // ==========================================================================
    $(document).ready(function() {
        // Initialiser la liste des photos au chargement
        initPhotos();
        
        // Ouvrir la lightbox au clic sur l'icône plein écran
        $(document).on('click', '.photo-block-icon-fullscreen', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var photoId = $(this).data('photo-id');
            var index = currentPhotos.findIndex(function(p) {
                return p.id == photoId;
            });
            
            if (index !== -1) {
                openLightbox(index);
            }
        });

        // Fermer la lightbox au clic sur le bouton fermer
        $('.lightbox-close').on('click', closeLightbox);

        // Fermer la lightbox au clic sur l'overlay
        $('.lightbox-overlay').on('click', closeLightbox);

        // Navigation avec les boutons
        $(document).on('click', '.lightbox-prev', function(e) {
            e.stopPropagation();
            prevPhoto();
        });

        $(document).on('click', '.lightbox-next', function(e) {
            e.stopPropagation();
            nextPhoto();
        });

        // Navigation au clavier
        $(document).on('keydown', function(e) {
            if (!$('body').hasClass('lightbox-open')) return;
            
            if (e.key === 'Escape') {
                closeLightbox();
            } else if (e.key === 'ArrowLeft') {
                prevPhoto();
            } else if (e.key === 'ArrowRight') {
                nextPhoto();
            }
        });

        // Réinitialiser les photos après un chargement Ajax
        // Événement personnalisé déclenché par scripts.js après un chargement AJAX
        $(document).on('photosLoaded', function() {
            initPhotos();
        });
    });

})(jQuery);
