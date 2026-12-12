<?php
/**
 * Front page section: Jak to działa (kroki)
 *
 * Wygląd kroków wspólny z landingami (.lp-steps w src/scss/_landing.scss).
 * Pola: inc/doganswer.php, doganswer_acf_how_fields().
 *
 * @package doginvoice
 */

$how_steps = array_values( array_filter( (array) get_field( 'how_steps' ) ) );

if ( ! $how_steps ) {
	return;
}

$how_cta_label = (string) get_field( 'how_cta_label' );
$how_cta_note  = (string) get_field( 'how_cta_note' );
?>
    <!-- ===== JAK TO DZIAŁA ===== -->
    <section id="jak-to-dziala" class="lp-section max-width" aria-labelledby="how-title">
      <?php
      doginvoice_landing_head(
        array(
          'badge'       => get_field( 'how_badge' ),
          'title'       => get_field( 'how_title' ),
          'description' => get_field( 'how_description' ),
        ),
        'how-title'
      );
      ?>

      <ol class="lp-steps lp-steps--<?php echo esc_attr( count( $how_steps ) ); ?>">
        <?php foreach ( $how_steps as $how_index => $how_step ) : ?>
          <li class="lp-step" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( $how_index * 100 ); ?>">
            <span class="lp-step-number" aria-hidden="true"><?php echo esc_html( $how_index + 1 ); ?></span>
            <h3 class="lp-step-title typography--h4"><?php echo esc_html( $how_step['title'] ?? '' ); ?></h3>
            <?php if ( ! empty( $how_step['description'] ) ) : ?>
              <p class="lp-step-description typography--body-md" data-remove-orphans>
                <?php echo esc_html( $how_step['description'] ); ?>
              </p>
            <?php endif; ?>
            <?php if ( ! empty( $how_step['code'] ) ) : ?>
              <code class="how-code"><?php echo esc_html( $how_step['code'] ); ?></code>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ol>

      <?php if ( '' !== $how_cta_label ) : ?>
        <div class="how-cta" data-aos="fade-up">
          <a href="<?php echo esc_url( doganswer_app_url( 'signup' ) ); ?>" class="btn" size="bg" color="green">
            <span class="btn-title"><?php echo esc_html( $how_cta_label ); ?></span>
          </a>
          <?php if ( '' !== $how_cta_note ) : ?>
            <span class="typography--body-sm"><?php echo esc_html( $how_cta_note ); ?></span>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </section>
