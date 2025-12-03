<?php
/**
 * The main template file
 * 
 * @package Motaphoto
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">

    <?php
    if ( have_posts() ) :

        if ( is_home() && ! is_front_page() ) :
            ?>
            <header class="page-header">
                <h1 class="page-title"><?php single_post_title(); ?></h1>
            </header>
            <?php
        endif;

        // Start the Loop
        while ( have_posts() ) :
            the_post();
            ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <header class="entry-header">
                    <?php
                    the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
                    ?>

                    <?php if ( 'post' === get_post_type() ) : ?>
                        <div class="entry-meta">
                            <span class="posted-on"><?php echo get_the_date(); ?></span>
                            <span class="byline">par <?php the_author(); ?></span>
                        </div>
                    <?php endif; ?>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumbnail">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail(); ?>
                        </a>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php the_excerpt(); ?>
                </div>

            </article>

        <?php
        endwhile;

        // Pagination
        the_posts_pagination(
            array(
                'mid_size'  => 2,
                'prev_text' => __( '&laquo; Précédent', 'motaphoto' ),
                'next_text' => __( 'Suivant &raquo;', 'motaphoto' ),
            )
        );

    else :
        ?>

        <section class="no-results not-found">
            <header class="page-header">
                <h1 class="page-title"><?php esc_html_e( 'Aucun contenu trouvé', 'motaphoto' ); ?></h1>
            </header>

            <div class="page-content">
                <?php
                if ( is_home() && current_user_can( 'publish_posts' ) ) :

                    printf(
                        '<p>' . wp_kses(
                            __( 'Prêt à publier votre premier article ? <a href="%1$s">Commencez ici</a>.', 'motaphoto' ),
                            array(
                                'a' => array(
                                    'href' => array(),
                                ),
                            )
                        ) . '</p>',
                        esc_url( admin_url( 'post-new.php' ) )
                    );

                elseif ( is_search() ) :
                    ?>

                    <p><?php esc_html_e( 'Désolé, aucun résultat ne correspond à votre recherche. Veuillez réessayer avec d\'autres mots-clés.', 'motaphoto' ); ?></p>
                    <?php
                    get_search_form();

                else :
                    ?>

                    <p><?php esc_html_e( 'Il semble que nous ne puissions pas trouver ce que vous cherchez. Peut-être qu\'une recherche pourrait vous aider.', 'motaphoto' ); ?></p>
                    <?php
                    get_search_form();

                endif;
                ?>
            </div>
        </section>

    <?php
    endif;
    ?>

    </div><!-- .container -->
</main><!-- #main -->

<?php
get_footer();
