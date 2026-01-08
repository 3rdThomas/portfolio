<?php

/**
 * The template for displaying single photo posts
 * 
 * @package Motaphoto
 */

get_header();
?>

<main id="primary" class="site-main single-photo">
    <?php
    while (have_posts()) :
        the_post();
    ?>
        <!-- Section principale : Photo sélectionnée et informations -->
        <section class="selected-photo-section">
            <!-- Colonne gauche : Informations de la photo -->
            <div class="photo-information">
                <h1 class="photo-title"><?php the_title(); ?></h1>
                <?php
                $photo_id = get_the_ID();

                // Référence de la photo (champ personnalisé)
                $reference = get_post_meta($photo_id, 'reference', true);
                if ($reference) {
                    echo '<p class="photo-reference">Référence : ' . esc_html($reference) . '</p>';
                }

                // Catégories de la photo (taxonomie 'categorie_photo')
                $categories = get_the_terms($photo_id, 'categorie_photo');
                if ($categories && !is_wp_error($categories)) {
                    $cats = array_map(function ($c) {
                        return esc_html($c->name);
                    }, $categories);
                    echo '<p class="photo-category">Catégorie : ' . implode(', ', $cats) . '</p>';
                }

                // Formats de la photo (taxonomie 'format_photo')
                $formats = get_the_terms($photo_id, 'format_photo');
                if ($formats && !is_wp_error($formats)) {
                    $fmts = array_map(function ($f) {
                        return esc_html($f->name);
                    }, $formats);
                    echo '<p class="photo-format">Format : ' . implode(', ', $fmts) . '</p>';
                }

                // Type de la photo (champ personnalisé)
                $type = get_post_meta($photo_id, 'type', true);
                if ($type) {
                    echo '<p class="photo-type">Type : ' . esc_html($type) . '</p>';
                }

                // Année de publication (extrait de la date de publication WordPress)
                $annee = get_the_date('Y');
                if ($annee) {
                    echo '<p class="photo-annee">Année : ' . esc_html($annee) . '</p>';
                }
                ?>

            </div>
            <!-- Colonne droite : Image de la photo -->
            <div class="selected-photo">
                <?php
                // Afficher l'image mise en avant de la photo
                if (has_post_thumbnail()) :
                    $photo_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                ?>
                    <div class="selected-photo-image">
                        <img src="<?php echo esc_url($photo_url); ?>" alt="<?php the_title_attribute(); ?>" />
                    </div>
                <?php endif; ?>
            </div>
        </section>
        
        <!-- Section contact et navigation -->
        <section class="contact-navigation-section">
            <div class="contact-navigation-container">
                <!-- Section contact : Bouton pour ouvrir le formulaire de contact -->
                <div class="contact-section">
                    <p class="contact-description">Cette photo vous intéresse ?</p>
                    <!-- Le data-reference sera utilisé par JavaScript pour préremplir le formulaire -->
                    <button type="button" class="contact-button" id="open-contact-modal" <?php if ($reference) : ?>data-reference="<?php echo esc_attr($reference); ?>" <?php endif; ?>>Contact</button>
                </div>
                
                <!-- Section navigation : Photos précédente et suivante -->
                <div class="navigation-section">
                    <?php
                    // Récupérer les photos adjacentes (avec bouclage)
                    $adjacent_photos = motaphoto_get_adjacent_photos($photo_id);
                    $previous_photo = $adjacent_photos['previous'];
                    $next_photo = $adjacent_photos['next'];

                    // URL de la photo précédente
                    if ($previous_photo) {
                        $previous_url = get_permalink($previous_photo->ID);
                    } else {
                        $previous_url = '#';
                    }

                    // URL et miniature de la photo suivante
                    if ($next_photo) {
                        $next_url = get_permalink($next_photo->ID);
                        // Essayer d'abord la taille personnalisée, sinon utiliser thumbnail
                        $next_thumbnail = get_the_post_thumbnail_url($next_photo->ID, 'motaphoto-nav-thumb');
                        if (! $next_thumbnail) {
                            $next_thumbnail = get_the_post_thumbnail_url($next_photo->ID, 'thumbnail');
                        }
                    } else {
                        $next_url = '#';
                        $next_thumbnail = '';
                    }
                    ?>
                    <div class="photo-navigation">

                        <?php if ($next_thumbnail && $next_photo) : ?>
                            <a href="<?php echo esc_url($next_url); ?>" class="next-photo-thumbnail" id="next-photo-link">
                                <img src="<?php echo esc_url($next_thumbnail); ?>" alt="<?php echo esc_attr(get_the_title($next_photo->ID)); ?>" width="81" height="71" />
                            </a>
                        <?php endif; ?>
                        <div class="photo-arrows">
                            <button type="button" class="navigation-button nav-arrow" id="previous-photo" data-url="<?php echo esc_url($previous_url); ?>">
                                <span>←</span>
                            </button>
                            <button type="button" class="navigation-button nav-arrow" id="next-photo" data-url="<?php echo esc_url($next_url); ?>">
                                <span>→</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Section photos similaires : Photos de la même catégorie -->
        <section class="related-photos-section">
            <?php
            // Récupérer les catégories de la photo actuelle
            $current_categories = get_the_terms($photo_id, 'categorie_photo');

            if ($current_categories && !is_wp_error($current_categories)) {
                // Extraire les IDs des catégories pour la requête
                $category_ids = array_map(function ($term) {
                    return $term->term_id;
                }, $current_categories);

                // Requête pour récupérer 2 photos de la même catégorie (sauf la photo actuelle)
                $related_args = array(
                    'post_type' => 'photo',
                    'posts_per_page' => 2,
                    'post__not_in' => array($photo_id), // Exclure la photo actuelle
                    'orderby' => 'date',
                    'order' => 'DESC',
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'categorie_photo',
                            'field' => 'term_id',
                            'terms' => $category_ids,
                        ),
                    ),
                );

                $related_query = new WP_Query($related_args);

                // Afficher la section seulement s'il y a des photos similaires
                if ($related_query->have_posts()) :
            ?>
                    <div class="related-photos-container">
                        <h2 class="related-photos-title">VOUS AIMEREZ AUSSI</h2>
                        <div class="related-photos-grid">
                            <?php
                            // Afficher chaque photo similaire
                            while ($related_query->have_posts()) :
                                $related_query->the_post();
                                get_template_part('template-part/photo-block');
                            endwhile;
                            ?>
                        </div>
                    </div>
            <?php
                endif;

                // Réinitialiser les données de la requête WordPress
                wp_reset_postdata();
            }
            ?>
        </section>
    <?php endwhile; ?>
</main><!-- #main -->

<?php
get_footer();
?>