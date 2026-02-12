<?php
/**
 * Main template file
 * 
 * @package Portfolio
 */

get_header();
?>

<main class="site-main">
    <div class="container">
        <h1>Blog</h1>
        <?php
        if ( have_posts() ) :
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div class="entry-summary">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
            <?php
            endwhile;
        else :
            ?>
            <p>Aucun contenu trouvé.</p>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
