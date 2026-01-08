<?php
/**
 * Motaphoto Theme Functions
 * 
 * @package Motaphoto
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Define theme constants
define( 'MOTAPHOTO_VERSION', '1.0.0' );

/**
 * Theme Setup
 */
function motaphoto_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails
    add_theme_support( 'post-thumbnails' );

    // Custom image sizes
    add_image_size( 'motaphoto-hero', 1920, 1080, true );
    add_image_size( 'motaphoto-thumbnail', 564, 495, true );
    add_image_size( 'motaphoto-large', 1200, 800, true );
    add_image_size( 'motaphoto-nav-thumb', 81, 71, true ); // Miniature navigation

    // Register navigation menus
    register_nav_menus(
        array(
            'primary' => __( 'Menu Principal', 'motaphoto' ),
            'footer'  => __( 'Menu Footer', 'motaphoto' ),
        )
    );

    // Switch default core markup to output valid HTML5
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    // Add support for custom logo
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 100,
            'width'       => 200,
            'flex-height' => true,
            'flex-width'  => true,
        )
    );

    // Add support for custom background
    add_theme_support(
        'custom-background',
        array(
            'default-color' => 'ffffff',
        )
    );

    // Add support for responsive embeds
    add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'motaphoto_setup' );

/**
 * Set content width
 */
function motaphoto_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'motaphoto_content_width', 1200 );
}
add_action( 'after_setup_theme', 'motaphoto_content_width', 0 );

/**
 * Enqueue scripts and styles
 */
function motaphoto_scripts() {
    // Google Fonts
    wp_enqueue_style(
        'motaphoto-fonts',
        'https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Poppins:wght@300;400;500;600;700&display=swap',
        array(),
        null
    );

    // Main stylesheet (en-tête WordPress requis)
    wp_enqueue_style( 'motaphoto-style', get_stylesheet_uri(), array(), MOTAPHOTO_VERSION );

    // CSS modulaires
    $css_files = array(
        'base'        => 'base.css',
        'header'      => 'header.css',
        'hero'        => 'hero.css',
        'filters'     => 'filters.css',
        'gallery'     => 'gallery.css',
        'single-photo' => 'single-photo.css',
        'footer'      => 'footer.css',
        'content'     => 'content.css',
        'modal'       => 'modal.css',
        'lightbox'    => 'lightbox.css',
        'responsive'  => 'responsive.css',
    );

    foreach ( $css_files as $handle => $file ) {
        wp_enqueue_style(
            'motaphoto-' . $handle,
            get_template_directory_uri() . '/assets/css/' . $file,
            array( 'motaphoto-style' ),
            MOTAPHOTO_VERSION
        );
    }

    // Main JavaScript - Scripts principaux (menu, modal, filtres, chargement infini)
    wp_enqueue_script(
        'motaphoto-scripts',
        get_template_directory_uri() . '/assets/js/scripts.js',
        array( 'jquery' ),
        MOTAPHOTO_VERSION,
        true
    );

    // Lightbox JavaScript
    wp_enqueue_script(
        'motaphoto-lightbox',
        get_template_directory_uri() . '/assets/js/lightbox.js',
        array( 'jquery' ),
        MOTAPHOTO_VERSION,
        true
    );

    // Custom Select JavaScript
    wp_enqueue_script(
        'motaphoto-custom-select',
        get_template_directory_uri() . '/assets/js/custom-select.js',
        array( 'jquery' ),
        MOTAPHOTO_VERSION,
        true
    );

    // Localiser le script pour AJAX
    wp_localize_script(
        'motaphoto-scripts',
        'motaphotoAjax',
        array(
            'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'motaphoto_load_more' ),
        )
    );

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'motaphoto_scripts' );

/**
 * Custom excerpt length
 */
function motaphoto_excerpt_length( $length ) {
    return 30;
}
add_filter( 'excerpt_length', 'motaphoto_excerpt_length', 999 );

/**
 * Custom excerpt more
 */
function motaphoto_excerpt_more( $more ) {
    if ( ! is_single() ) {
        $more = sprintf(
            '... <a class="read-more" href="%1$s">%2$s</a>',
            esc_url( get_permalink( get_the_ID() ) ),
            __( 'Lire la suite', 'motaphoto' )
        );
    }
    return $more;
}
add_filter( 'excerpt_more', 'motaphoto_excerpt_more' );

/**
 * AJAX: Charger plus de photos
 * 
 * Cette fonction respecte les filtres actifs (catégories, formats) et utilise
 * les taxonomies WordPress de manière dynamique pour maintenir la cohérence
 * avec les filtres sélectionnés par l'utilisateur.
 */
