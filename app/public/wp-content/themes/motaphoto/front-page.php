<?php
/**
 * The template for displaying the front page
 * 
 * @package Motaphoto
 */

get_header();
?>

<main id="primary" class="site-main front-page">
    <div class="container">
        
        <?php
        // WP Query pour récupérer les photos
        $photos_args = array(
            'post_type' => 'photo',
            'posts_per_page' => -1, // Afficher toutes les photos, ou mettre un nombre limité
            'orderby' => 'date',
            'order' => 'DESC',
        );
        
        $photos_query = new WP_Query($photos_args);
        
        if ($photos_query->have_posts()) :
            ?>
            <section class="photos-gallery">
                <div class="photos-grid">
                    <?php
                    while ($photos_query->have_posts()) :
                        $photos_query->the_post();
                        get_template_part('template-part/photo-block');
                    endwhile;
                    ?>
                </div>
            </section>
            <?php
            wp_reset_postdata();
        else :
            ?>
            <section class="no-photos">
                <p><?php esc_html_e('Aucune photo trouvée.', 'motaphoto'); ?></p>
            </section>
            <?php
        endif;
        ?>
        
    </div><!-- .container -->
</main><!-- #main -->

<?php
get_footer();
