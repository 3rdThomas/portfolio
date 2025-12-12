<?php
/**
 * Template part for displaying a photo block
 * 
 * @package Motaphoto
 */

// Récupérer les données de la photo
$photo_id = get_the_ID();
$photo_title = get_the_title();
$photo_url = get_permalink();
$photo_image = get_the_post_thumbnail_url($photo_id, 'motaphoto-thumbnail');
$photo_reference = get_post_meta($photo_id, 'reference', true);
$photo_categories = get_the_terms($photo_id, 'categorie_photo');
$photo_formats = get_the_terms($photo_id, 'format_photo');
?>

<article class="photo-block" data-photo-id="<?php echo esc_attr($photo_id); ?>">
    <a href="<?php echo esc_url($photo_url); ?>" class="photo-block-link">
        <?php if ($photo_image) : ?>
            <div class="photo-block-image">
                <img 
                    src="<?php echo esc_url($photo_image); ?>" 
                    alt="<?php echo esc_attr($photo_title); ?>"
                    loading="lazy"
                >
            </div>
        <?php endif; ?>
        
        
    </a>
</article>