function motaphoto_load_more_photos() {
    // Vérifier le nonce
    check_ajax_referer( 'motaphoto_load_more', 'nonce' );

    $offset = isset( $_POST['offset'] ) ? intval( $_POST['offset'] ) : 0;
    $category = isset( $_POST['category'] ) ? intval( $_POST['category'] ) : 0;
    $format = isset( $_POST['format'] ) ? intval( $_POST['format'] ) : 0;
    $sort = isset( $_POST['sort'] ) ? sanitize_text_field( $_POST['sort'] ) : 'date-desc';
    $posts_per_page = 8;

    $args = array(
        'post_type'      => 'photo',
        'posts_per_page' => $posts_per_page,
        'offset'         => $offset,
        'post_status'    => 'publish',
    );

    // Ajouter les filtres de taxonomie de manière dynamique
    // Les taxonomies 'categorie_photo' et 'format_photo' sont utilisées ici
    $tax_query = array();
    if ( $category > 0 ) {
        $tax_query[] = array(
            'taxonomy' => 'categorie_photo', // Taxonomie dynamique
            'field'    => 'term_id',
            'terms'    => $category,
        );
    }
    if ( $format > 0 ) {
        $tax_query[] = array(
            'taxonomy' => 'format_photo', // Taxonomie dynamique
            'field'    => 'term_id',
            'terms'    => $format,
        );
    }
    if ( ! empty( $tax_query ) ) {
        $tax_query['relation'] = 'AND';
        $args['tax_query'] = $tax_query;
    }

    // Gérer le tri
    switch ( $sort ) {
        case 'date-asc':
            $args['orderby'] = 'date';
            $args['order'] = 'ASC';
            break;
        case 'date-desc':
        default:
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;
    }

    $query = new WP_Query( $args );

    if ( $query->have_posts() ) {
        ob_start();
        while ( $query->have_posts() ) {
            $query->the_post();
            get_template_part( 'template-part/photo-block' );
        }
        $html = ob_get_clean();

        // Compter le total avec les mêmes filtres
        $count_args = $args;
        $count_args['posts_per_page'] = -1;
        $count_args['fields'] = 'ids';
        $count_query = new WP_Query( $count_args );
        $total = $count_query->found_posts;
        $loaded = $offset + $query->post_count;
        $has_more = $loaded < $total;

        wp_send_json_success( array(
            'html'     => $html,
            'has_more' => $has_more,
            'loaded'   => $loaded,
            'total'    => $total,
        ) );
    } else {
        wp_send_json_error( array( 'message' => 'Aucune photo trouvée.' ) );
    }

    wp_reset_postdata();
    wp_die();
}
add_action( 'wp_ajax_motaphoto_load_more_photos', 'motaphoto_load_more_photos' );
add_action( 'wp_ajax_nopriv_motaphoto_load_more_photos', 'motaphoto_load_more_photos' );

/**
 * AJAX: Filtrer et trier les photos
 * 
 * Cette fonction utilise les taxonomies WordPress 'categorie_photo' et 'format_photo'
 * de manière dynamique. Toute nouvelle catégorie ou format ajouté dans WordPress
 * sera automatiquement disponible pour le filtrage.
 */
