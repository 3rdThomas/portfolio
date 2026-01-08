<?php

/**
 * The template for displaying the footer
 * 
 * @package Motaphoto
 */
?>

<!-- Footer du site -->
<footer id="colophon" class="site-footer">
    <div class="footer-separator"></div>
    <div class="footer-content">
        <div class="footer-bottom">
            <!-- Menu de navigation du footer -->
            <nav class="footer-navigation">
                <?php
                // Afficher le menu footer (emplacement 'footer')
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer',
                        'menu_id'        => 'footer-menu',
                        'menu_class'     => 'footer-menu-list',
                        'container'      => false, // Pas de conteneur HTML
                        'fallback_cb'    => false, // Ne pas afficher de menu par défaut
                    )
                );
                ?>
            </nav>
            <!-- Copyright -->
            <div class="footer-copyright">
                <span>TOUS DROITS RÉSERVÉS</span>
            </div>
        </div>
    </div><!-- .footer-content -->
</footer><!-- #colophon -->

</div><!-- #page -->

<!-- Lightbox : Affichage des photos en plein écran -->
<!-- Les données sont injectées dynamiquement par JavaScript depuis les attributs data des photos -->
<div id="lightbox" class="lightbox">
    <!-- Overlay sombre en arrière-plan -->
    <div class="lightbox-overlay"></div>
    <div class="lightbox-content">
        <!-- Bouton de fermeture -->
        <button class="lightbox-close" aria-label="Fermer">×</button>
        <div class="lightbox-image-wrapper">
            <div class="lightbox-image-row">
                <!-- Placeholders pour maintenir le centrage quand les boutons sont masqués -->
                <div class="lightbox-nav-placeholder lightbox-nav-placeholder-left"></div>
                
                <!-- Bouton photo précédente -->
                <button class="lightbox-prev" aria-label="Photo précédente">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icones/arrow-left.svg'); ?>" alt="Précédente" class="lightbox-nav-arrow">
                    <span class="lightbox-nav-text">Précédente</span>
                </button>
                
                <!-- Conteneur de l'image -->
                <div class="lightbox-image-container">
                    <img class="lightbox-image" src="" alt="">
                </div>
                
                <!-- Bouton photo suivante -->
                <button class="lightbox-next" aria-label="Photo suivante">
                    <span class="lightbox-nav-text">Suivante</span>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icones/arrow-right.svg'); ?>" alt="Suivante" class="lightbox-nav-arrow">
                </button>
                
                <!-- Placeholders pour maintenir le centrage quand les boutons sont masqués -->
                <div class="lightbox-nav-placeholder lightbox-nav-placeholder-right"></div>
            </div>
            
            <!-- Informations de la photo (référence et catégorie) -->
            <div class="lightbox-info">
                <div class="lightbox-reference">
                    <span class="lightbox-value"></span>
                </div>
                <div class="lightbox-category">
                    <span class="lightbox-value"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Importe la modale de contact (formulaire Contact Form 7)
get_template_part('template-part/modal-contact');
?>

<?php wp_footer(); ?>

</body>

</html>