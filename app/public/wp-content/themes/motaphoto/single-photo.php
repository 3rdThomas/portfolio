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
    while ( have_posts() ) :
        the_post();
        
        // Récupérer les données de la photo
        $photo_id = get_the_ID();
        $photo_title = get_the_title();
        $photo_image = get_the_post_thumbnail_url($photo_id, 'full');
        $photo_type = get_post_meta($photo_id, 'type', true);
        $photo_reference = get_post_meta($photo_id, 'reference', true);
        $photo_categories = get_the_terms($photo_id, 'categorie_photo');
        $photo_formats = get_the_terms($photo_id, 'format_photo');
        $photo_date = get_the_date('Y');
        
        // Navigation entre photos
        $prev_photo = get_previous_post();
        $next_photo = get_next_post();
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('photo-single'); ?>>
            
            <!-- Zone de contenu principal -->
            <div class="photo-content">
                <div class="photo-image-container">
                    <?php if ($photo_image) : ?>
                        <img 
                            src="<?php echo esc_url($photo_image); ?>" 
                            alt="<?php echo esc_attr($photo_title); ?>"
                            class="photo-main-image"
                        >
                    <?php endif; ?>
                </div>
                
                <div class="photo-info">
                    <div class="photo-header">
                        <h1 class="photo-title"><?php echo esc_html($photo_title); ?></h1>
                        
                        <div class="photo-meta">
                            <?php if ($photo_reference) : ?>
                                <p class="photo-reference">Référence : <?php echo esc_html($photo_reference); ?></p>
                            <?php endif; ?>
                            
                            <?php if ($photo_categories && !is_wp_error($photo_categories)) : ?>
                                <p class="photo-category">
                                    Catégorie : 
                                    <?php 
                                    $category_names = array_map(function($term) {
                                        return '<a href="' . esc_url(get_term_link($term)) . '">' . esc_html($term->name) . '</a>';
                                    }, $photo_categories);
                                    echo implode(', ', $category_names);
                                    ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if ($photo_formats && !is_wp_error($photo_formats)) : ?>
                                <p class="photo-format">
                                    Format : 
                                    <?php 
                                    $format_names = array_map(function($term) {
                                        return '<a href="' . esc_url(get_term_link($term)) . '">' . esc_html($term->name) . '</a>';
                                    }, $photo_formats);
                                    echo implode(', ', $format_names);
                                    ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if ($photo_type) : ?>
                                <p class="photo-type">Type : <?php echo esc_html($photo_type); ?></p>
                            <?php endif; ?>
                            
                            <?php if ($photo_date) : ?>
                                <p class="photo-date">Année : <?php echo esc_html($photo_date); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="photo-actions">
                        <button 
                            class="btn-contact" 
                            data-reference="<?php echo esc_attr($photo_reference); ?>"
                            aria-label="Contacter pour cette photo"
                        >
                            Contact
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Navigation entre photos -->
            <nav class="photo-navigation">
                <?php if ($prev_photo) : ?>
                    <a href="<?php echo esc_url(get_permalink($prev_photo->ID)); ?>" class="photo-nav-link photo-nav-prev">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="screen-reader-text">Photo précédente</span>
                    </a>
                <?php endif; ?>
                
                <?php if ($next_photo) : ?>
                    <a href="<?php echo esc_url(get_permalink($next_photo->ID)); ?>" class="photo-nav-link photo-nav-next">
                        <span class="screen-reader-text">Photo suivante</span>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                <?php endif; ?>
            </nav>
            
        </article>
        
        <!-- Zone photos apparentées -->
        <?php
        // Récupérer les photos de la même catégorie
        if ($photo_categories && !is_wp_error($photo_categories)) {
            $category_ids = array_map(function($term) {
                return $term->term_id;
            }, $photo_categories);
            
            $related_args = array(
                'post_type' => 'photo',
                'posts_per_page' => 2,
                'post__not_in' => array($photo_id),
                'tax_query' => array(
                    array(
                        'taxonomy' => 'categorie_photo',
                        'field' => 'term_id',
                        'terms' => $category_ids,
                    ),
                ),
                'orderby' => 'date',
                'order' => 'DESC',
            );
            
            $related_query = new WP_Query($related_args);
            
            if ($related_query->have_posts()) :
                ?>
                <section class="related-photos">
                    <h2 class="related-photos-title">Vous aimerez aussi</h2>
                    <div class="related-photos-grid">
                        <?php
                        while ($related_query->have_posts()) :
                            $related_query->the_post();
                            get_template_part('template-part/photo-block');
                        endwhile;
                        ?>
                    </div>
                </section>
                <?php
                wp_reset_postdata();
            endif;
        }
        ?>

    <?php endwhile; ?>
</main><!-- #main -->

<?php
get_footer();
?>
