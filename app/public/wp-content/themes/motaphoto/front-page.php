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
        
        <!-- Filtres et Tri -->
        <section class="photos-filters">
            <div class="filters-container">
                <div class="filter-group">
                    <label for="filter-category" class="screen-reader-text"><?php esc_html_e('Catégories', 'motaphoto'); ?></label>
                    <select id="filter-category" class="filter-select">
                        <option value=""><?php esc_html_e('CATÉGORIES', 'motaphoto'); ?></option>
                        <?php
                        $categories = get_terms(array(
                            'taxonomy' => 'categorie_photo',
                            'hide_empty' => true,
                        ));
                        if (!is_wp_error($categories) && !empty($categories)) {
                            foreach ($categories as $category) {
                                echo '<option value="' . esc_attr($category->term_id) . '">' . esc_html($category->name) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="filter-format" class="screen-reader-text"><?php esc_html_e('Formats', 'motaphoto'); ?></label>
                    <select id="filter-format" class="filter-select">
                        <option value=""><?php esc_html_e('FORMATS', 'motaphoto'); ?></option>
                        <?php
                        $formats = get_terms(array(
                            'taxonomy' => 'format_photo',
                            'hide_empty' => true,
                        ));
                        if (!is_wp_error($formats) && !empty($formats)) {
                            foreach ($formats as $format) {
                                echo '<option value="' . esc_attr($format->term_id) . '">' . esc_html($format->name) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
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
        
        <?php
        // WP Query pour récupérer les 8 premières photos
        $photos_args = array(
            'post_type' => 'photo',
            'posts_per_page' => 8,
            'orderby' => 'date',
            'order' => 'DESC',
        );
        
        $photos_query = new WP_Query($photos_args);
        
        // Compter le total de photos pour savoir s'il y en a plus à charger
        $total_photos = wp_count_posts('photo')->publish;
        $has_more = $total_photos > 8;
        
        if ($photos_query->have_posts()) :
            ?>
            <section class="photos-gallery">
                <div class="photos-grid" data-loaded="8" data-total="<?php echo esc_attr($total_photos); ?>">
                    <?php
                    while ($photos_query->have_posts()) :
                        $photos_query->the_post();
                        get_template_part('template-part/photo-block');
                    endwhile;
                    ?>
                </div>
                
                <?php if ($has_more) : ?>
                    <div class="load-more-container">
                        <button id="load-more-photos" class="btn-load-more">
                            Charger plus
                        </button>
                    </div>
                <?php endif; ?>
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
