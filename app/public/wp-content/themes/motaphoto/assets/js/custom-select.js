/**
 * Custom Select Dropdown
 * 
 * Remplace les selects natifs par des dropdowns personnalisés avec :
 * - Style personnalisé (fond sombre, option sélectionnée en bleu)
 * - Checkmark sur l'option sélectionnée
 * - Fermeture automatique au clic en dehors
 * - Support des événements de changement du select natif
 * - Réinitialisation après chargement AJAX
 */

(function($) {
    'use strict';

    /**
     * Crée un dropdown personnalisé à partir d'un select natif
     * @param {jQuery} $select - L'élément select à remplacer
     */
    function createCustomSelect($select) {
        var selectId = $select.attr('id');
        var selectName = $select.attr('name') || selectId;
        var selectedValue = $select.val();
        var selectedText = $select.find('option:selected').text();
        
        // Créer la structure HTML du dropdown personnalisé
        var $customSelect = $('<div class="custom-select-wrapper"></div>');
        var $customSelectButton = $('<button type="button" class="custom-select-button" aria-haspopup="listbox" aria-expanded="false">' + 
            '<span class="custom-select-text">' + selectedText + '</span>' +
            '</button>');
        var $customSelectOptions = $('<ul class="custom-select-options" role="listbox"></ul>');
        
        // Créer les options à partir du select natif
        $select.find('option').each(function() {
            var $option = $(this);
            var value = $option.val();
            var text = $option.text();
            var isSelected = $option.prop('selected');
            
            var $li = $('<li class="custom-select-option" role="option" data-value="' + value + '">' +
                (isSelected ? '<span class="custom-select-checkmark">✓</span>' : '') +
                '<span class="custom-select-option-text">' + text + '</span>' +
                '</li>');
            
            if (isSelected) {
                $li.addClass('selected');
            }
            
            $customSelectOptions.append($li);
        });
        
        $customSelect.append($customSelectButton);
        $customSelect.append($customSelectOptions);
        
        // Cacher le select natif mais le garder pour la soumission du formulaire
        $select.hide().after($customSelect);
        
        // Gérer le clic sur le bouton pour ouvrir/fermer le dropdown
        $customSelectButton.on('click', function(e) {
            e.stopPropagation();
            var isOpen = $customSelect.hasClass('open');
            
            // Fermer tous les autres dropdowns ouverts
            $('.custom-select-wrapper').removeClass('open');
            $('.custom-select-button').attr('aria-expanded', 'false');
            
            if (!isOpen) {
                $customSelect.addClass('open');
                $customSelectButton.attr('aria-expanded', 'true');
            }
        });
        
        // Gérer le clic sur une option
        $customSelectOptions.on('click', '.custom-select-option', function(e) {
            e.stopPropagation();
            var $option = $(this);
            var value = $option.data('value');
            var text = $option.find('.custom-select-option-text').text();
            
            // Mettre à jour le select natif (nécessaire pour la soumission du formulaire et les événements)
            $select.val(value).trigger('change');
            
            // Mettre à jour l'affichage du dropdown personnalisé
            $customSelectOptions.find('.custom-select-option').removeClass('selected').find('.custom-select-checkmark').remove();
            $option.addClass('selected').prepend('<span class="custom-select-checkmark">✓</span>');
            $customSelectButton.find('.custom-select-text').text(text);
            
            // Fermer le dropdown
            $customSelect.removeClass('open');
            $customSelectButton.attr('aria-expanded', 'false');
        });
        
        // Fermer le dropdown au clic en dehors
        $(document).on('click', function(e) {
            if (!$customSelect.is(e.target) && $customSelect.has(e.target).length === 0) {
                $customSelect.removeClass('open');
                $customSelectButton.attr('aria-expanded', 'false');
            }
        });
    }

    // ==========================================================================
    // INITIALISATION
    // ==========================================================================
    $(document).ready(function() {
        // Initialiser tous les selects au chargement de la page
        $('.filter-select').each(function() {
            createCustomSelect($(this));
        });
        
        // Réinitialiser après un chargement Ajax
        // Événement personnalisé déclenché par scripts.js après un chargement AJAX
        $(document).on('photosLoaded', function() {
            $('.filter-select').each(function() {
                // Ne créer le dropdown que s'il n'existe pas déjà
                if (!$(this).next('.custom-select-wrapper').length) {
                    createCustomSelect($(this));
                }
            });
        });
    });

})(jQuery);
