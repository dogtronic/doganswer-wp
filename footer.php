<?php

/**
 * The footer for this theme
 *
 * Contains the site footer (CTA + nav columns), all front-page
 * scripts, wp_footer(), and the closing </body></html>.
 * Shared by every template via get_footer().
 *
 * @package doginvoice
 */

// Sekcja CTA nad stopką: strona główna, Cennik, Integracje i landing Doginvoice Box (inne treści).
$footer_cta = null;
if (is_front_page() || is_page_template(array('template-pricing.php', 'template-integrations.php'))) {
  $footer_cta = array(
    'badge'       => 'PRZETESTUJ ZA DARMO',
    'title'       => 'Każdy klient się dodzwoni',
    'description' => 'A Ty dostaniesz podsumowanie każdej rozmowy.',
    'button'      => 'Załóż konto za darmo',
    'url'         => doganswer_app_url('signup'),
    'new_tab'     => false,
    'track'       => '',
  );
} elseif (is_page_template('page-doginvoice-box.php')) {
  $footer_cta = array(
    'badge'       => 'PRZEDSPRZEDAŻ',
    'title'       => 'Postaw Box na biurku i słuchaj jak zarabiasz',
    'description' => 'Zamów Doginvoice Box w przedsprzedaży.',
    'button'      => 'Zamów Doginvoice Box',
    // Adres sklepu ustawia page-doginvoice-box.php; bez niego przewijamy do sekcji #kup.
    'url'         => get_query_var('box_buy_url', '#kup'),
    'new_tab'     => false,
    'track'       => 'stopka', // Box_Order_Click: src/js/box.js
  );
} elseif (is_singular('landing')) {
  // Landing kampanii: treść z zakładki „Zakończenie”, przycisk wspólny dla całej strony.
  $landing_cta = doginvoice_landing_cta();
  $footer_cta  = array(
    'badge'       => (string) get_field('lp_final_badge'),
    'title'       => (string) get_field('lp_final_title'),
    'description' => (string) get_field('lp_final_description'),
    'button'      => $landing_cta['label'],
    'url'         => $landing_cta['url'],
    'new_tab'     => $landing_cta['new_tab'],
    'track'       => '',
    'landing'     => true,
  );
  if ('' === $footer_cta['title']) {
    $footer_cta = null;
  }
}
?>
<footer class="footer">
  <div class="footer__background"></div>
  <?php if ($footer_cta) : ?>
    <div class="footer-section max-width" aria-labelledby="cta-title">
      <?php if ($footer_cta['badge']) : ?>
      <div class="footer-section-badge badge badge--dark" data-aos="fade-up">
        <span class="badge-text"><?php echo esc_html($footer_cta['badge']); ?></span>
      </div>
      <?php endif; ?>
      <h2
        id="cta-title"
        class="footer-section-title typography--h2"
        data-aos="fade-up">
        <?php echo esc_html($footer_cta['title']); ?>
      </h2>
      <p
        class="footer-section-description typography--body-lg"
        data-aos="fade-up"
        data-remove-orphans>
        <?php echo esc_html($footer_cta['description']); ?>
      </p>
      <a
        href="<?php echo esc_url($footer_cta['url']); ?>"
        <?php echo $footer_cta['new_tab'] ? 'target="_blank"' : ''; ?>
        <?php echo $footer_cta['track'] ? 'data-box-order="' . esc_attr($footer_cta['track']) . '"' : ''; ?>
        <?php echo ! empty($footer_cta['landing']) ? 'data-lp-cta="zakonczenie"' : ''; ?>
        class="footer-section-button btn"
        size="bg"
        color="green">
        <span class="btn-title"><?php echo esc_html($footer_cta['button']); ?></span>
      </a>

      <div class="footer__gradient">
        <svg
          width="1212"
          height="387"
          viewBox="0 0 1212 387"
          fill="none"
          xmlns="http://www.w3.org/2000/svg">
          <g filter="url(#filter0_f_452_13256)">
            <ellipse
              cx="605.8"
              cy="193.3"
              rx="548"
              ry="135.5"
              fill="#100C45" />
          </g>
          <g filter="url(#filter1_f_452_13256)">
            <ellipse
              cx="605.8"
              cy="193.3"
              rx="389"
              ry="63.5"
              fill="#1F1A61" />
          </g>
          <g filter="url(#filter2_f_452_13256)">
            <ellipse
              cx="605.798"
              cy="193.3"
              rx="263.493"
              ry="38.6232"
              fill="#5247FF" />
          </g>
          <g filter="url(#filter3_f_452_13256)">
            <ellipse
              cx="605.801"
              cy="193.299"
              rx="189.136"
              ry="20.6027"
              fill="#A9A3FF" />
          </g>
          <g filter="url(#filter4_f_452_13256)">
            <ellipse
              cx="605.8"
              cy="193.299"
              rx="75.8673"
              ry="13.4618"
              fill="#DDE2FF" />
          </g>
          <defs>
            <filter
              id="filter0_f_452_13256"
              x="-0.00019455"
              y="-0.00019455"
              width="1211.6"
              height="386.6"
              filterUnits="userSpaceOnUse"
              color-interpolation-filters="sRGB">
              <feFlood flood-opacity="0" result="BackgroundImageFix" />
              <feBlend
                mode="normal"
                in="SourceGraphic"
                in2="BackgroundImageFix"
                result="shape" />
              <feGaussianBlur
                stdDeviation="28.9"
                result="effect1_foregroundBlur_452_13256" />
            </filter>
            <filter
              id="filter1_f_452_13256"
              x="159"
              y="71.9998"
              width="893.6"
              height="242.6"
              filterUnits="userSpaceOnUse"
              color-interpolation-filters="sRGB">
              <feFlood flood-opacity="0" result="BackgroundImageFix" />
              <feBlend
                mode="normal"
                in="SourceGraphic"
                in2="BackgroundImageFix"
                result="shape" />
              <feGaussianBlur
                stdDeviation="28.9"
                result="effect1_foregroundBlur_452_13256" />
            </filter>
            <filter
              id="filter2_f_452_13256"
              x="282.206"
              y="94.5768"
              width="647.185"
              height="197.446"
              filterUnits="userSpaceOnUse"
              color-interpolation-filters="sRGB">
              <feFlood flood-opacity="0" result="BackgroundImageFix" />
              <feBlend
                mode="normal"
                in="SourceGraphic"
                in2="BackgroundImageFix"
                result="shape" />
              <feGaussianBlur
                stdDeviation="30.05"
                result="effect1_foregroundBlur_452_13256" />
            </filter>
            <filter
              id="filter3_f_452_13256"
              x="370.065"
              y="126.096"
              width="471.471"
              height="134.405"
              filterUnits="userSpaceOnUse"
              color-interpolation-filters="sRGB">
              <feFlood flood-opacity="0" result="BackgroundImageFix" />
              <feBlend
                mode="normal"
                in="SourceGraphic"
                in2="BackgroundImageFix"
                result="shape" />
              <feGaussianBlur
                stdDeviation="23.3"
                result="effect1_foregroundBlur_452_13256" />
            </filter>
            <filter
              id="filter4_f_452_13256"
              x="501.933"
              y="151.837"
              width="207.734"
              height="82.9238"
              filterUnits="userSpaceOnUse"
              color-interpolation-filters="sRGB">
              <feFlood flood-opacity="0" result="BackgroundImageFix" />
              <feBlend
                mode="normal"
                in="SourceGraphic"
                in2="BackgroundImageFix"
                result="shape" />
              <feGaussianBlur
                stdDeviation="14"
                result="effect1_foregroundBlur_452_13256" />
            </filter>
          </defs>
        </svg>
      </div>
    </div>
  <?php endif; ?>
  <div class="footer-panel">
    <div class="footer-panel-main">
      <div class="footer-content">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-content-logo no-hover-effect">
          <img src="<?php echo esc_url(doginvoice_asset_url('/src/assets/images/doganswer/logo.svg')); ?>" alt="Doganswer" width="224" height="35" loading="lazy" />
        </a>
        <p
          class="footer-content-description typography--body-md"
          data-remove-orphans>
          Agent głosowy AI dla Ciebie lub Twojej firmy. Odbiera telefon,
          zbiera informacje i wysyła podsumowanie. 24/7.
        </p>
      </div>

      <nav class="footer-nav" aria-label="Stopka">
        <div class="footer-nav-col">
          <p class="footer-nav-col-title">Produkt</p>
          <?php
          wp_nav_menu(
            array(
              'theme_location' => 'menu-1',
              'container'      => false,
              'menu_id'        => 'footer-nav-menu',
              'menu_class'     => 'footer-nav-col-list',
              'walker'         => new DogInvoice_Nav_Walker('', 'no-hover-effect'),
              'fallback_cb'    => false,
              'depth'          => 1,
            )
          );
          ?>
        </div>
        <div class="footer-nav-col">
          <p class="footer-nav-col-title">Informacje</p>
          <?php
          // Menu „Informacje” (Wygląd > Menu): polityka prywatności, regulamin, kontakt.
          wp_nav_menu(
            array(
              'menu'        => 'Informacje',
              'container'   => false,
              'menu_id'     => 'footer-info-menu',
              'menu_class'  => 'footer-nav-col-list',
              'walker'      => new DogInvoice_Nav_Walker('', 'no-hover-effect'),
              'fallback_cb' => false,
              'depth'       => 1,
            )
          );
          ?>
        </div>
        <div class="footer-nav-col">
          <p class="footer-nav-col-title">Konto</p>
          <ul class="footer-nav-col-list">
            <li><a class="no-hover-effect" href="<?php echo esc_url(doganswer_app_url('login')); ?>">Zaloguj się</a></li>
            <li><a class="no-hover-effect" href="<?php echo esc_url(doganswer_app_url('signup')); ?>">Załóż konto</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <div class="footer-bottom">
      <span class="footer-bottom-copyright typography--body-md">© <?php echo esc_html(wp_date('Y')); ?> Doganswer. Wszelkie prawa zastrzeżone.</span>
      <p class="footer-bottom-credit typography--body-md">
        Stworzone przez
        <span class="footer-bottom-credit-link-wrap">
          <a
            class="footer-bottom-credit-link"
            href="https://dogtronic.io"
            target="_blank"
            rel="noopener noreferrer">Dogtronic Labs.</a>
        </span>
      </p>
    </div>
  </div>
