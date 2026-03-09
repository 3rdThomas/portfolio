<?php
/**
 * Page d'accueil - Portfolio
 *
 * @package Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main class="site-main">
  <!-- Section hero : accroche principale avec le texte animé -->
  <section class="hero">
    <div class="hero-container">
      <p class="hero-intro">Je suis...</p>
      <h2 class="hero-title" data-texts='["Développeur Web !", "Créatif.", "Passionné.", "Curieux."]'></h2>
    </div>
  </section>

  <!-- Section Profil : à remplir avec votre formation et vos compétences -->
  <section id="profil" class="profile js-animate-in" data-animate="fadeUp">
    <div class="container" data-stagger="80">
      <!-- Titre de la section, typé comme les autres titres du site -->
      <h2 class="profile-title">Profil</h2>

      <!-- Colonne Formation : remplace ce texte par ton parcours -->
      <div class="profile-column profile-column--left js-animate-in" data-animate="fadeRight">
        <h3>Formation</h3>
        <p>- Baccalauréat Scientifique - Sciences Economiques et Sociales, Numérique et Sciences Informatiques - AMEP</p>
        <p>- BTS Sciences Numériques et Technologiques (Option Développement Web) - AMEP</p>
      </div>

      <!-- Colonne Compétences : remplace ce texte par tes skills -->
      <div class="profile-column profile-column--right js-animate-in" data-animate="fadeLeft">
        <h3>Compétences</h3>
        <p>- HTML, CSS, JavaScript, PHP, SQL, GitHub, WordPress, SEO, accessibilité, responsive design, etc.</p>
      </div>
    </div>
  </section>

  <?php
  // Section Bento - Projets (grille de projets avec effet bento)
  $projects = get_posts(array(
    'post_type'      => 'projet',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
  ));

  if (! empty($projects)) :
  ?>
    <section id="projets" class="projects-bento">
      
      <div class="container">
        <div class="bento-container">
          <div class="bento-grid" data-stagger="70">
            <?php foreach ($projects as $index => $project) : ?>
              <?php
              $thumb_url = get_the_post_thumbnail_url($project->ID, 'large');
              $link      = get_permalink($project->ID);
              $title     = get_the_title($project->ID);
              // Alternance des tailles pour l'effet bento
              $size_class = '';
              if ($index === 0 || $index === 3) {
                $size_class = 'bento-large'; // 2x2
              } elseif ($index === 1 || $index === 4) {
                $size_class = 'bento-wide'; // 2x1
              } else {
                $size_class = 'bento-tall'; // 1x2
              }
              ?>
              <a href="<?php echo esc_url($link); ?>" class="bento-card js-animate-in <?php echo esc_attr($size_class); ?>" data-animate="scaleUp">
                <?php if ($thumb_url) : ?>
                  <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($title); ?>" class="bento-image">
                <?php endif; ?>
                <div class="bento-overlay">
                  <h3 class="bento-title"><?php echo wp_kses_post($title); ?></h3>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
          <div class="bento-footer">
            <a href="https://www.linkedin.com/in/vado-thomas-251888200/" class="bento-footer-text" target="_blank">LinkedIn</a>
            <a href="mailto:vado.thomas.pro@gmail.com" class="bento-footer-text" target="_blank">vado.thomas.pro@gmail.com</a>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>
</main>

<?php
get_footer();
