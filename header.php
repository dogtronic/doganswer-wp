<?php

/**
 * The header for this theme
 *
 * Contains the opening <html>/<head>, third-party CSS/JS from the
 * front-page design (served from src/vendor/, see src/vendor/README.md), and the site header/nav (desktop + mobile).
 * Shared by every template via get_header().
 *
 * @package doginvoice
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <link rel="icon" type="image/svg+xml" href="<?php echo esc_url( doginvoice_asset_url( '/src/assets/images/doganswer/favicon.svg' ) ); ?>" />
  <?php // Dwa kroje używane w nagłówku i pierwszym ekranie; adres bez ?ver, taki sam jak w src/scss/_fonts.scss. ?>
  <link rel="preload" as="font" type="font/woff2" crossorigin href="<?php echo esc_url( get_template_directory_uri() . '/src/assets/fonts/Inter_28pt-Regular.woff2' ); ?>" />
  <link rel="preload" as="font" type="font/woff2" crossorigin href="<?php echo esc_url( get_template_directory_uri() . '/src/assets/fonts/Inter_28pt-Medium.woff2' ); ?>" />
  <?php if ( ! is_page_template( 'page-doginvoice-box.php' ) ) : // Box ich nie używa (por. footer.php) ?>
  <link rel="stylesheet" href="<?php echo esc_url( doginvoice_asset_url( '/src/vendor/swiper-bundle.min.css' ) ); ?>" />
  <link rel="stylesheet" href="<?php echo esc_url( doginvoice_asset_url( '/src/vendor/tippy.css' ) ); ?>" />
  <?php endif; ?>
  <link rel="stylesheet" href="<?php echo esc_url( doginvoice_asset_url( '/src/vendor/aos.css' ) ); ?>" />
  <script src="<?php echo esc_url( doginvoice_asset_url( '/src/vendor/aos.js' ) ); ?>" defer></script>
  <?php wp_head(); ?>
</head>

<body data-barba="wrapper" <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <a class="skip-link visually-hidden" href="#main-content">Przejdź do treści</a>

  <!-- ===== HEADER / NAV ===== -->

  <header class="site-header">
    <nav class="site-header-nav" aria-label="Główna nawigacja">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="site-header-nav-logo no-hover-effect" aria-label="Doganswer – strona główna">
        <img
          src="<?php echo esc_url(doginvoice_asset_url('/src/assets/images/doganswer/logo.svg')); ?>"
          alt="Doganswer"
          width="224"
          height="35" />
      </a>

      <?php
      // Landing kampanii z uproszczonym nagłówkiem (inc/landing.php):
      // zamiast menu, logowania i hamburgera jest tylko główny przycisk.
      $landing_simple_header = doginvoice_landing_setting('lp_simple_header', true);
      ?>
      <?php if ($landing_simple_header) : ?>
        <div class="site-header-nav-landing">
          <?php doginvoice_landing_cta_button('naglowek', 'sm'); ?>
        </div>
      <?php else : ?>
      <?php
      wp_nav_menu(
        array(
          'theme_location' => 'menu-1',
          'container'      => false,
          'menu_id'        => 'site-header-nav-menu',
          'menu_class'     => 'site-header-nav-menu',
          'walker'         => new DogInvoice_Nav_Walker(),
          'fallback_cb'    => false,
          'depth'          => 1,
        )
      );
      ?>

      <div class="site-header-nav-actions">
        <a
          class="site-header-nav-actions-login btn"
          size="sm"
          color="transparent"
          href="<?php echo esc_url(doganswer_app_url('login')); ?>">
          <span class="btn-title">Zaloguj się</span>
        </a>
        <?php // Na telefonie i tablecie zamiast „Rejestracja” jest jeden przycisk „Zaloguj”. ?>
        <a
          class="site-header-nav-actions-login-mobile btn"
          size="sm"
          color="green"
          href="<?php echo esc_url(doganswer_app_url('login')); ?>">
          <span class="btn-title">Zaloguj</span>
        </a>
        <a
          class="site-header-nav-actions-register btn"
          size="sm"
          color="green"
          href="<?php echo esc_url(doganswer_app_url('signup')); ?>">
          <span class="btn-title">Załóż konto</span>
        </a>
      </div>

      <button
        class="site-header-nav-hamburger"
        type="button"
        aria-label="Otwórz menu"
        aria-expanded="false"
        aria-controls="site-header-mobile">
        <div class="bars" id="bar1"></div>
        <div class="bars" id="bar2"></div>
        <div class="bars" id="bar3"></div>
      </button>
      <?php endif; ?>
    </nav>

    <?php if (! $landing_simple_header) : ?>

    <div
      class="site-header-mobile"
      id="site-header-mobile"
      aria-hidden="true">
      <?php
      wp_nav_menu(
        array(
          'theme_location' => 'menu-1',
          'container'      => false,
          'menu_id'        => 'site-header-mobile-menu',
          'menu_class'     => 'site-header-mobile-menu',
          'walker'         => new DogInvoice_Nav_Walker('site-header-mobile-menu-item', 'site-header-mobile-menu-item-link'),
          'fallback_cb'    => false,
          'depth'          => 1,
        )
      );
      ?>
      <div class="site-header-mobile-actions">
        <a
          class="site-header-mobile-actions-login btn"
          size="sm"
          color="white"
          href="<?php echo esc_url(doganswer_app_url('login')); ?>">
          <span class="btn-title">Zaloguj się</span>
        </a>
        <a
          class="site-header-mobile-actions-register btn"
          size="sm"
          color="green"
          href="<?php echo esc_url(doganswer_app_url('signup')); ?>">
          <span class="btn-title">Załóż konto</span>
        </a>
      </div>
    </div>
    <?php endif; ?>
  </header>

  <div data-barba="container" data-barba-namespace="default">
