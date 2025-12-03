<?php

/**
 * Modale de contact
 * 
 * @package Motaphoto
 */
?>

<div id="contact-modal" class="modal-contact" style="display: none;">
    <div class="modal-overlay"></div>
    <div class="modal-content">
        <button class="modal-close" aria-label="Fermer la modale">
            <span>&times;</span>
        </button>
        <div class="modal-header">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/contact-header.png'); ?>" alt="Contact">
        </div>
        <div class="modal-body">
            <?php
            echo do_shortcode('[contact-form-7 id="2896352" title="Contact"]');
            ?>
        </div>
    </div>
</div>