<?php

/**
 * Header - Portfolio
 * 
 * @package Portfolio
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>document.documentElement.classList.add('page-transition-in');</script>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <div class="page-transition-overlay" aria-hidden="true"></div>

    <div id="page" class="site">
        <header class="site-header">
            <div class="container">
                <div class="header-inner">
                    <div class="header-title">
                        <h1 class="site-title">VADO Thomas</h1><h2 class="site-title-description">Développeur Web</h2>
                    </div>
                <?php
                if ( has_nav_menu( 'primary' ) ) {
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'menu_class'     => 'primary-menu',
                        'container'      => 'nav',
                        'container_class'=> 'site-navigation',
                    ) );
                } else {
                    $projets_page = get_page_by_path( 'projets' );
                    $is_accueil = is_front_page();
                    $is_projets = $projets_page && is_page( $projets_page->ID );
                    ?>
                    <nav class="site-navigation">
                        <ul class="primary-menu">
                            <?php if ( ! $is_accueil ) : ?>
                                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
                            <?php endif; ?>
                            <?php if ( $is_accueil ) : ?>
                                <li><a href="#projets" class="anchor-projets">mes projets</a></li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                    <?php
                }
                ?>
                </div>
            </div>
        </header>