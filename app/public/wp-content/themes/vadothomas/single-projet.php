<?php
/**
 * Template single pour le CPT Projet
 *
 * @package Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();
    $post_id = get_the_ID();

    // Helpers ACF / meta
    $get_meta = function( $key, $default = '' ) use ( $post_id ) {
        if ( function_exists( 'get_field' ) ) {
            $val = get_field( $key, $post_id );
            return $val !== false && $val !== null ? $val : $default;
        }
        $val = get_post_meta( $post_id, $key, true );
        return $val ? $val : $default;
    };

    $github_url   = $get_meta( 'github' );
    $live_url     = $get_meta( 'lien' );
    $duration     = $get_meta( 'duree_du_projet' );
    $status       = $get_meta( 'statut' );
    $role         = $get_meta( 'role' );
    $description  = $get_meta( 'description_detaillee' );
    $contexte     = $get_meta( 'contexte' );
    $difficulties = $get_meta( 'difficultes_rencontrees' );
    $solutions    = $get_meta( 'solutions_techniques' );

    // Galerie : ACF champ "Images" (Gallery) ou pièces jointes
    $gallery_ids = array();
    if ( function_exists( 'get_field' ) ) {
        $gallery = get_field( 'images', $post_id );
        if ( is_array( $gallery ) ) {
            foreach ( $gallery as $item ) {
                $id = is_array( $item ) ? ( isset( $item['ID'] ) ? $item['ID'] : ( isset( $item['id'] ) ? $item['id'] : 0 ) ) : $item;
                if ( $id ) {
                    $gallery_ids[] = (int) $id;
                }
            }
        }
    }
    if ( empty( $gallery_ids ) ) {
        $attachments = get_attached_media( 'image', $post_id );
        $gallery_ids = array_map( function( $a ) { return (int) $a->ID; }, $attachments );
    }

    $feat_url = get_the_post_thumbnail_url( $post_id, 'large' );
    $terms_tech = get_the_terms( $post_id, 'technologie_projet' );
    $terms_type = get_the_terms( $post_id, 'type_projet' );
?>

<main class="site-main single-projet">
    <div class="single-projet__inner">

        <!-- 1) Header : titre à gauche, technologies à droite (3 lignes par colonne) + meta -->
        <?php
        $tech_chunks = ( $terms_tech && ! is_wp_error( $terms_tech ) ) ? array_chunk( $terms_tech, 3 ) : array();
        ?>
        <header class="single-projet__header js-animate-in" data-animate="fadeUp">
            <div class="single-projet__header-row">
                <h1 class="single-projet__title"><?php the_title(); ?></h1>
                <?php if ( ! empty( $tech_chunks ) ) : ?>
                <div class="single-projet__techs">
                    <?php foreach ( $tech_chunks as $column ) : ?>
                    <div class="single-projet__tech-col">
                        <?php foreach ( $column as $term ) : ?>
                        <span class="single-projet__tech-item"><?php echo esc_html( $term->name ); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="single-projet__meta">
                <?php if ( $github_url ) : ?>
                    <a href="<?php echo esc_url( $github_url ); ?>" target="_blank" rel="noopener noreferrer">Github</a>
                <?php endif; ?>
                <?php if ( $live_url ) : ?>
                    <a href="<?php echo esc_url( $live_url ); ?>" target="_blank" rel="noopener noreferrer">Lien du site</a>
                <?php endif; ?>
                <?php if ( $duration ) : ?>
                    <span><?php echo esc_html( $duration ); ?></span>
                <?php endif; ?>
                <?php if ( $status ) : ?>
                    <span><?php echo esc_html( $status ); ?></span>
                <?php endif; ?>
                <?php if ( $role ) : ?>
                    <span><?php echo esc_html( $role ); ?></span>
                <?php endif; ?>
            </div>
        </header>

        <!-- 2) Hero 2 colonnes -->
        <section class="single-projet__hero" data-stagger="100">
            <div class="single-projet__hero-media js-animate-in" data-animate="fadeRight">
                <?php if ( $feat_url ) : ?>
                    <img
                        src="<?php echo esc_url( $feat_url ); ?>"
                        alt="<?php echo esc_attr( get_the_title() ); ?>"
                        loading="eager"
                        srcset="<?php echo esc_attr( wp_get_attachment_image_srcset( get_post_thumbnail_id( $post_id ), 'large' ) ); ?>"
                        sizes="(max-width: 768px) 100vw, 50vw"
                    >
                <?php endif; ?>
            </div>
            <div class="single-projet__hero-desc js-animate-in" data-animate="fadeLeft">
                <?php if ( $description ) : ?>
                    <p class="single-projet__description"><?php echo wp_kses_post( nl2br( $description ) ); ?></p>
                <?php else : ?>
                    <p class="single-projet__description"><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
                <?php endif; ?>
            </div>
        </section>

        <!-- 3) Contexte -->
        <?php if ( $contexte ) : ?>
        <section class="single-projet__section single-projet__context js-animate-in" data-animate="fadeUp">
            <h2 class="single-projet__section-title">Contexte</h2>
            <div class="single-projet__section-content">
                <?php echo wp_kses_post( nl2br( $contexte ) ); ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- 4) Galerie + lightbox : images à gauche, titre "Galerie" à droite -->
        <?php if ( ! empty( $gallery_ids ) ) : ?>
        <section class="single-projet__section single-projet__gallery">
            <div class="single-projet__gallery-grid" role="list" data-stagger="50">
                <?php foreach ( $gallery_ids as $img_id ) : ?>
                    <?php
                    $full_url = wp_get_attachment_image_url( $img_id, 'full' );
                    $large_url = wp_get_attachment_image_url( $img_id, 'large' );
                    $alt = get_post_meta( $img_id, '_wp_attachment_image_alt', true );
                    if ( ! $full_url ) { continue; }
                    ?>
                    <button type="button" class="single-projet__gallery-item js-animate-in js-lightbox-trigger" data-animate="scale" data-src="<?php echo esc_url( $full_url ); ?>" data-alt="<?php echo esc_attr( $alt ); ?>" aria-label="<?php esc_attr_e( 'Ouvrir l’image', 'vadothomas' ); ?>">
                        <img src="<?php echo esc_url( $large_url ? $large_url : $full_url ); ?>" srcset="<?php echo esc_attr( wp_get_attachment_image_srcset( $img_id, 'large' ) ); ?>" sizes="(max-width: 768px) 50vw, 25vw" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy">
                    </button>
                <?php endforeach; ?>
            </div>
            <h2 class="single-projet__section-title">Galerie</h2>
        </section>
        <?php endif; ?>

        <!-- 5) Difficultés + Solutions (même style que Contexte : titre 50%, contenu 50%) -->
        <section class="single-projet__twocol" data-stagger="120">
            <?php if ( $difficulties ) : ?>
            <div class="single-projet__section single-projet__section--split js-animate-in" data-animate="fadeUp">
                <h2 class="single-projet__section-title">Difficultés</h2>
                <div class="single-projet__section-content">
                    <?php echo wp_kses_post( nl2br( $difficulties ) ); ?>
                </div>
            </div>
            <?php endif; ?>
            <?php if ( $solutions ) : ?>
            <div class="single-projet__section single-projet__section--split js-animate-in" data-animate="fadeUp">
                <h2 class="single-projet__section-title">Solutions techniques</h2>
                <div class="single-projet__section-content">
                    <?php echo wp_kses_post( nl2br( $solutions ) ); ?>
                </div>
            </div>
            <?php endif; ?>
        </section>

        <!-- 6) Bas de page -->
        <footer class="single-projet__footer js-animate-in" data-animate="fadeUp">
            <a href="http://portfolio.local/#projets" class="single-projet__back">Retour aux projets</a>
            <div class="single-projet__footer-links">
                <a href="https://www.linkedin.com/in/vado-thomas-251888200/" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                <a href="mailto:vado.thomas.pro@gmail.com">vado.thomas.pro@gmail.com</a>
            </div>
        </footer>
    </div>
</main>

<!-- Lightbox (DOM) -->
<div id="lightbox" class="lightbox" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?php esc_attr_e( 'Galerie image', 'vadothomas' ); ?>" hidden>
    <div class="lightbox__overlay" data-close></div>
    <button type="button" class="lightbox__close" aria-label="<?php esc_attr_e( 'Fermer', 'vadothomas' ); ?>" data-close>×</button>
    <button type="button" class="lightbox__prev" aria-label="<?php esc_attr_e( 'Image précédente', 'vadothomas' ); ?>" data-prev>‹</button>
    <button type="button" class="lightbox__next" aria-label="<?php esc_attr_e( 'Image suivante', 'vadothomas' ); ?>" data-next>›</button>
    <div class="lightbox__content">
        <img src="" alt="" class="lightbox__img">
    </div>
</div>

<?php
endwhile;
get_footer();
