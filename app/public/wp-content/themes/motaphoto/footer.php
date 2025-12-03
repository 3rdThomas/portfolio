<?php
/**
 * The template for displaying the footer
 * 
 * @package Motaphoto
 */
?>

    <footer id="colophon" class="site-footer">
        <div class="footer-content">
            <div class="footer-separator"></div>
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

<?php wp_footer(); ?>

</body>
</html>
