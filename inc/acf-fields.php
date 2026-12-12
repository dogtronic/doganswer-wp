<?php
/**
 * ACF field group registrations for the front-page.php template.
 *
 * Fields are registered per section so front-page.php can be wired up
 * incrementally. All field keys are prefixed field_doginvoice_ to avoid
 * collisions with fields added elsewhere.
 *
 * @package doginvoice
 */

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
	return;
}

add_action( 'acf/init', 'doginvoice_acf_hero_fields' );
add_action( 'acf/init', 'doginvoice_acf_features_fields' );
add_action( 'acf/init', 'doginvoice_acf_why_us_fields' );
add_action( 'acf/init', 'doginvoice_acf_pricing_fields' );
add_action( 'acf/init', 'doginvoice_acf_faq_fields' );
add_action( 'acf/init', 'doginvoice_acf_blog_page_fields' );
add_action( 'acf/init', 'doginvoice_acf_post_fields' );
add_action( 'acf/init', 'doginvoice_acf_notfound_fields' );
add_action( 'acf/init', 'doginvoice_acf_text_page_fields' );
add_action( 'acf/init', 'doginvoice_acf_contact_page_fields' );
// Po zebraniu sekcji strony głównej (funkcje wyżej) składa je w jedną grupę.
add_action( 'acf/init', 'doginvoice_acf_front_page_group', 20 );

/**
 * Sekcje strony głównej w kolejności, w jakiej widać je na stronie:
 * klucz grupy sekcji => nazwa zakładki w edycji strony głównej.
 *
 * Zmiana kolejności sekcji w front-page.php wymaga zmiany kolejności tutaj.
 *
 * @return array<string, string>
 */
function doginvoice_acf_front_tabs() {
	return array(
		'group_doginvoice_hero'     => '1. Góra strony (hero)',
		'group_doginvoice_why_us'   => '2. Znasz to? (problem)',
		'group_doginvoice_how'      => '3. Jak to działa',
		'group_doginvoice_features' => '4. Funkcje',
		'group_doginvoice_app'      => '5. Aplikacja mobilna',
		'group_doginvoice_pricing'  => '6. Cennik',
		'group_doginvoice_faq'      => '7. FAQ',
	);
}

/**
 * Zapamiętuje pola jednej sekcji strony głównej zamiast rejestrować dla niej
 * osobną ramkę. Wywołana bez argumentu zwraca zebrane sekcje.
 *
 * @param array|null $group Definicja grupy pól sekcji.
 * @return array[] Zebrane sekcje: klucz grupy => definicja.
 */
function doginvoice_acf_front_section( $group = null ) {
	static $sections = array();

	if ( is_array( $group ) ) {
		$sections[ $group['key'] ] = $group;
	}

	return $sections;
}

/**
 * Jedna ramka „Strona główna” w edycji strony głównej: każda sekcja to
 * zakładka po lewej, w kolejności ze strony. Wcześniej każda sekcja miała
 * własną ramkę, a ich kolejność zależała od ustawień ekranu użytkownika.
 *
 * Klucze i nazwy pól się nie zmieniają, więc zapisane treści zostają.
 * Dawne zakładki wewnątrz sekcji („Nagłówek sekcji”, „Plany”…) są teraz
 * śródtytułami (styl: doginvoice_acf_front_admin_css()).
 */
function doginvoice_acf_front_page_group() {
	$sections = doginvoice_acf_front_section();
	$fields   = array();

	foreach ( doginvoice_acf_front_tabs() as $group_key => $tab_label ) {
		if ( empty( $sections[ $group_key ] ) ) {
			continue;
		}

		$slug     = str_replace( 'group_doginvoice_', '', $group_key );
		$fields[] = array(
			'key'       => 'field_doginvoice_front_tab_' . $slug,
			'label'     => $tab_label,
			'type'      => 'tab',
			'placement' => 'left',
		);

		foreach ( $sections[ $group_key ]['fields'] as $field ) {
			// Dawna zakładka wewnątrz sekcji staje się zwykłym śródtytułem:
			// zakładki ACF nie mogą być zagnieżdżone.
			if ( 'tab' === ( $field['type'] ?? '' ) ) {
				$field = array(
					'key'     => $field['key'],
					'label'   => $field['label'],
					'type'    => 'message',
					'message' => '',
					'wrapper' => array( 'class' => 'doginvoice-acf-subheading' ),
				);
			}
			$fields[] = $field;
		}
	}

	acf_add_local_field_group(
		array(
			'key'         => 'group_doginvoice_front_page',
			'title'       => 'Strona główna: treść sekcji (w kolejności ze strony)',
			'fields'      => $fields,
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 0,
			'position'    => 'acf_after_title',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Wszystkie sekcje strony głównej (front-page.php) w jednej ramce.',
		)
	);
}

