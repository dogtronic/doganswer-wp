<?php
/**
 * Front page: odtwarzacz przykładowej rozmowy.
 *
 * Nagrania leżą w src/assets/audio/, przełączanie i odtwarzanie obsługuje
 * src/js/call-demo.js, wygląd src/scss/_call-demo.scss.
 *
 * Żeby dodać rozmowę: wgraj plik mp3 i dopisz pozycję do $call_demo_calls.
 * „duration” to długość nagrania w sekundach (widać ją, zanim plik się pobierze).
 *
 * @package doginvoice
 */

$call_demo_audio = get_template_directory_uri() . '/src/assets/audio';
$call_demo_phone = doganswer_demo_phone();

$call_demo_calls = array(
	array(
		'id'       => 'warsztat',
		'label'    => 'Warsztat samochodowy',
		'file'     => 'demo-rozmowa-warsztat.mp3',
		'duration' => 135,
	),
	array(
		'id'       => 'zarzadca',
		'label'    => 'Zarządca nieruchomości',
		'file'     => 'demo-rozmowa-zarzadca.mp3',
		'duration' => 100,
	),
);

$call_demo_time = static function ( $seconds ) {
	return sprintf( '%d:%02d', floor( $seconds / 60 ), $seconds % 60 );
};
$call_demo_first = $call_demo_calls[0];
?>
<div class="call-demo" data-call-demo>
  <div class="call-demo-player">
    <div class="badge badge--green">
      <span class="badge-text">Prawdziwe nagranie</span>
    </div>
    <h2 class="call-demo-title typography--h3">Posłuchaj, jak agent odbiera telefon</h2>

    <div class="call-demo-tabs" role="group" aria-label="Wybierz rozmowę">
      <?php foreach ( $call_demo_calls as $call_index => $call ) : ?>
        <button
          type="button"
          class="call-demo-tab typography--body-sm<?php echo 0 === $call_index ? ' is-active' : ''; ?>"
          aria-pressed="<?php echo 0 === $call_index ? 'true' : 'false'; ?>"
          data-call="<?php echo esc_attr( $call['id'] ); ?>"
          data-src="<?php echo esc_url( $call_demo_audio . '/' . $call['file'] ); ?>"
          data-duration="<?php echo esc_attr( $call['duration'] ); ?>">
          <?php echo esc_html( $call['label'] ); ?>
        </button>
      <?php endforeach; ?>
    </div>

    <div class="call-demo-controls">
      <button type="button" class="call-demo-play" data-call-play aria-label="Odtwórz rozmowę">
        <svg class="call-demo-play-icon call-demo-play-icon--play" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4l13 8-13 8V4Z" fill="currentColor" /></svg>
        <svg class="call-demo-play-icon call-demo-play-icon--pause" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4h4v16H6V4Zm8 0h4v16h-4V4Z" fill="currentColor" /></svg>
      </button>
      <input
        class="call-demo-seek"
        type="range"
        min="0"
        max="<?php echo esc_attr( $call_demo_first['duration'] ); ?>"
        value="0"
        step="1"
        data-call-seek
        aria-label="Pozycja w nagraniu" />
      <span class="call-demo-time ff-special typography--body-sm">
        <span data-call-current>0:00</span> / <span data-call-total><?php echo esc_html( $call_demo_time( $call_demo_first['duration'] ) ); ?></span>
      </span>
    </div>
    <audio preload="none" src="<?php echo esc_url( $call_demo_audio . '/' . $call_demo_first['file'] ); ?>" data-call-audio></audio>

    <p class="call-demo-live typography--body-md">
      Wolisz sprawdzić sam? Zadzwoń:
      <a class="call-demo-live-number ff-special" href="tel:<?php echo esc_attr( $call_demo_phone['tel'] ); ?>"><?php echo esc_html( $call_demo_phone['label'] ); ?></a>
    </p>
  </div>

</div>
