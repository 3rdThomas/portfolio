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
        <section class="selected-photo-section">
            <div class="photo-information">
                <h1 class="photo-title"><?php the_title(); ?></h1>
                <?php
                $photo_id = get_the_ID();

                // Reference
                $reference = get_post_meta($photo_id, 'reference', true);
                if ($reference) {
                    echo '<p class="photo-reference">Référence : ' . esc_html($reference) . '</p>';
                }

                // Catégories
                $categories = get_the_terms($photo_id, 'categorie_photo');
                if ($categories && !is_wp_error($categories)) {
                    $cats = array_map(function ($c) {
                        return esc_html($c->name);
                    }, $categories);
                    echo '<p class="photo-category">Catégorie : ' . implode(', ', $cats) . '</p>';
                }

                // Formats
                $formats = get_the_terms($photo_id, 'format_photo');
                if ($formats && !is_wp_error($formats)) {
                    $fmts = array_map(function ($f) {
                        return esc_html($f->name);
                    }, $formats);
                    echo '<p class="photo-format">Format : ' . implode(', ', $fmts) . '</p>';
                }

                // Type
                $type = get_post_meta($photo_id, 'type', true);
                if ($type) {
                    echo '<p class="photo-type">Type : ' . esc_html($type) . '</p>';
                }

                // Année (depuis la date de publication)
                $annee = get_the_date('Y');
                if ($annee) {
                    echo '<p class="photo-annee">Année : ' . esc_html($annee) . '</p>';
                }
                ?>

            </div>
            <div class="selected-photo">
                <?php
                if (has_post_thumbnail()) :
                    $photo_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                ?>
                    <div class="selected-photo-image">
                        <img src="<?php echo esc_url($photo_url); ?>" alt="<?php the_title_attribute(); ?>" />
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <section class="contact-navigation-section">
            <div class="contact-section">
                <p class="contact-description">Cette photo vous intéresse ?</p>
                <button type="button" class="contact-button" id="open-contact-modal" <?php if ($reference) : ?>data-reference="<?php echo esc_attr($reference); ?>"<?php endif; ?>>Contact</button>
            </div>
            <div class="navigation-section">
                <?php
                $adjacent_photos = motaphoto_get_adjacent_photos( $photo_id );
                $previous_photo = $adjacent_photos['previous'];
                $next_photo = $adjacent_photos['next'];
                
                if ( $previous_photo ) {
                    $previous_url = get_permalink( $previous_photo->ID );
                } else {
                    $previous_url = '#';
                }
                
                if ( $next_photo ) {
                    $next_url = get_permalink( $next_photo->ID );
                    $next_thumbnail = get_the_post_thumbnail_url( $next_photo->ID, 'motaphoto-nav-thumb' );
                    if ( ! $next_thumbnail ) {
                        $next_thumbnail = get_the_post_thumbnail_url( $next_photo->ID, 'thumbnail' );
                    }
                } else {
                    $next_url = '#';
                    $next_thumbnail = '';
                }
                ?>
                <div class="photo-navigation">
                    
                    <?php if ( $next_thumbnail && $next_photo ) : ?>
                        <a href="<?php echo esc_url( $next_url ); ?>" class="next-photo-thumbnail" id="next-photo-link">
                            <img src="<?php echo esc_url( $next_thumbnail ); ?>" alt="<?php echo esc_attr( get_the_title( $next_photo->ID ) ); ?>" width="81" height="71" />
                        </a>
                    <?php endif; ?>
                    <div class="photo-arrows">
                        <button type="button" class="navigation-button nav-arrow" id="previous-photo" data-url="<?php echo esc_url( $previous_url ); ?>">
                            <span>←</span>
                        </button>
                        <button type="button" class="navigation-button nav-arrow" id="next-photo" data-url="<?php echo esc_url( $next_url ); ?>">
                            <span>→</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>
        <section class="contact-navigation-section">
            
        </section>
    <?php endwhile; ?>
</main><!-- #main -->

<?php
get_footer();
?>