/**
 * Hero section fields (front-page.php, <section class="hero">).
 */
function doginvoice_acf_hero_fields() {
	doginvoice_acf_front_section(
		array(
			'key'      => 'group_doginvoice_hero',
			'title'    => 'Front Page — Hero',
			'fields'   => array(
				array(
					'key'           => 'field_doginvoice_hero_title',
					'label'         => 'Nagłówek (H1)',
					'name'          => 'hero_title',
					'type'          => 'text',
					'default_value' => 'Panuj nad finansami firmy',
					'required'      => 1,
				),
				array(
					'key'           => 'field_doginvoice_hero_subtitle',
					'label'         => 'Podtytuł',
					'name'          => 'hero_subtitle',
					'type'          => 'textarea',
					'instructions'  => 'Dozwolone proste tagi HTML: &lt;strong&gt;, &lt;br /&gt;. Reszta zostanie oczyszczona przy wyświetlaniu.',
					'default_value' => 'To nie poczta głosowa. Agent rozmawia z dzwoniącym, dopytuje o szczegóły i wysyła Ci podsumowanie.',
					'rows'          => 4,
					'new_lines'     => '',
					'required'      => 1,
				),
				array(
					'key'   => 'field_doginvoice_hero_badge_tab',
					'label' => 'Dopisek pod przyciskami',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_doginvoice_hero_badge_time',
					'label'         => 'Duży tekst (opcjonalnie)',
					'name'          => 'hero_badge_time',
					'type'          => 'text',
					'default_value' => '',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_doginvoice_hero_badge_caption',
					'label'         => 'Dopisek',
					'name'          => 'hero_badge_caption',
					'type'          => 'text',
					'default_value' => '5 minut rozmów gratis. Bez podpinania karty.',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'   => 'field_doginvoice_hero_cta_tab',
					'label' => 'Przyciski CTA',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_doginvoice_hero_cta_primary',
					'label'         => 'Przycisk główny',
					'name'          => 'hero_cta_primary',
					'type'          => 'link',
					'instructions'  => 'Np. "Załóż konto za darmo" → https://app.doganswer.com/signup',
					'return_format' => 'array',
					'default_value' => array(
						'title'  => 'Załóż konto za darmo',
						'url'    => 'https://app.doganswer.com/signup',
						'target' => '',
					),
					'required'      => 1,
				),
				array(
					'key'           => 'field_doginvoice_hero_cta_demo',
					'label'         => 'Przycisk drugi',
					'name'          => 'hero_cta_demo',
					'type'          => 'link',
					'instructions'  => 'Np. "Zadzwoń i sprawdź" → tel:+48732126419',
					'return_format' => 'array',
					'default_value' => array(
						'title'  => 'Zadzwoń i sprawdź',
						'url'    => 'tel:+48732126419',
						'target' => '',
					),
					'required'      => 1,
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'    => 0,
			'position'      => 'normal',
			'style'         => 'default',
			'active'        => true,
			'description'   => 'Treść sekcji Hero na stronie głównej (front-page.php).',
		)
	);
}

/**
 * Features carousel fields (front-page.php, <section class="features">).
 */
function doginvoice_acf_features_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_features',
			'title'       => 'Front Page — Wszystkie funkcje',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_features_content_tab',
					'label' => 'Nagłówek sekcji',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_doginvoice_features_badge',
					'label' => 'Tekst odznaki (badge)',
					'name'  => 'features_badge',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_features_title',
					'label' => 'Nagłówek (H2)',
					'name'  => 'features_title',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_features_items_tab',
					'label' => 'Funkcje',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_doginvoice_features_items',
					'label'        => 'Lista funkcji',
					'name'         => 'features_items',
					'type'         => 'repeater',
					'instructions' => 'Karuzela funkcji pod nagłówkiem sekcji. Skrypt sam dokleja kopie, jeśli funkcji jest za mało, by wypełnić szerokość ekranu.',
					'layout'       => 'block',
					'button_label' => 'Dodaj funkcję',
					'min'          => 1,
					'sub_fields'   => array(
						array(
							'key'           => 'field_doginvoice_features_item_icon',
							'label'         => 'Ikona',
							'name'          => 'icon',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'thumbnail',
							'required'      => 1,
						),
						array(
							'key'      => 'field_doginvoice_features_item_title',
							'label'    => 'Tytuł',
							'name'     => 'title',
							'type'     => 'text',
							'required' => 1,
						),
						array(
							'key'      => 'field_doginvoice_features_item_description',
							'label'    => 'Opis',
							'name'     => 'description',
							'type'     => 'textarea',
							'rows'     => 3,
							'required' => 1,
						),
					),
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 3,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Karuzela "Wszystkie funkcje" na stronie głównej (front-page.php).',
		)
	);
}

