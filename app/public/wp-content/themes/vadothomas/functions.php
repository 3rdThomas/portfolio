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
    // Tailwind CSS compiled output
    wp_enqueue_style( 
        'portfolio-tailwind',
        get_template_directory_uri() . '/assets/css/output.css',
        array(),
        PORTFOLIO_VERSION
    );
    
    // Style.css for theme info
    wp_enqueue_style( 
        'portfolio-style', 
        get_stylesheet_uri(), 
        array( 'portfolio-tailwind' ), 
        PORTFOLIO_VERSION 
    );
    
    // Additional custom CSS files if needed
    $css_files = array(
        'base',
        'header',
        'footer',
        'responsive',
    );

    foreach ( $css_files as $file ) {
        wp_enqueue_style(
            'portfolio-' . $file,
            get_template_directory_uri() . '/assets/css/' . $file . '.css',
            array( 'portfolio-tailwind' ),
            PORTFOLIO_VERSION
        );
    }
}
add_action( 'wp_enqueue_scripts', 'portfolio_scripts' );