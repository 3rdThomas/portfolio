/**
 * Lightbox pour afficher les photos en plein écran
 */

(function($) {
    'use strict';

    var lightbox = $('#lightbox');
    var lightboxImage = $('.lightbox-image');
    var lightboxReference = $('.lightbox-info .lightbox-reference .lightbox-value');
    var lightboxCategory = $('.lightbox-info .lightbox-category .lightbox-value');
    var currentPhotos = [];
    var currentIndex = 0;

    // Récupérer toutes les photos de la page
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

    // Ouvrir la lightbox
    function openLightbox(index) {
        if (currentPhotos.length === 0) return;
        
        currentIndex = index;
        var photo = currentPhotos[currentIndex];
        
        lightboxImage.attr('src', photo.url).attr('alt', photo.title);
        lightboxReference.text(photo.reference || '');
        lightboxCategory.text(photo.category || '');
        
        lightbox.fadeIn(300, function() {
            // Synchroniser la largeur de la zone d'info avec l'image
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
        
        if (currentIndex > 0) {
            prevBtn.show();
            prevPlaceholder.hide();
        } else {
            prevBtn.hide();
            prevPlaceholder.css('width', buttonWidth + 'px').show();
        }
        
        if (currentIndex < currentPhotos.length - 1) {
            nextBtn.show();
            nextPlaceholder.hide();
        } else {
            nextBtn.hide();
            nextPlaceholder.css('width', buttonWidth + 'px').show();
        }
    }

    // Synchroniser la largeur de la zone d'info avec l'image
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

    // Fermer la lightbox
    function closeLightbox() {
        lightbox.fadeOut(300);
        $('body').removeClass('lightbox-open');
    }

    // Photo précédente
    function prevPhoto() {
        if (currentIndex > 0) {
            openLightbox(currentIndex - 1);
        }
    }

    // Photo suivante
    function nextPhoto() {
        if (currentIndex < currentPhotos.length - 1) {
            openLightbox(currentIndex + 1);
        }
    }

    // Initialiser au chargement
    $(document).ready(function() {
        initPhotos();
        
        // Ouvrir au clic sur l'icône plein écran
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

        // Fermer au clic sur le bouton fermer
        $('.lightbox-close').on('click', closeLightbox);

        // Fermer au clic sur l'overlay
        $('.lightbox-overlay').on('click', closeLightbox);

        // Navigation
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
        $(document).on('photosLoaded', function() {
            initPhotos();
        });
    });

})(jQuery);
