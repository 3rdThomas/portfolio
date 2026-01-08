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

        <!-- Header principal du site -->
        <header id="masthead" class="site-header">
            <div class="container">
                <div class="header-inner">
                    <!-- Logo du site -->
                    <div class="site-branding">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" rel="home">
                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.png'); ?>" alt="<?php bloginfo('name'); ?>">
                        </a>
                    </div>

                    <!-- Navigation principale -->
                    <nav id="site-navigation" class="main-navigation">
                        <!-- Bouton hamburger pour le menu mobile -->
                        <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                            <span class="menu-toggle-icon"></span>
                            <span class="screen-reader-text"><?php esc_html_e('Menu', 'motaphoto'); ?></span>
                        </button>
                        <?php
                        // Afficher le menu principal (emplacement 'primary')
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'menu_id'        => 'primary-menu',
                            'container'      => 'div',
                            'container_class' => 'menu-primary-container',
                            'fallback_cb'    => false, // Ne pas afficher de menu par défaut si aucun menu n'est assigné
                        ));
                        ?>
                    </nav>
                </div>
            </div>
        </header>

        <?php if (is_front_page()) : ?>
            <!-- Hero Section : Section d'accueil avec image de fond aléatoire -->
            <section class="hero-section">
                <?php
                // Récupérer une image aléatoire en format paysage depuis le catalogue
                $random_landscape = motaphoto_get_random_landscape_image();
                if ($random_landscape) {
                    $hero_image_url = $random_landscape['url'];
                    $hero_image_alt = $random_landscape['alt'];
                } else {
                    // Image par défaut si aucune image paysage n'est trouvée
                    $hero_image_url = get_template_directory_uri() . '/assets/images/Header.jpg';
                    $hero_image_alt = 'Image de fond par défaut';
                }
                ?>
                <!-- Image de fond de la section hero -->
                <img
                    src="<?php echo esc_url($hero_image_url); ?>"
                    alt="<?php echo esc_attr($hero_image_alt); ?>"
                    class="hero-bg-image">
                <!-- Titre principal de la section hero -->
                <h1 class="hero-title">PHOTOGRAPHE EVENT</h1>
            </section>
        <?php endif; ?>