</footer>

<?php
$organization_schema = array(
  '@context' => 'https://schema.org',
  '@type'    => 'Organization',
  'name'     => get_bloginfo('name'),
  'url'      => home_url('/'),
  'logo'     => get_template_directory_uri() . '/src/assets/images/doganswer/logo.svg',
);
?>
<script type="application/ld+json">
  <?php echo wp_json_encode($organization_schema, JSON_UNESCAPED_UNICODE); ?>
</script>



<?php
// Landing Doginvoice Box nie używa sliderów, Lottie, tooltipów, cennika ani
// modali, więc ładuje tylko część skryptów. Flaga __lightScripts wyłącza
// wtedy przejścia Barby (src/js/page-transitions.js): wyjście z Boxa to
// zwykłe przeładowanie, dzięki czemu kolejna strona dostaje komplet skryptów.
$light_scripts = is_page_template( 'page-doginvoice-box.php' );
if ( $light_scripts ) :
?>
<script>window.__lightScripts = true;</script>
<?php elseif ( doginvoice_landing_setting( 'lp_simple_header', true ) ) : ?>
<?php // Landing z uproszczonym nagłówkiem: Barba podmienia tylko treść, więc po
      // przejściu na inną stronę nagłówek zostałby bez menu. Stąd zwykłe przeładowanie. ?>
