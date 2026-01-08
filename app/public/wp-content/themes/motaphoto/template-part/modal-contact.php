<?php
/**
 * Modale de contact
 * 
 * Affiche un formulaire de contact (Contact Form 7) dans une modale
 * La modale est ouverte via JavaScript depuis :
 * - Les liens de navigation contenant "contact"
 * - Le bouton Contact de la page single-photo
 * - Les boutons Contact de la galerie
 * 
 * Le champ référence peut être prérempli via JavaScript si une référence est fournie
 * 
 * @package Motaphoto
 */
?>

<!-- Modale de contact (masquée par défaut, affichée via JavaScript) -->
<div id="contact-modal" class="modal-contact" style="display: none;">
    <!-- Overlay sombre en arrière-plan -->
    <div class="modal-overlay"></div>
    
    <!-- Contenu de la modale -->
    <div class="modal-content">
        <!-- Bouton de fermeture (masqué par CSS, fermeture via overlay) -->
        <button class="modal-close" aria-label="Fermer la modale">
            <span>&times;</span>
        </button>
        
        <!-- En-tête avec logo/image -->
        <div class="modal-header">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/contact-header.png'); ?>" alt="Contact">
        </div>
        
        <!-- Corps de la modale : Formulaire Contact Form 7 -->
        <div class="modal-body">
            <?php
            // Afficher le formulaire Contact Form 7
            // L'ID du formulaire doit correspondre à celui créé dans WordPress
            echo do_shortcode('[contact-form-7 id="2896352" title="Contact"]');
            ?>
        </div>
    </div>
</div>