function motaphoto_filter_photos() {
    // Vérifier le nonce
    check_ajax_referer( 'motaphoto_load_more', 'nonce' );

    $category = isset( $_POST['category'] ) ? intval( $_POST['category'] ) : 0;
    $format = isset( $_POST['format'] ) ? intval( $_POST['format'] ) : 0;
    $sort = isset( $_POST['sort'] ) ? sanitize_text_field( $_POST['sort'] ) : 'date-desc';
    $offset = isset( $_POST['offset'] ) ? intval( $_POST['offset'] ) : 0;
    $posts_per_page = 8;

    // Construire les arguments de la requête
    $args = array(
        'post_type'      => 'photo',
        'posts_per_page' => $posts_per_page,
        'offset'         => $offset,
        'post_status'    => 'publish',
    );

    // Ajouter les filtres de taxonomie de manière dynamique
    // Les taxonomies 'categorie_photo' et 'format_photo' sont utilisées ici
    $tax_query = array();
    if ( $category > 0 ) {
        $tax_query[] = array(
            'taxonomy' => 'categorie_photo', // Taxonomie dynamique
            'field'    => 'term_id',
            'terms'    => $category,
        );
    }
    if ( $format > 0 ) {
        $tax_query[] = array(
            'taxonomy' => 'format_photo', // Taxonomie dynamique
            'field'    => 'term_id',
            'terms'    => $format,
        );
    }
    if ( ! empty( $tax_query ) ) {
        $tax_query['relation'] = 'AND';
        $args['tax_query'] = $tax_query;
    }

    // Gérer le tri
    switch ( $sort ) {
        case 'date-asc':
            $args['orderby'] = 'date';
            $args['order'] = 'ASC';
            break;
        case 'date-desc':
        default:
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;
    }

    $query = new WP_Query( $args );

    if ( $query->have_posts() ) {
        ob_start();
        while ( $query->have_posts() ) {
            $query->the_post();
            get_template_part( 'template-part/photo-block' );
        }
        $html = ob_get_clean();

        // Compter le total avec les mêmes filtres
        $count_args = $args;
        $count_args['posts_per_page'] = -1;
        $count_args['fields'] = 'ids';
        $count_query = new WP_Query( $count_args );
        $total = $count_query->found_posts;
        $loaded = $offset + $query->post_count;
        $has_more = $loaded < $total;

        wp_send_json_success( array(
            'html'     => $html,
            'has_more' => $has_more,
            'loaded'   => $loaded,
            'total'    => $total,
        ) );
    } else {
        wp_send_json_success( array(
            'html'     => '<p class="no-photos">' . esc_html__( 'Aucune photo trouvée.', 'motaphoto' ) . '</p>',
            'has_more' => false,
            'loaded'   => 0,
            'total'    => 0,
        ) );
    }

    wp_reset_postdata();
    wp_die();
}
add_action( 'wp_ajax_motaphoto_filter_photos', 'motaphoto_filter_photos' );
add_action( 'wp_ajax_nopriv_motaphoto_filter_photos', 'motaphoto_filter_photos' );

/**
 * Récupère les photos adjacentes (précédente et suivante) avec bouclage
 * Utilisée pour la navigation entre photos sur la page single-photo
 * 
 * @param int $current_post_id - ID de la photo actuelle
 * @return array Tableau avec 'previous' et 'next' contenant les objets WP_Post ou null
 */
function motaphoto_get_adjacent_photos( $current_post_id ) {
    global $wpdb;
    
    // Récupérer toutes les photos publiées triées par date (plus récentes en premier)
    $photos = $wpdb->get_results( "
        SELECT ID, post_date 
        FROM {$wpdb->posts} 
        WHERE post_type = 'photo' 
        AND post_status = 'publish'
        ORDER BY post_date DESC
    " );
    
    if ( empty( $photos ) ) {
        return array( 'previous' => null, 'next' => null );
    }
    
    // Trouver l'index de la photo actuelle dans la liste
    $current_index = -1;
    foreach ( $photos as $index => $photo ) {
        if ( $photo->ID == $current_post_id ) {
            $current_index = $index;
            break;
        }
    }
    
    if ( $current_index === -1 ) {
        return array( 'previous' => null, 'next' => null );
    }
    
    // Calculer les index avec bouclage (la dernière photo pointe vers la première)
    $total = count( $photos );
    // Précédente : +1 car l'ordre est DESC (plus récentes en premier)
    $previous_index = ( $current_index + 1 ) % $total;
    // Suivante : -1 car l'ordre est DESC
    $next_index = ( $current_index - 1 + $total ) % $total;
    
    return array(
        'previous' => get_post( $photos[ $previous_index ]->ID ),
        'next'     => get_post( $photos[ $next_index ]->ID ),
    );
}

/**
 * Récupère une image aléatoire en format paysage du catalogue
 * Utilisée pour l'image de fond de la section hero
 * 
 * @return array|false Tableau avec 'id', 'url' et 'alt' ou false si aucune image trouvée
 */
function motaphoto_get_random_landscape_image() {
    // Récupérer toutes les photos publiées avec une image mise en avant
    $posts = get_posts( array(
        'post_type'      => 'photo',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_query'     => array( array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ) ),
    ) );
    
    $landscape_images = array();
    
    // Filtrer pour ne garder que les images en format paysage (largeur > hauteur)
    foreach ( $posts as $post ) {
        $image = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'full' );
        if ( $image && $image[1] > $image[2] ) {
            $landscape_images[] = array(
                'id'  => $post->ID,
                'url' => $image[0],
                'alt' => $post->post_title,
            );
        }
    }
    
    // Retourner une image aléatoire ou false si aucune image paysage trouvée
    return empty( $landscape_images ) ? false : $landscape_images[ array_rand( $landscape_images ) ];
}