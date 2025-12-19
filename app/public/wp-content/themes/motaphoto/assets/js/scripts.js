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

    // Fonction pour préremplir le champ référence
    function fillReferenceField(reference) {
        if (!reference) return;
        
        setTimeout(function() {
            var refField = $('#contact-modal input[name="your-subject"]');
            if (refField.length > 0) {
                refField.val(reference).trigger('change');
            }
        }, 300);
    }

    // Ouvrir modale et préremplir le champ référence depuis le bouton Contact de la photo
    $(document).on('click', '.btn-contact', function(e) {
        e.preventDefault();
        var reference = $(this).data('reference');
        openModal();
        if (reference) fillReferenceField(reference);
    });

    // Ouvrir modale depuis le bouton Contact de la page single-photo
    $(document).on('click', '#open-contact-modal', function(e) {
        e.preventDefault();
        
        var reference = $(this).data('reference') || $('.photo-reference').text().replace(/Référence\s*:\s*/i, '').trim();
        
        openModal();
        if (reference) fillReferenceField(reference);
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

    // FILTRES ET TRI
    var filterCategory = $('#filter-category');
    var filterFormat = $('#filter-format');
    var filterSort = $('#filter-sort');
    var photosGrid = $('.photos-grid');
    var loadMoreContainer = $('.load-more-container');
    var isLoading = false;

    function getCurrentFilters() {
        return {
            category: filterCategory.val() || 0,
            format: filterFormat.val() || 0,
            sort: filterSort.val() || 'date-desc'
        };
    }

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
                    // Remplacer ou ajouter les photos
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

                    // Gérer le bouton "Charger plus"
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
                console.error('Erreur AJAX lors du filtrage');
                isLoading = false;
            }
        });
    }

    // Écouter les changements sur les selects
    filterCategory.on('change', function() {
        filterPhotos(true);
    });

    filterFormat.on('change', function() {
        filterPhotos(true);
    });

    filterSort.on('change', function() {
        filterPhotos(true);
    });

    // CHARGER PLUS DE PHOTOS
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
                    // Ajouter les nouvelles photos
                    photosGrid.append(response.data.html);
                    
                    // Mettre à jour le compteur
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
                    console.error('Erreur:', response.data.message);
                }
                isLoading = false;
            },
            error: function() {
                $button.text('Charger plus').prop('disabled', false);
                console.error('Erreur AJAX');
                isLoading = false;
            }
        });
    });

    // Navigation entre les photos
    $(document).on('click', '#previous-photo, #next-photo', function(e) {
        e.preventDefault();
        var url = $(this).data('url');
        if (url && url !== '#') {
            window.location.href = url;
        }
    });

    console.log('All scripts initialized');
});
