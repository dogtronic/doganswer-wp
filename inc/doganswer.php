<?php
/**
 * Doganswer: adresy i numer wspólne dla nagłówka, stopki i strony głównej
 * oraz pola sekcji „Jak to działa” (template-parts/front-page/how.php).
 *
 * @package doginvoice
 */

/**
 * Adres w aplikacji Doganswer.
 *
 * @param string $path 'signup' albo 'login'.
 * @return string
 */
function doganswer_app_url( $path = 'signup' ) {
	return 'https://app.doganswer.com/' . ltrim( $path, '/' );
}

/**
 * Numer demo, pod którym odbiera agent: „tel” do linku, „label” do wyświetlenia.
 *
 * @return array{tel: string, label: string}
 */
function doganswer_demo_phone() {
	return array(
		'tel'   => '+48732126419',
		'label' => '+48 732 126 419',
	);
}

/**
 * Pola sekcji „Jak to działa” na stronie głównej.
 */
function doganswer_acf_how_fields() {
	if ( ! function_exists( 'doginvoice_acf_front_section' ) ) {
		return;
	}

	doginvoice_acf_front_section(
		array(
			'key'    => 'group_doginvoice_how',
			'title'  => 'Front Page — Jak to działa',
			'fields' => array(
				array(
					'key'   => 'field_doginvoice_how_badge',
					'label' => 'Tekst odznaki (badge)',
					'name'  => 'how_badge',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_how_title',
					'label' => 'Nagłówek (H2)',
					'name'  => 'how_title',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_how_description',
					'label' => 'Opis',
					'name'  => 'how_description',
					'type'  => 'textarea',
					'rows'  => 2,
				),
				array(
					'key'          => 'field_doginvoice_how_steps',
					'label'        => 'Kroki',
					'name'         => 'how_steps',
					'type'         => 'repeater',
					'layout'       => 'block',
					'min'          => 2,
					'max'          => 4,
					'button_label' => 'Dodaj krok',
					'sub_fields'   => array(
						array(
							'key'      => 'field_doginvoice_how_step_title',
							'label'    => 'Tytuł',
							'name'     => 'title',
							'type'     => 'text',
							'required' => 1,
						),
						array(
							'key'   => 'field_doginvoice_how_step_description',
							'label' => 'Opis',
							'name'  => 'description',
							'type'  => 'textarea',
							'rows'  => 3,
						),
						array(
							'key'          => 'field_doginvoice_how_step_code',
							'label'        => 'Kod pod opisem',
							'name'         => 'code',
							'type'         => 'text',
							'instructions' => 'Opcjonalnie, np. kod przekierowania **21*numer#.',
						),
					),
				),
				array(
					'key'          => 'field_doginvoice_how_cta_label',
					'label'        => 'Tekst przycisku pod krokami',
					'name'         => 'how_cta_label',
					'type'         => 'text',
					'instructions' => 'Puste = bez przycisku. Przycisk prowadzi do rejestracji.',
					'wrapper'      => array( 'width' => '40' ),
				),
				array(
					'key'     => 'field_doginvoice_how_cta_note',
					'label'   => 'Dopisek pod przyciskiem',
					'name'    => 'how_cta_note',
					'type'    => 'text',
					'wrapper' => array( 'width' => '60' ),
				),
			),
		)
	);
}
add_action( 'acf/init', 'doganswer_acf_how_fields' );

/**
 * Pola sekcji „Aplikacja mobilna” na stronie głównej
 * (template-parts/front-page/app.php).
 */
function doganswer_acf_app_fields() {
	if ( ! function_exists( 'doginvoice_acf_front_section' ) ) {
		return;
	}

	doginvoice_acf_front_section(
		array(
			'key'    => 'group_doginvoice_app',
			'title'  => 'Front Page — Aplikacja mobilna',
			'fields' => array(
				array(
					'key'   => 'field_doganswer_app_badge',
					'label' => 'Tekst odznaki (badge)',
					'name'  => 'app_badge',
					'type'  => 'text',
				),
				array(
					'key'          => 'field_doganswer_app_title',
					'label'        => 'Nagłówek (H2)',
					'name'         => 'app_title',
					'type'         => 'text',
					'instructions' => 'Puste = sekcja się nie wyświetla.',
				),
				array(
					'key'   => 'field_doganswer_app_description',
					'label' => 'Opis',
					'name'  => 'app_description',
					'type'  => 'textarea',
					'rows'  => 2,
				),
				array(
					'key'          => 'field_doganswer_app_points',
					'label'        => 'Punkty',
					'name'         => 'app_points',
					'type'         => 'textarea',
					'rows'         => 4,
					'instructions' => 'Jeden punkt w linii.',
				),
				array(
					'key'     => 'field_doganswer_app_ios_url',
					'label'   => 'Adres w App Store',
					'name'    => 'app_ios_url',
					'type'    => 'url',
					'wrapper' => array( 'width' => '50' ),
				),
				array(
					'key'     => 'field_doganswer_app_android_url',
					'label'   => 'Adres w Google Play',
					'name'    => 'app_android_url',
					'type'    => 'url',
					'wrapper' => array( 'width' => '50' ),
				),
			),
		)
	);
}
add_action( 'acf/init', 'doganswer_acf_app_fields' );

/**
 * Treści odziedziczone po motywie Doginvoice: blog, słowniczek KSeF, landingi.
 * Doganswer ich nie używa, więc ich adresy zwracają 404 i nie trafiają do mapy
 * witryny. Podstrony (Cennik, Integracje, Box itd.) są wyłączone jako szkice.
 *
 * @return string[]
 */
function doganswer_disabled_post_types() {
	return array( 'post', 'ksef_term', 'landing', 'changelog' );
}

function doganswer_disable_inherited_content() {
	if ( is_admin() || is_preview() ) {
		return;
	}

	$types = doganswer_disabled_post_types();

	if ( is_singular( $types ) || is_post_type_archive( $types ) || is_home() || is_category() || is_tag() || is_author() || is_date() || is_tax() ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'doganswer_disable_inherited_content', 1 );

function doganswer_sitemap_exclude_post_type( $excluded, $post_type ) {
	return $excluded || in_array( $post_type, doganswer_disabled_post_types(), true );
}
add_filter( 'wpseo_sitemap_exclude_post_type', 'doganswer_sitemap_exclude_post_type', 10, 2 );

add_filter( 'wpseo_sitemap_exclude_taxonomy', '__return_true' );
add_filter( 'wpseo_sitemap_exclude_author', '__return_empty_array' );
