<?php
/**
 * The template for displaying all single posts
 * 
 * @package Motaphoto
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">

    <?php
    while ( have_posts() ) :
        the_post();
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <header class="entry-header">
                <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>

                <div class="entry-meta">
                    <span class="posted-on">
                        <?php echo get_the_date(); ?>
                    </span>
                    <span class="byline">
                        par <?php the_author(); ?>
                    </span>
                </div>
            </header>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="post-thumbnail">
                    <?php the_post_thumbnail(); ?>
                </div>
            <?php endif; ?>

            <div class="entry-content">
                <?php
                the_content();

                wp_link_pages(
                    array(
                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'motaphoto' ),
                        'after'  => '</div>',
                    )
                );
                ?>
            </div>

            <footer class="entry-footer">
                <?php
                // Categories
                $categories_list = get_the_category_list( esc_html__( ', ', 'motaphoto' ) );
                if ( $categories_list ) {
                    printf( '<span class="cat-links">' . esc_html__( 'Catégories: %1$s', 'motaphoto' ) . '</span>', $categories_list );
                }

                // Tags
                $tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'motaphoto' ) );
                if ( $tags_list ) {
                    printf( '<span class="tags-links">' . esc_html__( 'Tags: %1$s', 'motaphoto' ) . '</span>', $tags_list );
                }
                ?>
            </footer>

        </article>

        <?php
        // Previous/next post navigation
        the_post_navigation(
            array(
                'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Article précédent', 'motaphoto' ) . '</span> <span class="nav-title">%title</span>',
                'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Article suivant', 'motaphoto' ) . '</span> <span class="nav-title">%title</span>',
            )
        );

        // If comments are open or we have at least one comment
        if ( comments_open() || get_comments_number() ) :
            comments_template();
        endif;

    endwhile; // End of the loop.
    ?>

    </div><!-- .container -->
</main><!-- #main -->

<?php
get_footer();