/**
 * „Znasz to?” section fields (front-page.php, <section class="why-us">).
 *
 * Icons are uploaded as SVG files through the "Ikona" image field (SVG
 * uploads are enabled in inc/template-functions.php).
 */
function doginvoice_acf_why_us_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_why_us',
			'title'       => 'Front Page — Znasz to?',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_why_us_content_tab',
					'label' => 'Nagłówek sekcji',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_doginvoice_why_us_badge',
					'label'         => 'Tekst odznaki (badge)',
					'name'          => 'why_us_badge',
					'type'          => 'text',
					'default_value' => 'Znasz to?',
				),
				array(
					'key'           => 'field_doginvoice_why_us_title',
					'label'         => 'Nagłówek (H2)',
					'name'          => 'why_us_title',
					'type'          => 'text',
					'default_value' => 'Jesteś zajęty, dzwoni telefon. Odbierasz?',
				),
				array(
					'key'          => 'field_doginvoice_why_us_description',
					'label'        => 'Akapit pod nagłówkiem',
					'name'         => 'why_us_description',
					'type'         => 'text',
					'instructions' => 'Opcjonalnie.',
				),
				array(
					'key'   => 'field_doginvoice_why_us_items_tab',
					'label' => 'Kafelki',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_doginvoice_why_us_items',
					'label'        => 'Kafelki',
					'name'         => 'why_us_items',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Dodaj kafelek',
					'min'          => 1,
					'sub_fields'   => array(
						array(
							'key'           => 'field_doginvoice_why_us_item_icon',
							'label'         => 'Ikona (SVG)',
							'name'          => 'icon',
							'type'          => 'image',
							'instructions'  => 'Wgraj plik SVG, np. z src/assets/images/doganswer/icons/ w motywie, albo własną ikonę w tym samym stylu (48×48, linia #171717).',
							'return_format' => 'array',
							'preview_size'  => 'thumbnail',
							'mime_types'    => 'svg',
							'required'      => 1,
						),
						array(
							'key'      => 'field_doginvoice_why_us_item_title',
							'label'    => 'Tytuł',
							'name'     => 'title',
							'type'     => 'text',
							'required' => 1,
						),
						array(
							'key'          => 'field_doginvoice_why_us_item_description',
							'label'        => 'Opis',
							'name'         => 'description',
							'type'         => 'textarea',
							'instructions' => 'Można używać linków, np. &lt;a href="..."&gt;tekst&lt;/a&gt;, oraz &lt;strong&gt;, &lt;br /&gt;. Reszta zostanie oczyszczona przy wyświetlaniu.',
							'rows'         => 3,
							'new_lines'    => '',
							'required'     => 1,
						),
					),
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 5,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Sekcja „Znasz to?” na stronie głównej (front-page.php).',
		)
	);
}

/**
 * Pricing section fields (front-page.php, <section class="pricing">).
 *
 * The pricing detail modal (template-parts/front-page/pricing-modal.php)
 * needs no fields of its own — pricing.js reads it straight out of the
 * rendered plan cards' DOM/data attributes at runtime.
 */
