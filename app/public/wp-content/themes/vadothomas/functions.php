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
 * Enregistrement du bloc Gutenberg "Projects Showcase" (dans le thème)
 */
function vadothomas_register_projects_showcase_block() {
	register_block_type(
		get_template_directory() . '/blocks/projects-showcase',
		array(
			'render_callback' => 'vadothomas_render_projects_showcase',
		)
	);
}
add_action( 'init', 'vadothomas_register_projects_showcase_block' );

/**
 * Rendu dynamique du bloc en front : projets en PHP (toujours visibles) + conteneur pour hydratation React si le script charge.
 */
function vadothomas_render_projects_showcase( $attributes ) {
	$post_type   = isset( $attributes['postType'] ) ? sanitize_key( $attributes['postType'] ) : 'projet';
	$posts_count = isset( $attributes['postsToShow'] ) ? (int) $attributes['postsToShow'] : 4;

	$projects = get_posts( array(
		'post_type'      => $post_type,
		'posts_per_page' => $posts_count,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );

	ob_start();
	?>
	<div
		class="wp-block-vadothomas-projects-showcase vadothomas-projects-showcase"
		data-post-type="<?php echo esc_attr( $post_type ); ?>"
		data-posts-to-show="<?php echo esc_attr( $posts_count ); ?>"
	>
		<?php if ( empty( $projects ) ) : ?>
			<p><?php esc_html_e( 'Aucun projet trouvé.', 'vadothomas' ); ?></p>
		<?php else : ?>
			<div class="vadothomas-ps-ribbon" aria-label="<?php esc_attr_e( 'Projets', 'vadothomas' ); ?>">
				<?php foreach ( $projects as $project ) : ?>
					<?php
					$thumb_url = get_the_post_thumbnail_url( $project->ID, 'large' );
					$link     = get_permalink( $project->ID );
					$title    = get_the_title( $project->ID );
					$overlay_bg = $thumb_url
						? 'linear-gradient(180deg, rgba(128, 172, 108, 0.00) 0.1%, rgba(46, 60, 39, 0.94) 99.9%), url(' . esc_url( $thumb_url ) . ') lightgray 50% / cover no-repeat'
						: 'linear-gradient(180deg, rgba(128, 172, 108, 0.00) 0.1%, rgba(46, 60, 39, 0.94) 99.9%), #888';
					$card_bg = $thumb_url ? 'url(' . esc_url( $thumb_url ) . ') center center / cover no-repeat' : '#888';
					?>
					<a
						href="<?php echo esc_url( $link ); ?>"
						class="vadothomas-ps-card"
						style="background: <?php echo esc_attr( $card_bg ); ?>;"
					>
						<div class="vadothomas-ps-card__overlay" style="background: <?php echo esc_attr( $overlay_bg ); ?>;">
							<div class="vadothomas-ps-card__title-wrap">
								<span class="vadothomas-ps-card__title"><?php echo wp_kses_post( $title ); ?></span>
							</div>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Enqueue scripts and styles
 */
function portfolio_scripts() {
    wp_enqueue_style(
        'portfolio-fonts',
        'https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;600&family=Josefin+Slab:ital,wght@0,100;0,400&display=swap',
        array(),
        null
    );
    wp_enqueue_style( 'portfolio-style', get_stylesheet_uri(), array(), PORTFOLIO_VERSION );
    
    $css_files = array(
        'base',
        'header',
        'hero',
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
}
add_action( 'wp_enqueue_scripts', 'portfolio_scripts' );