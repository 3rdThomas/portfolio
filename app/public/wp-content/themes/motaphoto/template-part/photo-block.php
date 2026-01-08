<?php
/**
 * Template part for displaying a photo block
 * 
 * Utilisé pour afficher une photo dans :
 * - La galerie de la page d'accueil
 * - La section "Vous aimerez aussi" de la page single-photo
 * 
 * @package Motaphoto
 */

// Récupérer les données de la photo actuelle
$photo_id = get_the_ID();
$photo_title = get_the_title();
$photo_url = get_permalink();
$photo_image = get_the_post_thumbnail_url($photo_id, 'motaphoto-thumbnail');
$photo_reference = get_post_meta($photo_id, 'reference', true);
$photo_categories = get_the_terms($photo_id, 'categorie_photo');
$photo_formats = get_the_terms($photo_id, 'format_photo');
?>

<article class="photo-block" data-photo-id="<?php echo esc_attr($photo_id); ?>">
    <!-- Lien vers la page de détail de la photo -->
    <a href="<?php echo esc_url($photo_url); ?>" class="photo-block-link">
        <?php if ($photo_image) : ?>
            <div class="photo-block-image">
                <!-- Image de la photo (thumbnail) -->
                <img 
                    src="<?php echo esc_url($photo_image); ?>" 
                    alt="<?php echo esc_attr($photo_title); ?>"
                    loading="lazy"
                >
                
                <!-- Overlay affiché au survol (desktop uniquement) -->
                <div class="photo-block-overlay">
                    <!-- Icône plein écran : Ouvre la lightbox -->
                    <!-- Les attributs data sont utilisés par lightbox.js pour charger la photo -->
                    <div class="photo-block-icon photo-block-icon-fullscreen" 
                         data-photo-id="<?php echo esc_attr($photo_id); ?>"
                         data-photo-url="<?php echo esc_url(get_the_post_thumbnail_url($photo_id, 'full')); ?>"
                         data-photo-title="<?php echo esc_attr($photo_title); ?>"
                         data-photo-reference="<?php echo esc_attr($photo_reference); ?>"
                         data-photo-category="<?php echo esc_attr($photo_categories && !is_wp_error($photo_categories) ? implode(', ', array_map(function($term) { return $term->name; }, $photo_categories)) : ''); ?>">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/icones/Icon_fullscreen.svg'); ?>" alt="Fullscreen" />
                    </div>
                    
                    <!-- Icône œil : Lien vers la page de détail (décoratif) -->
                    <div class="photo-block-icon photo-block-icon-view">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/icones/Icon_eye.svg'); ?>" alt="View" />
                    </div>
                    
                    <!-- Informations de la photo (référence et catégorie) -->
                    <div class="photo-block-info">
                        <?php if ($photo_reference) : ?>
                            <div class="photo-block-reference"><?php echo esc_html($photo_reference); ?></div>
                        <?php endif; ?>
                        <?php if ($photo_categories && !is_wp_error($photo_categories)) : ?>
                            <div class="photo-block-category">
                                <?php
                                // Afficher toutes les catégories séparées par des virgules
                                $category_names = array_map(function($term) {
                                    return esc_html($term->name);
                                }, $photo_categories);
                                echo implode(', ', $category_names);
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </a>
</article>