function doginvoice_acf_pricing_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_pricing',
			'title'       => 'Front Page — Cennik',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_pricing_content_tab',
					'label' => 'Nagłówek sekcji',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_doginvoice_pricing_badge',
					'label' => 'Tekst odznaki (badge)',
					'name'  => 'pricing_badge',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_pricing_title',
					'label' => 'Nagłówek (H2)',
					'name'  => 'pricing_title',
					'type'  => 'text',
				),
				array(
					'key'  => 'field_doginvoice_pricing_description',
					'label' => 'Opis',
					'name'  => 'pricing_description',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_pricing_plans_tab',
					'label' => 'Plany',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_doginvoice_pricing_plans',
					'label'        => 'Plany cenowe',
					'name'         => 'pricing_plans',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Dodaj plan',
					'min'          => 1,
					'sub_fields'   => array(
						array(
							'key'      => 'field_doginvoice_pricing_plan_title',
							'label'    => 'Nazwa planu',
							'name'     => 'title',
							'type'     => 'text',
							'required' => 1,
							'wrapper'  => array( 'width' => '50' ),
						),
						array(
							'key'      => 'field_doginvoice_pricing_plan_featured',
							'label'    => 'Plan wyróżniony ("Popularny")',
							'name'     => 'is_featured',
							'type'     => 'true_false',
							'ui'       => 1,
							'wrapper'  => array( 'width' => '50' ),
						),
						array(
							'key'          => 'field_doginvoice_pricing_plan_price_monthly',
							'label'        => 'Cena miesięczna (PLN, netto)',
							'name'         => 'price_monthly',
							'type'         => 'number',
							'instructions' => 'Zostaw puste, jeśli plan nie ma stałej ceny (np. "Indywidualnie") — wtedy liczy się pole "Tekst zamiast ceny" obok.',
							'wrapper'      => array( 'width' => '25' ),
						),
						array(
							'key'      => 'field_doginvoice_pricing_plan_price_yearly',
							'label'    => 'Cena roczna (PLN/mies., netto)',
							'name'     => 'price_yearly',
							'type'     => 'number',
							'step'     => '0.01',
							'wrapper'  => array( 'width' => '25' ),
						),
						array(
							'key'          => 'field_doginvoice_pricing_plan_price_text',
							'label'        => 'Tekst zamiast ceny',
							'name'         => 'price_text',
							'type'         => 'text',
							'instructions' => 'Używane tylko, gdy cena miesięczna jest pusta, np. "Indywidualnie".',
							'wrapper'      => array( 'width' => '25' ),
						),
						array(
							'key'          => 'field_doginvoice_pricing_plan_note',
							'label'        => 'Notka pod ceną',
							'name'         => 'note',
							'type'         => 'text',
							'instructions' => 'Np. "na zawsze darmowy". Zostaw puste, by nic nie pokazywać.',
							'wrapper'      => array( 'width' => '25' ),
						),
						array(
							'key'          => 'field_doginvoice_pricing_plan_show_more_link',
							'label'        => 'Pokaż link "Zobacz więcej" (otwiera modal)',
							'name'         => 'show_more_link',
							'type'         => 'true_false',
							'ui'           => 1,
							'wrapper'      => array( 'width' => '50' ),
						),
						array(
							'key'     => 'field_doginvoice_pricing_plan_cta_label',
							'label'   => 'Tekst przycisku CTA',
							'name'    => 'cta_label',
							'type'    => 'text',
							'required' => 1,
							'wrapper' => array( 'width' => '25' ),
						),
						array(
							'key'     => 'field_doginvoice_pricing_plan_cta_url',
							'label'   => 'Link przycisku CTA',
							'name'    => 'cta_url',
							'type'    => 'text',
							'required' => 1,
							'wrapper' => array( 'width' => '25' ),
						),
						array(
							'key'          => 'field_doginvoice_pricing_plan_features',
							'label'        => 'Funkcje w planie',
							'name'         => 'features',
							'type'         => 'repeater',
							'layout'       => 'table',
							'button_label' => 'Dodaj funkcję',
							'min'          => 1,
							'sub_fields'   => array(
								array(
									'key'      => 'field_doginvoice_pricing_plan_feature_title',
									'label'    => 'Funkcja',
									'name'     => 'title',
									'type'     => 'text',
									'required' => 1,
								),
								array(
									'key'          => 'field_doginvoice_pricing_plan_feature_description',
									'label'        => 'Opis (dymek info)',
									'name'         => 'description',
									'type'         => 'text',
									'instructions' => 'Opcjonalne. Jeśli wypełnione, przy funkcji pojawi się ikonka z dymkiem informacyjnym.',
								),
							),
						),
					),
				),
				array(
					'key'           => 'field_doginvoice_pricing_included_title',
					'label'         => 'Tytuł listy pod planami',
					'name'          => 'pricing_included_title',
					'type'          => 'text',
					'default_value' => 'W każdym planie',
				),
				array(
					'key'          => 'field_doginvoice_pricing_included',
					'label'        => 'Funkcje wspólne dla wszystkich planów',
					'name'         => 'pricing_included',
					'type'         => 'textarea',
					'instructions' => 'Jedna pozycja w linii. Puste = lista się nie pokazuje.',
					'rows'         => 6,
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 6,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Sekcja "Cennik" na stronie głównej (front-page.php).',
		)
	);
}

