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
    // Main stylesheet
    wp_enqueue_style( 'motaphoto-style', get_stylesheet_uri(), array(), MOTAPHOTO_VERSION );

    // Google Fonts
    wp_enqueue_style(
        'motaphoto-fonts',
        'https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Poppins:wght@300;400;500;600;700&display=swap',
        array(),
        null
    );

    // Main JavaScript
    wp_enqueue_script(
        'motaphoto-scripts',
        get_template_directory_uri() . '/assets/js/scripts.js',
        array( 'jquery' ),
        time(), // Force reload - change back to MOTAPHOTO_VERSION for production
        true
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
