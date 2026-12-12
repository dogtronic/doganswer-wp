<?php
/**
 * Front page section: aplikacja mobilna (iOS i Android)
 *
 * Teksty i adresy sklepów: pola „Aplikacja mobilna” (inc/doganswer.php,
 * doganswer_acf_app_fields()). Ekrany w telefonach to ilustracja narysowana
 * w HTML i CSS (src/scss/_app.scss), nie zrzuty z aplikacji: przykładowe
 * rozmowy są w tablicy niżej.
 *
 * @package doginvoice
 */

$app_title   = (string) get_field( 'app_title' );
$app_ios     = (string) get_field( 'app_ios_url' );
$app_android = (string) get_field( 'app_android_url' );

if ( '' === $app_title || ( '' === $app_ios && '' === $app_android ) ) {
	return;
}

$app_badge       = (string) get_field( 'app_badge' );
$app_description = (string) get_field( 'app_description' );
$app_points      = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) get_field( 'app_points' ) ) ) );

// Przykładowe rozmowy na ekranie telefonu.
$app_calls = array(
	array(
		'who'     => '+48 601 *** 214',
		'when'    => 'dziś, 14:32',
		'summary' => 'Wymiana klocków hamulcowych, prosi o termin w czwartek.',
		'new'     => true,
	),
	array(
		'who'     => '+48 512 *** 870',
		'when'    => 'dziś, 11:05',
		'summary' => 'Pyta o wycenę przeglądu przed zakupem auta.',
		'new'     => true,
	),
	array(
		'who'     => '+48 698 *** 033',
		'when'    => 'wczoraj, 18:47',
		'summary' => 'Odbiór auta po naprawie, przyjedzie w piątek rano.',
		'new'     => false,
	),
	array(
		'who'     => '+48 730 *** 596',
		'when'    => 'wczoraj, 9:12',
		'summary' => 'Stuki w zawieszeniu, chce umówić diagnostykę.',
		'new'     => false,
	),
);
?>
    <!-- ===== APLIKACJA MOBILNA ===== -->
    <section id="aplikacja" class="app-section max-width" aria-labelledby="app-title">
      <div class="app-section-content">
        <?php if ( '' !== $app_badge ) : ?>
          <div class="badge badge--light" data-aos="fade-up">
            <span class="badge-text"><?php echo esc_html( $app_badge ); ?></span>
          </div>
        <?php endif; ?>
        <h2 id="app-title" class="app-section-title typography--h2" data-remove-orphans data-aos="fade-up">
          <?php echo esc_html( $app_title ); ?>
        </h2>
        <?php if ( '' !== $app_description ) : ?>
          <p class="app-section-description typography--body-lg" data-remove-orphans data-aos="fade-up">
            <?php echo esc_html( $app_description ); ?>
          </p>
        <?php endif; ?>

        <?php if ( $app_points ) : ?>
          <ul class="app-section-points typography--body-md" data-aos="fade-up">
            <?php foreach ( $app_points as $app_point ) : ?>
              <li><?php echo esc_html( $app_point ); ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <div class="app-section-stores" data-aos="fade-up">
          <?php if ( '' !== $app_ios ) : ?>
            <a class="app-store no-hover-effect" href="<?php echo esc_url( $app_ios ); ?>" target="_blank" rel="noopener">
              <svg class="app-store-icon" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.152 6.896c-.948 0-2.415-1.078-3.96-1.04-2.04.027-3.91 1.183-4.961 3.014-2.117 3.675-.546 9.103 1.519 12.09 1.013 1.454 2.208 3.09 3.792 3.039 1.52-.065 2.09-.987 3.935-.987 1.831 0 2.35.987 3.96.948 1.637-.026 2.676-1.48 3.676-2.948 1.156-1.688 1.636-3.325 1.662-3.415-.039-.013-3.182-1.221-3.22-4.857-.026-3.04 2.48-4.494 2.597-4.559-1.429-2.09-3.623-2.324-4.39-2.376-2-.156-3.675 1.09-4.61 1.09zM15.53 3.83c.843-1.012 1.4-2.427 1.245-3.83-1.207.052-2.662.805-3.532 1.818-.78.896-1.454 2.338-1.273 3.714 1.338.104 2.715-.688 3.559-1.701"/></svg>
              <span class="app-store-text">
                <span class="app-store-caption">Pobierz z</span>
                <span class="app-store-name">App Store</span>
              </span>
            </a>
          <?php endif; ?>
          <?php if ( '' !== $app_android ) : ?>
            <a class="app-store no-hover-effect" href="<?php echo esc_url( $app_android ); ?>" target="_blank" rel="noopener">
              <svg class="app-store-icon" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5.2 2.4c-.7-.4-1.5.1-1.5.9v17.4c0 .8.8 1.3 1.500.9l15.300-8.700c.7-.4.7-1.400 0-1.800L5.2 2.400z"/></svg>
              <span class="app-store-text">
                <span class="app-store-caption">Pobierz z</span>
                <span class="app-store-name">Google Play</span>
              </span>
            </a>
          <?php endif; ?>
        </div>
      </div>

      <?php // Ilustracja: dwa telefony z przykładowymi ekranami. Dla czytników ekranu jeden opis. ?>
      <div class="app-section-visual" role="img" aria-label="Aplikacja Doganswer w telefonie: lista połączeń i podsumowanie rozmowy" data-aos="fade-up" data-aos-delay="100">
        <div class="app-phone app-phone--back" aria-hidden="true">
          <div class="app-phone-screen">
            <div class="app-phone-bar"><span>9:41</span><span class="app-phone-island"></span><span class="app-phone-signal"></span></div>
            <p class="app-phone-heading">Połączenia</p>
            <ul class="app-calls">
              <?php foreach ( $app_calls as $app_call ) : ?>
                <li class="app-call<?php echo $app_call['new'] ? ' app-call--new' : ''; ?>">
                  <span class="app-call-who"><?php echo esc_html( $app_call['who'] ); ?></span>
                  <span class="app-call-when"><?php echo esc_html( $app_call['when'] ); ?></span>
                  <span class="app-call-summary"><?php echo esc_html( $app_call['summary'] ); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>

        <div class="app-phone app-phone--front" aria-hidden="true">
          <div class="app-phone-screen">
            <div class="app-phone-bar"><span>9:41</span><span class="app-phone-island"></span><span class="app-phone-signal"></span></div>
            <p class="app-phone-back-link">‹ Połączenia</p>
            <p class="app-phone-heading"><?php echo esc_html( $app_calls[0]['who'] ); ?></p>
            <p class="app-phone-meta"><?php echo esc_html( $app_calls[0]['when'] ); ?> · 2 min 15 s</p>

            <div class="app-card">
              <p class="app-card-label">Podsumowanie</p>
              <p class="app-card-text">Klient prosi o wymianę klocków hamulcowych z przodu. Pasuje mu czwartek po 15:00. Prosi o telefon z potwierdzeniem.</p>
            </div>

            <div class="app-player">
              <span class="app-player-play"></span>
              <span class="app-player-wave">
                <?php foreach ( array( 30, 55, 80, 45, 95, 60, 35, 70, 100, 50, 75, 40, 85, 55, 30, 65, 90, 45, 60, 35, 50, 25 ) as $app_bar_index => $app_bar ) : ?>
                  <i<?php echo $app_bar_index < 8 ? ' class="is-played"' : ''; ?> style="height: <?php echo esc_attr( $app_bar ); ?>%"></i>
                <?php endforeach; ?>
              </span>
              <span class="app-player-time">0:48</span>
            </div>

            <div class="app-card app-card--plain">
              <p class="app-card-label">Zapis rozmowy</p>
              <p class="app-line app-line--agent"><span>Agent</span>Dzień dobry, warsztat samochodowy. W czym mogę pomóc?</p>
              <p class="app-line"><span>Dzwoniący</span>Chciałbym umówić wymianę klocków hamulcowych.</p>
              <p class="app-line app-line--agent"><span>Agent</span>Jasne. Jaki to samochód i kiedy Panu pasuje?</p>
            </div>
          </div>
        </div>
      </div>
    </section>