/**
 * FAQ section fields (front-page.php, <section class="faq">).
 *
 * Each category's anchor id (used to link the nav buttons to their panel)
 * is slugified from its title in the template, so there's no separate
 * "ID" field an editor could mistype or duplicate.
 */
function doginvoice_acf_faq_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_faq',
			'title'       => 'Front Page — FAQ',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_faq_content_tab',
					'label' => 'Nagłówek sekcji',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_doginvoice_faq_badge',
					'label' => 'Tekst odznaki (badge)',
					'name'  => 'faq_badge',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_faq_title',
					'label' => 'Nagłówek (H2)',
					'name'  => 'faq_title',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_faq_categories_tab',
					'label' => 'Kategorie i pytania',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_doginvoice_faq_categories',
					'label'        => 'Kategorie',
					'name'         => 'faq_categories',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Dodaj kategorię',
					'min'          => 1,
					'sub_fields'   => array(
						array(
							'key'      => 'field_doginvoice_faq_category_title',
							'label'    => 'Nazwa kategorii',
							'name'     => 'title',
							'type'     => 'text',
							'required' => 1,
						),
						array(
							'key'          => 'field_doginvoice_faq_category_items',
							'label'        => 'Pytania',
							'name'         => 'items',
							'type'         => 'repeater',
							'layout'       => 'block',
							'button_label' => 'Dodaj pytanie',
							'min'          => 1,
							'sub_fields'   => array(
								array(
									'key'      => 'field_doginvoice_faq_item_question',
									'label'    => 'Pytanie',
									'name'     => 'question',
									'type'     => 'text',
									'required' => 1,
								),
								array(
									'key'          => 'field_doginvoice_faq_item_answer',
									'label'        => 'Odpowiedź',
									'name'         => 'answer',
									'type'         => 'textarea',
									'instructions' => 'Jeden akapit na linię.',
									'rows'         => 4,
									'required'     => 1,
								),
							),
						),
					),
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 9,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Sekcja "FAQ" na stronie głównej (front-page.php).',
		)
	);
}

/**
 * Fields for the 404.php template.
 *
 * A 404 response has no underlying Post/Page object to attach fields to,
 * so this content lives on a dedicated ACF Options Page instead of a
 * per-post field group.
 */
