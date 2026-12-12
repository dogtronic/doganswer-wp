<?php
/**
 * Strona główna Doganswer. Kolejność sekcji musi zgadzać się z zakładkami
 * w doginvoice_acf_front_tabs() (inc/acf-fields.php).
 *
 * @package doginvoice
 */

get_header();
?>
  <main id="main-content">
    <?php get_template_part( 'template-parts/front-page/hero' ); ?>
    <?php // „Znasz to?”: problem, który rozwiązuje agent (kafelki sekcji why-us). ?>
    <?php get_template_part( 'template-parts/front-page/why-us' ); ?>
    <?php get_template_part( 'template-parts/front-page/how' ); ?>
    <?php get_template_part( 'template-parts/front-page/features' ); ?>
    <?php get_template_part( 'template-parts/front-page/app' ); ?>
    <?php get_template_part( 'template-parts/front-page/pricing', null, array( 'reviews' => false ) ); ?>
    <?php get_template_part( 'template-parts/front-page/faq' ); ?>
  </main>

<?php get_footer(); ?>
