<?php
/**
 * The template for displaying the front page
 *
 * front-page.php takes priority over home.php / index.php for the site
 * root, so this template renders the homepage's main content regardless
 * of the "Your homepage displays" setting in Settings > Reading. The
 * surrounding <head>/header and footer/scripts live in header.php and
 * footer.php so they can be shared with the other page templates.
 *
 * Each section below is its own file in template-parts/front-page/ so
 * sections can be edited independently; every part fetches its own ACF
 * fields via get_field().
 *
 * Strona główna Doganswer. Sekcje z szablonu Doginvoice, których tu nie ma
 * (loga, oferta, płatności, integracje, opinie, „Nie jesteśmy anonimowi”, blog,
 * modale), zostały
 * w template-parts/front-page/ i można je dopisać z powrotem.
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