function doginvoice_acf_notfound_fields() {
	if ( function_exists( 'acf_add_options_page' ) ) {
		acf_add_options_page(
			array(
				'page_title' => 'Strona 404',
				'menu_title' => 'Strona 404',
				'menu_slug'  => 'doginvoice-404',
				'capability' => 'edit_posts',
				'icon_url'   => 'dashicons-warning',
				'position'   => 60,
			)
		);
	}

	acf_add_local_field_group(
		array(
			'key'         => 'group_doginvoice_notfound',
			'title'       => 'Strona 404',
			'fields'      => array(
				array(
					'key'           => 'field_doginvoice_notfound_title',
					'label'         => 'Nagłówek',
					'name'          => 'notfound_title',
					'type'          => 'text',
					'default_value' => 'Strona nie istnieje',
					'required'      => 1,
				),
				array(
					'key'           => 'field_doginvoice_notfound_subtitle',
					'label'         => 'Podtytuł',
					'name'          => 'notfound_subtitle',
					'type'          => 'textarea',
					'instructions'  => 'Dozwolone proste tagi HTML: &lt;strong&gt;, &lt;br /&gt;.',
					'default_value' => 'Link, którego szukasz, jest nieaktualny albo został przeniesiony. Wróć na stronę główną i kontynuuj z <strong>Doganswer</strong>.',
					'rows'          => 3,
					'required'      => 1,
				),
				array(
					'key'           => 'field_doginvoice_notfound_button_label',
					'label'         => 'Tekst przycisku',
					'name'          => 'notfound_button_label',
					'type'          => 'text',
					'default_value' => 'Wróć na stronę główną',
					'required'      => 1,
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'doginvoice-404',
					),
				),
			),
			'active'      => true,
			'description' => 'Treść strony błędu 404 (404.php). Przycisk zawsze prowadzi na stronę główną.',
		)
	);
}

/**
 * Heading fields for the blog listing page (template-blog.php).
 */
function doginvoice_acf_blog_page_fields() {
	acf_add_local_field_group(
		array(
			'key'      => 'group_doginvoice_blog_page',
			'title'    => 'Lista wpisów',
			'fields'   => array(
				array(
					'key'          => 'field_doginvoice_blog_page_display_title',
					'label'        => 'Tytuł wyświetlany',
					'name'         => 'display_title',
					'type'         => 'text',
					'instructions' => 'Opcjonalne. Zastępuje nazwę strony w nagłówku. Zostaw puste, by pokazać nazwę strony.',
				),
				array(
					'key'           => 'field_doginvoice_blog_page_badge',
					'label'         => 'Tekst odznaki (badge)',
					'name'          => 'blog_page_badge',
					'type'          => 'text',
					'instructions'  => 'Opcjonalne, np. "WIEDZA". Zostaw puste, by nie pokazywać odznaki.',
					'default_value' => 'Wiedza',
				),
				array(
					'key'           => 'field_doginvoice_blog_page_lead',
					'label'         => 'Lead (wstęp pod tytułem)',
					'name'          => 'blog_page_lead',
					'type'          => 'textarea',
					'instructions'  => 'Opcjonalne. Wstęp pod tytułem listy.',
					'rows'          => 3,
					'default_value' => '',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-blog.php',
					),
				),
			),
			'active'   => true,
			'description' => 'Odznaka i lead nad listą wpisów (template-blog.php).',
		)
	);
}

/**
 * Cover image for a single post (single.php).
 */
function doginvoice_acf_post_fields() {
	acf_add_local_field_group(
		array(
			'key'      => 'group_doginvoice_post',
			'title'    => 'Wpis',
			'fields'   => array(
				array(
					'key'           => 'field_doginvoice_post_cover',
					'label'         => 'Okładka',
					'name'          => 'post_cover',
					'type'          => 'image',
					'instructions'  => 'Pokazywane jako główne zdjęcie na stronie wpisu.',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'post',
					),
				),
			),
			'menu_order'  => 0,
			'position'    => 'side',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Okładka wpisu (single.php).',
		)
	);
}

/**
 * Heading fields for the text-page template (template-text.php).
 */