<script>window.__noPageTransitions = true;</script>
<?php endif; ?>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/vendor/gsap.min.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/vendor/barba.umd.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/page-transitions.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/index.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/header.js' ) ); ?>" defer></script>
<?php if ( ! $light_scripts ) : ?>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/vendor/popper.min.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/vendor/tippy.umd.min.js' ) ); ?>" defer></script>
<?php endif; ?>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/vendor/ScrollTrigger.min.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/gsap-animations.js' ) ); ?>" defer></script>
<?php if ( ! $light_scripts ) : ?>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/vendor/swiper-bundle.min.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/pricing.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/demo-modal.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/call-demo.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/promo-modal.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/logos-swiper.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/features-swiper.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/integrations-swiper.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/testimonials-swiper.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/faq.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/offer-scenes.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/landing-countdown.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/landing-signup.js' ) ); ?>" defer></script>
<?php endif; ?>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/front-meta-events.js' ) ); ?>" defer></script>
<?php if ( ! $light_scripts ) : ?>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/post-toc.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/glossary.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/partner-calculator.js' ) ); ?>" defer></script>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/partner-meta-events.js' ) ); ?>" defer></script>
<?php endif; ?>
<script src="<?php echo esc_url( doginvoice_asset_url( '/src/js/box.js' ) ); ?>" defer></script>
<?php wp_footer(); ?>

</div> <!-- data-barba="container" data-barba-namespace="default" -->
</body> <!-- data-barba="wrapper" -->

</html>