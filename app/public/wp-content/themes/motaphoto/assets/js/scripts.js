/**
 * Motaphoto Theme - Scripts Principaux
 * 
 * Gère :
 * - Menu mobile (toggle)
 * - Modal de contact
 * - Filtres et tri des photos (AJAX)
 * - Chargement infini des photos
 * - Navigation entre photos
 */

jQuery(document).ready(function($) {
    
    // ==========================================================================
    // MENU MOBILE
    // ==========================================================================
    var menuToggle = $('.menu-toggle');
    var navigation = $('#site-navigation');
    
    // Toggle du menu mobile au clic sur le bouton hamburger
    menuToggle.on('click', function(e) {
        e.preventDefault();
        $(this).toggleClass('active');
        navigation.toggleClass('toggled');
        $('body').toggleClass('menu-open');
    });

    // ==========================================================================
    // MODAL DE CONTACT
    // ==========================================================================
    var modal = $('#contact-modal');
    
    /**
     * Ouvre la modal de contact
     */
    function openModal() {
        modal.fadeIn(300);
        $('body').addClass('modal-open');
        // Fermer le menu mobile si ouvert
        menuToggle.removeClass('active');
        navigation.removeClass('toggled');
        $('body').removeClass('menu-open');
    }

    /**
     * Ferme la modal de contact
     */
    function closeModal() {
        modal.fadeOut(300);
        $('body').removeClass('modal-open');
    }

    /**
     * Préremplit le champ référence dans le formulaire de contact
     * @param {string} reference - La référence de la photo
     */
    function fillReferenceField(reference) {
        if (!reference) return;
        
        // Délai pour s'assurer que le formulaire est chargé
        setTimeout(function() {
            var refField = $('#contact-modal input[name="your-subject"]');
            if (refField.length > 0) {
                refField.val(reference).trigger('change');
            }
        }, 300);
    }

    // Ouvrir modal depuis les liens de navigation contenant "contact"
    $(document).on('click', '.main-navigation a, .footer-navigation a', function(e) {
        var text = $(this).text().toLowerCase().trim();
        if (text === 'contact') {
            e.preventDefault();
            openModal();
        }
    });

    // Ouvrir modal depuis le bouton Contact d'une photo (galerie)
    $(document).on('click', '.btn-contact', function(e) {
        e.preventDefault();
        var reference = $(this).data('reference');
        openModal();
        if (reference) fillReferenceField(reference);
    });

    // Ouvrir modal depuis le bouton Contact de la page single-photo
    $(document).on('click', '#open-contact-modal', function(e) {
        e.preventDefault();
        
        // Récupérer la référence depuis l'attribut data ou le texte de la page
        var reference = $(this).data('reference') || $('.photo-reference').text().replace(/Référence\s*:\s*/i, '').trim();
        
        openModal();
        if (reference) fillReferenceField(reference);
    });

    // Fermer modal au clic sur le bouton fermer ou l'overlay
    $('.modal-close, .modal-overlay').on('click', function(e) {
        e.preventDefault();
        closeModal();
    });

    // Fermer modal avec la touche Échap
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && modal.is(':visible')) {
            closeModal();
        }
    });

    // ==========================================================================
    // FILTRES ET TRI DES PHOTOS
    // ==========================================================================
    var filterCategory = $('#filter-category');
    var filterFormat = $('#filter-format');
    var filterSort = $('#filter-sort');
    var photosGrid = $('.photos-grid');
    var loadMoreContainer = $('.load-more-container');
    var isLoading = false;

    /**
     * Récupère les valeurs actuelles des filtres
     * @returns {object} Objet contenant category, format et sort
     */
    function getCurrentFilters() {
        return {
            category: filterCategory.val() || 0,
            format: filterFormat.val() || 0,
            sort: filterSort.val() || 'date-desc'
        };
    }

    /**
     * Filtre et affiche les photos selon les critères sélectionnés
     * @param {boolean} resetOffset - Si true, réinitialise l'offset à 0
     */
    function filterPhotos(resetOffset) {
        if (isLoading) {
            return;
        }

        isLoading = true;
        var filters = getCurrentFilters();
        var offset = resetOffset ? 0 : (parseInt(photosGrid.data('loaded')) || 8);

        // Afficher un indicateur de chargement
        photosGrid.css('opacity', '0.5');

        $.ajax({
            url: motaphotoAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'motaphoto_filter_photos',
                nonce: motaphotoAjax.nonce,
                category: filters.category,
                format: filters.format,
                sort: filters.sort,
                offset: offset,
            },
            success: function(response) {
                if (response.success) {
                    // Remplacer ou ajouter les photos selon le contexte
                    if (resetOffset) {
                        photosGrid.html(response.data.html);
                        photosGrid.data('loaded', response.data.loaded);
                        photosGrid.data('total', response.data.total);
                    } else {
                        photosGrid.append(response.data.html);
                        photosGrid.data('loaded', response.data.loaded);
                    }

                    // Réinitialiser la lightbox avec les nouvelles photos
                    $(document).trigger('photosLoaded');

                    // Afficher/masquer le bouton "Charger plus"
                    if (response.data.has_more) {
                        loadMoreContainer.show();
                    } else {
                        loadMoreContainer.hide();
                    }
                } else {
                    photosGrid.html('<p class="no-photos">' + (response.data.message || 'Aucune photo trouvée.') + '</p>');
                    loadMoreContainer.hide();
                }
                photosGrid.css('opacity', '1');
                isLoading = false;
            },
            error: function() {
                photosGrid.css('opacity', '1');
                isLoading = false;
            }
        });
    }

    // Écouter les changements sur les selects de filtres
    filterCategory.on('change', function() {
        filterPhotos(true);
    });

    filterFormat.on('change', function() {
        filterPhotos(true);
    });

    filterSort.on('change', function() {
        filterPhotos(true);
    });

    // ==========================================================================
    // CHARGEMENT INFINI DES PHOTOS
    // ==========================================================================
    var loadMoreBtn = $('#load-more-photos');

    loadMoreBtn.on('click', function(e) {
        e.preventDefault();
        
        if (isLoading) {
            return;
        }

        isLoading = true;
        var $button = $(this);
        var currentOffset = parseInt(photosGrid.data('loaded')) || 8;
        var filters = getCurrentFilters();

        $button.text('Chargement...').prop('disabled', true);

        $.ajax({
            url: motaphotoAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'motaphoto_load_more_photos',
                nonce: motaphotoAjax.nonce,
                offset: currentOffset,
                category: filters.category,
                format: filters.format,
                sort: filters.sort,
            },
            success: function(response) {
                if (response.success) {
                    // Ajouter les nouvelles photos à la galerie
                    photosGrid.append(response.data.html);
                    
                    // Mettre à jour le compteur de photos chargées
                    photosGrid.data('loaded', response.data.loaded);
                    
                    // Réinitialiser la lightbox avec les nouvelles photos
                    $(document).trigger('photosLoaded');
                    
                    // Masquer le bouton si plus de photos à charger
                    if (!response.data.has_more) {
                        $button.parent('.load-more-container').fadeOut();
                    } else {
                        $button.text('Charger plus').prop('disabled', false);
                    }
                } else {
                    $button.text('Charger plus').prop('disabled', false);
                }
                isLoading = false;
            },
            error: function() {
                $button.text('Charger plus').prop('disabled', false);
                isLoading = false;
            }
        });
    });

    // ==========================================================================
    // NAVIGATION ENTRE LES PHOTOS (page single-photo)
    // ==========================================================================
    $(document).on('click', '#previous-photo, #next-photo', function(e) {
        e.preventDefault();
        var url = $(this).data('url');
        if (url && url !== '#') {
            window.location.href = url;
        }
    });
});
