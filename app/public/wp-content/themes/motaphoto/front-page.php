<?php
/**
 * The template for displaying the front page
 * 
 * @package Motaphoto
 */

get_header();

// Récupérer les 8 premières photos pour l'affichage initial
$photos_query = new WP_Query(array(
    'post_type' => 'photo',
    'posts_per_page' => 8,
    'orderby' => 'date',
    'order' => 'DESC',
));

// Compter le total de photos publiées pour le bouton "Charger plus"
$total_photos = wp_count_posts('photo')->publish;
?>

<main id="primary" class="site-main front-page">
    <div class="container">
        
        <!-- Section des filtres et du tri -->
        <section class="photos-filters">
            <div class="filters-container">
                
                <!-- Filtre par catégories -->
                <!-- Les catégories sont chargées dynamiquement depuis la taxonomie 'categorie_photo' -->
                <!-- Toute nouvelle catégorie ajoutée dans WordPress apparaîtra automatiquement ici -->
                <div class="filter-group">
                    <label for="filter-category" class="screen-reader-text"><?php esc_html_e('Catégories', 'motaphoto'); ?></label>
                    <select id="filter-category" class="filter-select">
                        <option value=""><?php esc_html_e('CATÉGORIES', 'motaphoto'); ?></option>
                        <?php
                        // Récupérer dynamiquement toutes les catégories de photos depuis la taxonomie
                        // hide_empty = true : n'affiche que les catégories qui ont au moins une photo
                        $categories = get_terms(array('taxonomy' => 'categorie_photo', 'hide_empty' => true));
                        if (!is_wp_error($categories) && $categories) {
                            foreach ($categories as $cat) {
                                echo '<option value="' . esc_attr($cat->term_id) . '">' . esc_html($cat->name) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <!-- Filtre par formats -->
                <!-- Les formats sont chargés dynamiquement depuis la taxonomie 'format_photo' -->
                <!-- Tout nouveau format ajouté dans WordPress apparaîtra automatiquement ici -->
                <div class="filter-group">
                    <label for="filter-format" class="screen-reader-text"><?php esc_html_e('Formats', 'motaphoto'); ?></label>
                    <select id="filter-format" class="filter-select">
                        <option value=""><?php esc_html_e('FORMATS', 'motaphoto'); ?></option>
                        <?php
                        // Récupérer dynamiquement tous les formats de photos depuis la taxonomie
                        // hide_empty = true : n'affiche que les formats qui ont au moins une photo
                        $formats = get_terms(array('taxonomy' => 'format_photo', 'hide_empty' => true));
                        if (!is_wp_error($formats) && $formats) {
                            foreach ($formats as $fmt) {
                                echo '<option value="' . esc_attr($fmt->term_id) . '">' . esc_html($fmt->name) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <!-- Tri par date -->
                <div class="filter-group">
                    <label for="filter-sort" class="screen-reader-text"><?php esc_html_e('Trier par', 'motaphoto'); ?></label>
                    <select id="filter-sort" class="filter-select">
                        <option value="date-desc"><?php esc_html_e('TRIER PAR', 'motaphoto'); ?></option>
                        <option value="date-desc"><?php esc_html_e('Date (plus récentes)', 'motaphoto'); ?></option>
                        <option value="date-asc"><?php esc_html_e('Date (plus anciennes)', 'motaphoto'); ?></option>
                    </select>
                </div>
            </div>
        </section>
        
        <!-- Section de la galerie de photos -->
        <?php if ($photos_query->have_posts()) : ?>
            <section class="photos-gallery">
                <div class="photos-grid" data-loaded="8" data-total="<?php echo esc_attr($total_photos); ?>">
                    <?php 
                    // Boucle pour afficher chaque photo
                    while ($photos_query->have_posts()) : $photos_query->the_post(); 
                        get_template_part('template-part/photo-block');
                    endwhile; 
                    ?>
                </div>
                
                <!-- Bouton "Charger plus" si plus de 8 photos -->
                <?php if ($total_photos > 8) : ?>
                    <div class="load-more-container">
                        <button id="load-more-photos" class="btn-load-more">Charger plus</button>
                    </div>
                <?php endif; ?>
            </section>
        <?php else : ?>
            <!-- Message si aucune photo trouvée -->
            <section class="no-photos">
                <p><?php esc_html_e('Aucune photo trouvée.', 'motaphoto'); ?></p>
            </section>
        <?php endif; ?>
        
    </div>
</main>

<?php
// Réinitialiser les données de la requête WordPress
wp_reset_postdata();
get_footer();