function doginvoice_acf_text_page_fields() {
	acf_add_local_field_group(
		array(
			'key'         => 'group_doginvoice_text_page',
			'title'       => 'Nagłówek strony',
			'fields'      => array(
				array(
					'key'          => 'field_doginvoice_page_display_title',
					'label'        => 'Tytuł wyświetlany',
					'name'         => 'display_title',
					'type'         => 'text',
					'instructions' => 'Opcjonalne. Zastępuje nazwę strony w nagłówku. Zostaw puste, by pokazać nazwę strony.',
				),
				array(
					'key'          => 'field_doginvoice_page_badge',
					'label'        => 'Tekst odznaki (badge)',
					'name'         => 'page_badge',
					'type'         => 'text',
					'instructions' => 'Opcjonalne, np. "REGULAMIN". Zostaw puste, by nie pokazywać odznaki.',
				),
				array(
					'key'          => 'field_doginvoice_page_lead',
					'label'        => 'Lead (wstęp pod tytułem)',
					'name'         => 'page_lead',
					'type'         => 'textarea',
					'instructions' => 'Opcjonalne. Dozwolone proste tagi HTML: &lt;strong&gt;, &lt;br /&gt;, &lt;a&gt;. Zostaw puste, by nie pokazywać leadu.',
					'rows'         => 4,
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-text.php',
					),
				),
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-contact.php',
					),
				),
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-changelog.php',
					),
				),
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-pricing.php',
					),
				),
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-integrations.php',
					),
				),
			),
			'active'      => true,
			'description' => 'Odznaka, tytuł wyświetlany i lead nad treścią (template-text.php, template-contact.php, template-changelog.php, template-pricing.php, template-integrations.php).',
		)
	);
}

/**
 * Company details and form shortcode for the contact template (template-contact.php).
 */
function doginvoice_acf_contact_page_fields() {
	acf_add_local_field_group(
		array(
			'key'         => 'group_doginvoice_contact_page',
			'title'       => 'Kontakt: dane firmy i formularz',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_contact_company_name',
					'label' => 'Nazwa firmy',
					'name'  => 'contact_company_name',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_contact_email',
					'label' => 'E-mail',
					'name'  => 'contact_email',
					'type'  => 'email',
				),
				array(
					'key'          => 'field_doginvoice_contact_phone',
					'label'        => 'Telefon',
					'name'         => 'contact_phone',
					'type'         => 'text',
					'instructions' => 'W formacie wyświetlanym, np. "+48 123 456 789".',
				),
				array(
					'key'          => 'field_doginvoice_contact_hours',
					'label'        => 'Godziny pracy',
					'name'         => 'contact_hours',
					'type'         => 'textarea',
					'instructions' => 'Opcjonalne, np. "Pon.–pt. 9:00–17:00". Każda linia to osobny wiersz.',
					'rows'         => 2,
				),
				array(
					'key'          => 'field_doginvoice_contact_company_address',
					'label'        => 'Adres',
					'name'         => 'contact_company_address',
					'type'         => 'textarea',
					'instructions' => 'Każda linia to osobny wiersz.',
					'rows'         => 3,
				),
				array(
					'key'          => 'field_doginvoice_contact_company_ids',
					'label'        => 'Dane rejestrowe',
					'name'         => 'contact_company_ids',
					'type'         => 'textarea',
					'instructions' => 'Np. NIP, REGON, KRS. Każda linia to osobny wiersz.',
					'rows'         => 3,
				),
				array(
					'key'           => 'field_doginvoice_contact_form_title',
					'label'         => 'Nagłówek nad formularzem',
					'name'          => 'contact_form_title',
					'type'          => 'text',
					'default_value' => 'Napisz do nas',
				),
				array(
					'key'          => 'field_doginvoice_contact_form_shortcode',
					'label'        => 'Shortcode formularza',
					'name'         => 'contact_form_shortcode',
					'type'         => 'text',
					'instructions' => 'Skopiuj z wp-admin > Contact > Contact Forms, np. [contact-form-7 id="abc1234" title="Kontakt"].',
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-contact.php',
					),
				),
			),
			'menu_order'  => 1,
			'active'      => true,
			'description' => 'Dane kontaktowe i formularz CF7 (template-contact.php).',
		)
	);
}

/**
 * Wygląd śródtytułów wewnątrz zakładek strony głównej w panelu.
 */
function doginvoice_acf_front_admin_css() {
	echo '<style>
		.acf-field.doginvoice-acf-subheading { background: #f0f0f1; border-top: 1px solid #c3c4c7; padding-top: 10px; padding-bottom: 10px; }
		.acf-field.doginvoice-acf-subheading > .acf-label { margin: 0; }
		.acf-field.doginvoice-acf-subheading > .acf-label label { margin: 0; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
		.acf-field.doginvoice-acf-subheading > .acf-input { display: none; }
	</style>';
}
add_action( 'acf/input/admin_head', 'doginvoice_acf_front_admin_css' );

