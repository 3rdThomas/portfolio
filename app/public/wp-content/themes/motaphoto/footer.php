<?php

/**
 * The template for displaying the footer
 * 
 * @package Motaphoto
 */
?>

<footer id="colophon" class="site-footer">
    <div class="footer-separator"></div>
    <div class="footer-content">
        <div class="footer-bottom">
            <nav class="footer-navigation">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer',
                        'menu_id'        => 'footer-menu',
                        'menu_class'     => 'footer-menu-list',
                        'container'      => false,
                        'fallback_cb'    => false,
                    )
                );
                ?>
            </nav>
            <div class="footer-copyright">
                <span>TOUS DROITS RÉSERVÉS</span>
            </div>
        </div>
    </div><!-- .footer-content -->
</footer><!-- #colophon -->

</div><!-- #page -->

<!-- Lightbox -->
<div id="lightbox" class="lightbox">
    <div class="lightbox-overlay"></div>
    <div class="lightbox-content">
        <button class="lightbox-close" aria-label="Fermer">×</button>
        <div class="lightbox-image-wrapper">
            <div class="lightbox-image-row">
                <div class="lightbox-nav-placeholder lightbox-nav-placeholder-left"></div>
                <button class="lightbox-prev" aria-label="Photo précédente">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icones/arrow-left.svg'); ?>" alt="Précédente" class="lightbox-nav-arrow">
                    <span class="lightbox-nav-text">Précédente</span>
                </button>
                <div class="lightbox-image-container">
                    <img class="lightbox-image" src="" alt="">
                </div>
                <button class="lightbox-next" aria-label="Photo suivante">
                    <span class="lightbox-nav-text">Suivante</span>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icones/arrow-right.svg'); ?>" alt="Suivante" class="lightbox-nav-arrow">
                </button>
                <div class="lightbox-nav-placeholder lightbox-nav-placeholder-right"></div>
            </div>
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
// Importe la modale de contact
get_template_part('template-part/modal-contact');
?>
<?php wp_footer(); ?>

</body>

</html>