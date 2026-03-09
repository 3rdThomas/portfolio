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
    
    // Feuilles de style modulaires du thème (ordre important pour les surcharges)
    $css_files = array(
        'base',
        'header',
        'hero',
        'bento',
        'profile',
        'footer',
        'responsive',
        'viewport-animate',
    );

    foreach ( $css_files as $file ) {
        wp_enqueue_style(
            'portfolio-' . $file,
            get_template_directory_uri() . '/assets/css/' . $file . '.css',
            array( 'portfolio-style' ),
            PORTFOLIO_VERSION
        );
    }

    // Transition fade blanc entre pages (toutes les pages)
    wp_enqueue_script(
        'portfolio-page-transition',
        get_template_directory_uri() . '/assets/js/page-transition.js',
        array(),
        PORTFOLIO_VERSION,
        true
    );

    // Animations viewport (style Framer Motion)
    wp_enqueue_script(
        'portfolio-viewport-animate',
        get_template_directory_uri() . '/assets/js/viewport-animate.js',
        array(),
        PORTFOLIO_VERSION,
        true
    );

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
        wp_enqueue_script(
            'portfolio-hero-parallax',
            get_template_directory_uri() . '/assets/js/hero-parallax.js',
            array(),
            PORTFOLIO_VERSION,
            true
        );
    }

    // Single projet : CSS + lightbox JS
    if ( is_singular( 'projet' ) ) {
        wp_enqueue_style(
            'portfolio-single-projet',
            get_template_directory_uri() . '/assets/css/single-projet.css',
            array( 'portfolio-style' ),
            PORTFOLIO_VERSION
        );
        wp_enqueue_script(
            'portfolio-lightbox',
            get_template_directory_uri() . '/assets/js/lightbox.js',
            array(),
            PORTFOLIO_VERSION,
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'portfolio_scripts' );