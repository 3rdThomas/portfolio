<?php
/**
 * The header for our theme
 * 
 * @package Motaphoto
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Aller au contenu principal', 'motaphoto'); ?></a>

    <header id="masthead" class="site-header">
        <div class="container">
            <div class="header-inner">
                <div class="site-branding">
                    <!-- Logo -->
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>">
                    </a>
                </div>

                <nav id="site-navigation" class="main-navigation">
                    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                        <span class="menu-toggle-icon"></span>
                        <span class="screen-reader-text"><?php esc_html_e('Menu', 'motaphoto'); ?></span>
                    </button>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'primary-menu',
                        'container'      => 'div',
                        'container_class' => 'menu-primary-container',
                        'fallback_cb'    => false,
                    ));
                    ?>
                </nav>
            </div>
        </div>
    </header>

    <?php if ( is_front_page() ) : ?>
    <!-- Hero Section avec image de fond -->
    <section class="hero-section">
        <picture class="hero-image">
            <source 
                media="(max-width: 768px)" 
                srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Header Mobile.jpg' ); ?>"
            >
            <img 
                src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Header.jpg' ); ?>" 
                alt="<?php esc_attr_e('Photographe Event', 'motaphoto'); ?>"
                class="hero-bg-image"
            >
        </picture>
    </section>
    <?php endif; ?>

