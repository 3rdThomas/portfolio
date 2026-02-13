<?php
/**
 * Portfolio Theme Functions
 * 
 * @package Portfolio
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'PORTFOLIO_VERSION', '1.0.0' );

/**
 * Theme Setup
 */
function portfolio_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    register_nav_menus( array(
        'primary' => __( 'Menu principal', 'portfolio' ),
    ) );
    
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
}
add_action( 'after_setup_theme', 'portfolio_setup' );

/**
 * Enqueue scripts and styles
 */
function portfolio_scripts() {
    wp_enqueue_style(
        'portfolio-fonts',
        'https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@200;300;600&family=Josefin+Slab:ital,wght@0,100;0,400&display=swap',
        array(),
        null
    );
    wp_enqueue_style( 'portfolio-style', get_stylesheet_uri(), array(), PORTFOLIO_VERSION );
    
    $css_files = array(
        'base',
        'header',
        'hero',
        'bento',
        'footer',
        'responsive',
    );

    foreach ( $css_files as $file ) {
        wp_enqueue_style(
            'portfolio-' . $file,
            get_template_directory_uri() . '/assets/css/' . $file . '.css',
            array( 'portfolio-style' ),
            PORTFOLIO_VERSION
        );
    }

    // GSAP pour l'animation de typing
    if ( is_front_page() ) {
        wp_enqueue_script(
            'gsap',
            'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js',
            array(),
            '3.12.5',
            true
        );
        wp_enqueue_script(
            'portfolio-text-type',
            get_template_directory_uri() . '/assets/js/text-type.js',
            array( 'gsap' ),
            PORTFOLIO_VERSION,
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'portfolio_scripts' );