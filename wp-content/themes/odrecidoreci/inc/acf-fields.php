<?php
/**
 * ACF field groups, registered in code so they ship with the theme.
 *
 * Global content (contact, packages, FAQ, ...) lives on the "Podešavanja sajta"
 * options page; page-specific content lives on the page itself.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build an ACF field definition with a stable key.
 *
 * Sub-field keys use a double underscore so they never collide with sibling field keys
 * (e.g. repeater "values" > "title" vs. field "values_title").
 *
 * @param string $prefix Group prefix used to keep keys unique.
 * @param string $type   ACF field type.
 * @param string $name   Field name.
 * @param string $label  Admin label.
 * @param array  $extra  Additional ACF settings (sub_fields are prefixed automatically).
 * @return array
 */
function odr_f( $prefix, $type, $name, $label, $extra = array() ) {
	$field = array_merge(
		array(
			'key'   => 'field_odr_' . $prefix . '_' . $name,
			'name'  => $name,
			'label' => $label,
			'type'  => $type,
		),
		$extra
	);
	if ( ! empty( $field['sub_fields'] ) ) {
		foreach ( $field['sub_fields'] as &$sub ) {
			$sub['key'] = 'field_odr_' . $prefix . '_' . $name . '__' . $sub['name'];
		}
		unset( $sub );
	}
	if ( 'image' === $type || 'gallery' === $type ) {
		$field += array(
			'return_format' => 'id',
			'preview_size'  => 'medium',
			'library'       => 'all',
		);
	}
	if ( 'repeater' === $type ) {
		$field += array(
			'layout'       => 'block',
			'button_label' => 'Dodaj stavku',
		);
	}
	if ( 'wysiwyg' === $type ) {
		$field += array(
			'tabs'         => 'all',
			'toolbar'      => 'basic',
			'media_upload' => 0,
		);
	}
	return $field;
}

/**
 * Sub-field shortcut (key is assigned by the parent).
 *
 * @param string $type  Field type.
 * @param string $name  Field name.
 * @param string $label Label.
 * @param array  $extra Extra settings.
 * @return array
 */
function odr_sf( $type, $name, $label, $extra = array() ) {
	return array_merge(
		array(
			'name'  => $name,
			'label' => $label,
			'type'  => $type,
		),
		'image' === $type ? array(
			'return_format' => 'id',
			'preview_size'  => 'medium',
		) : array(),
		$extra
	);
}

/**
 * Tab field.
 *
 * @param string $prefix Group prefix.
 * @param string $label  Tab label.
 * @return array
 */
function odr_tab( $prefix, $label ) {
	return array(
		'key'       => 'field_odr_' . $prefix . '_tab_' . sanitize_title( $label ),
		'label'     => $label,
		'name'      => '',
		'type'      => 'tab',
		'placement' => 'left',
	);
}

/**
 * Standard section heading fields (eyebrow + title [+ text]).
 *
 * @param string $prefix  Group prefix.
 * @param string $section Section slug.
 * @param bool   $text    Include the intro text field.
 * @return array
 */
function odr_heading_fields( $prefix, $section, $text = false ) {
	$fields = array(
		odr_f( $prefix, 'text', $section . '_eyebrow', 'Nadnaslov', array( 'wrapper' => array( 'width' => 50 ) ) ),
		odr_f( $prefix, 'text', $section . '_title', 'Naslov', array( 'wrapper' => array( 'width' => 50 ) ) ),
	);
	if ( $text ) {
		$fields[] = odr_f( $prefix, 'textarea', $section . '_text', 'Uvodni tekst', array( 'rows' => 3 ) );
	}
	return $fields;
}

/**
 * Location rule for a page template.
 *
 * @param string $template Template path.
 * @return array
 */
function odr_loc_template( $template ) {
	return array(
		array(
			'param'    => 'page_template',
			'operator' => '==',
			'value'    => $template,
		),
	);
}

add_action(
	'acf/include_fields',
	function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		$icon_select = array(
			'choices'       => odr_icon_choices(),
			'return_format' => 'value',
			'ui'            => 0,
		);

		/*
		 * Global options.
		 */
		$p = 'opt';
		acf_add_local_field_group(
			array(
				'key'      => 'group_odr_options',
				'title'    => 'Podešavanja sajta',
				'fields'   => array(
					odr_tab( $p, 'Opšte' ),
					odr_f( $p, 'image', 'site_logo', 'Logo', array( 'instructions' => 'Prikazuje se u zaglavlju, meniju za telefon i podnožju.' ) ),
					odr_f( $p, 'textarea', 'footer_text', 'Tekst u podnožju', array( 'rows' => 2 ) ),
					odr_f( $p, 'text', 'footer_copyright', 'Copyright', array( 'instructions' => 'Godina se dodaje automatski.' ) ),
					odr_f( $p, 'text', 'footer_credit_text', 'Potpis autora (footer)', array( 'wrapper' => array( 'width' => 50 ), 'default_value' => 'Kari', 'instructions' => 'Prikazuje se kao „Created by: …”. Prazno = bez potpisa.' ) ),
					odr_f( $p, 'url', 'footer_credit_url', 'Link autora', array( 'wrapper' => array( 'width' => 50 ), 'default_value' => 'https://www.linkedin.com/in/stefan-karadzic-25409319a/' ) ),
					odr_f( $p, 'text', 'mobile_cta_contact', 'Telefon: dugme ka formularu', array( 'wrapper' => array( 'width' => 50 ), 'default_value' => 'Kontakt', 'instructions' => 'Dugmad na dnu ekrana na telefonu. Prazno = dugme se ne prikazuje.' ) ),
					odr_f( $p, 'text', 'mobile_cta_call', 'Telefon: dugme za poziv', array( 'wrapper' => array( 'width' => 50 ), 'default_value' => 'Pozovite nas' ) ),
					odr_f( $p, 'textarea', 'seo_default_description', 'Podrazumevani SEO opis', array( 'rows' => 2, 'instructions' => 'Koristi se kada stranica nema svoj SEO opis.' ) ),
					odr_f( $p, 'image', 'seo_default_image', 'Podrazumevana slika za deljenje (Open Graph)' ),

					odr_tab( $p, 'Kontakt' ),
					odr_f( $p, 'text', 'contact_address', 'Adresa' ),
					odr_f( $p, 'text', 'contact_phone', 'Telefon / WhatsApp' ),
					odr_f( $p, 'email', 'contact_email', 'E-pošta' ),
					odr_f( $p, 'text', 'contact_instagram', 'Instagram (prikaz)', array( 'wrapper' => array( 'width' => 50 ) ) ),
					odr_f( $p, 'url', 'contact_instagram_url', 'Instagram link', array( 'wrapper' => array( 'width' => 50 ) ) ),
					odr_f( $p, 'url', 'contact_maps_url', 'Google mape link' ),

					odr_tab( $p, 'Google i SEO' ),
					odr_f( $p, 'text', 'google_site_verification', 'Google Search Console – verifikacioni kod', array( 'instructions' => 'Samo vrednost iz content="…" (meta tag metoda), npr. „AbC123…”.' ) ),
					odr_f( $p, 'text', 'google_ga4_id', 'Google Analytics 4 – Measurement ID', array( 'wrapper' => array( 'width' => 50 ), 'placeholder' => 'G-XXXXXXXXXX' ) ),
					odr_f( $p, 'text', 'google_gtm_id', 'Google Tag Manager – ID (opciono)', array( 'wrapper' => array( 'width' => 50 ), 'placeholder' => 'GTM-XXXXXXX', 'instructions' => 'Ako je unet GTM, GA4 podesite u GTM-u, a polje GA4 ostavite prazno.' ) ),
					odr_f( $p, 'text', 'bing_site_verification', 'Bing Webmaster – verifikacioni kod (opciono)' ),
					odr_f( $p, 'message', 'code_info', 'Dodatni kod (analitika, GTM, Meta Pixel…)', array( 'message' => 'Preporuka: za GA4 i GTM dovoljno je upisati ID iznad – tema ga učitava odloženo, pa sajt ostaje brz. Polja ispod služe za kod koji se lepi u celosti (npr. ceo GTM snippet, Meta Pixel, Hotjar). Ako ovde nalepite ceo GTM kod, polje „Google Tag Manager – ID” ostavite prazno, da se GTM ne bi učitao dvaput. Kod se ne ispisuje dok ste ulogovani kao urednik.' ) ),
					odr_f( $p, 'textarea', 'code_head', 'Kod u <head>', array( 'rows' => 6, 'new_lines' => '', 'instructions' => 'Ispisuje se unutar <head> na svim stranicama (npr. prvi deo GTM koda ili gtag.js).' ) ),
					odr_f( $p, 'textarea', 'code_body', 'Kod odmah posle <body>', array( 'rows' => 4, 'new_lines' => '', 'instructions' => 'Npr. GTM <noscript> deo. Ako je upisan GTM ID iznad, tema ovaj deo dodaje sama.' ) ),
					odr_f( $p, 'textarea', 'code_footer', 'Kod pre </body>', array( 'rows' => 4, 'new_lines' => '', 'instructions' => 'Skripte koje treba da se učitaju na kraju stranice.' ) ),
					odr_f( $p, 'text', 'schema_price_range', 'Raspon cena (strukturisani podaci)', array( 'wrapper' => array( 'width' => 34 ), 'placeholder' => '$$' ) ),
					odr_f( $p, 'number', 'schema_lat', 'Geo širina', array( 'wrapper' => array( 'width' => 33 ), 'step' => 'any', 'instructions' => 'Iz Google mapa (desni klik na lokaciju).' ) ),
					odr_f( $p, 'number', 'schema_lng', 'Geo dužina', array( 'wrapper' => array( 'width' => 33 ), 'step' => 'any' ) ),
					odr_f(
						$p,
						'repeater',
						'schema_hours',
						'Radno vreme',
						array(
							'layout'       => 'table',
							'button_label' => 'Dodaj termin',
							'instructions' => 'Prikazuje se Google-u u strukturisanim podacima (lokalni biznis).',
							'sub_fields'   => array(
								odr_sf(
									'checkbox',
									'days',
									'Dani',
									array(
										'choices' => array(
											'Monday'    => 'Pon',
											'Tuesday'   => 'Uto',
											'Wednesday' => 'Sre',
											'Thursday'  => 'Čet',
											'Friday'    => 'Pet',
											'Saturday'  => 'Sub',
											'Sunday'    => 'Ned',
										),
										'layout'  => 'horizontal',
									)
								),
								odr_sf( 'time_picker', 'opens', 'Od', array( 'display_format' => 'H:i', 'return_format' => 'H:i' ) ),
								odr_sf( 'time_picker', 'closes', 'Do', array( 'display_format' => 'H:i', 'return_format' => 'H:i' ) ),
							),
						)
					),

					odr_tab( $p, 'Obaveštenje' ),
					odr_f( $p, 'true_false', 'notice_enabled', 'Prikaži traku sa obaveštenjem na početnoj', array( 'ui' => 1, 'default_value' => 1 ) ),
					odr_f( $p, 'textarea', 'notice_text', 'Tekst obaveštenja', array( 'rows' => 2, 'instructions' => 'Svaki red se prikazuje kao poseban deo, odvojen tačkom.' ) ),

					odr_tab( $p, 'Poziv na kontakt' ),
					odr_f( $p, 'text', 'cta_eyebrow', 'Nadnaslov' ),
					odr_f( $p, 'textarea', 'cta_title', 'Naslov', array( 'rows' => 2 ) ),
					odr_f( $p, 'text', 'cta_button', 'Tekst dugmeta', array( 'instructions' => 'Dugme poziva broj telefona iz taba Kontakt.' ) ),

					odr_tab( $p, 'O nama (sekcija)' ),
					...odr_heading_fields( $p, 'about' ),
					odr_f( $p, 'text', 'about_title_alt', 'Naslov na stranici O nama', array( 'instructions' => 'Na stranici O nama sekcija nema uvod, pa koristi ovaj naslov (npr. „Misija i vizija”).' ) ),
					odr_f( $p, 'textarea', 'about_intro', 'Uvodni tekst (Ko smo mi)', array( 'rows' => 5, 'instructions' => 'Svaki red je poseban pasus (preporuka: do 50 reči po pasusu).' ) ),
					odr_f( $p, 'text', 'mission_title', 'Misija – naslov', array( 'wrapper' => array( 'width' => 30 ) ) ),
					odr_f( $p, 'textarea', 'mission_text', 'Misija – tekst', array( 'rows' => 3, 'wrapper' => array( 'width' => 70 ) ) ),
					odr_f( $p, 'text', 'vision_title', 'Vizija – naslov', array( 'wrapper' => array( 'width' => 30 ) ) ),
					odr_f( $p, 'textarea', 'vision_text', 'Vizija – tekst', array( 'rows' => 3, 'wrapper' => array( 'width' => 70 ) ) ),
					odr_f( $p, 'text', 'about_link_text', 'Tekst linka „Saznaj više”' ),

					odr_tab( $p, 'Predmeti' ),
					...odr_heading_fields( $p, 'subjects' ),
					odr_f( $p, 'textarea', 'subjects_summary', 'Kratak odgovor „Šta učimo” (40–80 reči)', array( 'rows' => 3 ) ),
					odr_f(
						$p,
						'repeater',
						'subjects',
						'Predmeti',
						array(
							'collapsed'  => 'field_odr_opt_subjects__name',
							'sub_fields' => array(
								odr_sf( 'text', 'name', 'Naziv', array( 'wrapper' => array( 'width' => 60 ) ) ),
								odr_sf( 'select', 'icon', 'Ikonica', array_merge( $icon_select, array( 'wrapper' => array( 'width' => 40 ) ) ) ),
								odr_sf( 'textarea', 'text', 'Opis', array( 'rows' => 4 ) ),
								odr_sf( 'image', 'image', 'Slika (stranica Predmeti)' ),
							),
						)
					),

					odr_tab( $p, 'Pripremna nastava' ),
					...odr_heading_fields( $p, 'teaching', true ),
					odr_f( $p, 'textarea', 'teaching_summary', 'Kratak odgovor „Kako radimo” (40–80 reči)', array( 'rows' => 4, 'instructions' => 'Direktan odgovor ispod naslova; Google AI i ChatGPT najčešće citiraju upravo ovakav blok.' ) ),
					odr_f(
						$p,
						'repeater',
						'teaching_stats',
						'Brojke',
						array(
							'layout'     => 'table',
							'sub_fields' => array(
								odr_sf( 'text', 'value', 'Vrednost' ),
								odr_sf( 'text', 'label', 'Opis' ),
								odr_sf( 'select', 'icon', 'Ikonica', $icon_select ),
							),
						)
					),
					odr_f(
						$p,
						'repeater',
						'teaching_steps',
						'Koraci',
						array(
							'layout'     => 'table',
							'sub_fields' => array( odr_sf( 'text', 'text', 'Korak' ) ),
						)
					),

					odr_tab( $p, 'Paketi' ),
					...odr_heading_fields( $p, 'packages' ),
					odr_f(
						$p,
						'repeater',
						'packages',
						'Paketi',
						array(
							'collapsed'  => 'field_odr_opt_packages__name',
							'sub_fields' => array(
								odr_sf( 'text', 'name', 'Naziv', array( 'wrapper' => array( 'width' => 34 ) ) ),
								odr_sf( 'text', 'price', 'Cena', array( 'wrapper' => array( 'width' => 33 ), 'instructions' => 'Npr. „3.000” ili „Cena uskoro”.' ) ),
								odr_sf( 'text', 'unit', 'Jedinica', array( 'wrapper' => array( 'width' => 33 ), 'instructions' => 'Npr. „dvočas”. Prazno = bez „dinara / …”.' ) ),
								odr_sf( 'textarea', 'features', 'Stavke (svaka u novom redu)', array( 'rows' => 6 ) ),
								odr_sf( 'true_false', 'recommended', 'Preporučeno', array( 'ui' => 1, 'wrapper' => array( 'width' => 34 ) ) ),
								odr_sf( 'text', 'badge', 'Oznaka', array( 'wrapper' => array( 'width' => 33 ), 'default_value' => 'Preporučeno' ) ),
								odr_sf( 'text', 'button', 'Tekst dugmeta', array( 'wrapper' => array( 'width' => 33 ), 'default_value' => 'Izaberi paket' ) ),
								odr_sf( 'text', 'table_lessons', 'Tabela: broj dvočasova', array( 'wrapper' => array( 'width' => 25 ) ) ),
								odr_sf( 'text', 'table_subjects', 'Tabela: predmeti', array( 'wrapper' => array( 'width' => 25 ) ) ),
								odr_sf( 'text', 'table_format', 'Tabela: način rada', array( 'wrapper' => array( 'width' => 25 ) ) ),
								odr_sf( 'text', 'table_group', 'Tabela: grupa', array( 'wrapper' => array( 'width' => 25 ) ) ),
							),
						)
					),
					odr_f( $p, 'textarea', 'payment_note', 'Napomena o plaćanju', array( 'rows' => 2 ) ),
					odr_f( $p, 'text', 'packages_table_title', 'Naslov uporedne tabele (stranica Paketi)', array( 'instructions' => 'Tabela se pravi iz polja „Tabela: …” kod svakog paketa. Prazno = bez tabele.' ) ),

					odr_tab( $p, 'Vrednosti' ),
					...odr_heading_fields( $p, 'values' ),
					odr_f(
						$p,
						'repeater',
						'values',
						'Vrednosti',
						array(
							'layout'     => 'table',
							'sub_fields' => array(
								odr_sf( 'text', 'title', 'Naslov' ),
								odr_sf( 'textarea', 'text', 'Tekst', array( 'rows' => 2 ) ),
								odr_sf( 'select', 'icon', 'Ikonica', $icon_select ),
							),
						)
					),

					odr_tab( $p, 'Utisci' ),
					...odr_heading_fields( $p, 'testimonials', true ),
					odr_f(
						$p,
						'repeater',
						'testimonials',
						'Utisci roditelja',
						array(
							'layout'     => 'table',
							'sub_fields' => array(
								odr_sf( 'textarea', 'text', 'Utisak', array( 'rows' => 3 ) ),
								odr_sf( 'text', 'author', 'Ime i prezime' ),
							),
						)
					),

					odr_tab( $p, 'Česta pitanja' ),
					...odr_heading_fields( $p, 'faq' ),
					odr_f(
						$p,
						'repeater',
						'faq',
						'Pitanja i odgovori',
						array(
							'collapsed'  => 'field_odr_opt_faq__question',
							'sub_fields' => array(
								odr_sf( 'text', 'question', 'Pitanje' ),
								odr_sf( 'textarea', 'answer', 'Odgovor', array( 'rows' => 3 ) ),
							),
						)
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'options_page',
							'operator' => '==',
							'value'    => 'odr-podesavanja',
						),
					),
				),
			)
		);

		/*
		 * SEO fields on every page.
		 */
		$p = 'seo';
		acf_add_local_field_group(
			array(
				'key'        => 'group_odr_seo',
				'title'      => 'SEO',
				'position'   => 'side',
				'menu_order' => 99,
				'fields'     => array(
					odr_f( $p, 'text', 'seo_title', 'SEO naslov', array( 'instructions' => 'Prazno = naslov stranice | naziv sajta.' ) ),
					odr_f( $p, 'textarea', 'seo_description', 'SEO opis', array( 'rows' => 4, 'maxlength' => 170 ) ),
					odr_f( $p, 'image', 'seo_image', 'Slika za deljenje' ),
				),
				'location'   => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'page',
						),
					),
				),
			)
		);

		/*
		 * Page hero shared by inner page templates.
		 */
		$p = 'hero';
		acf_add_local_field_group(
			array(
				'key'        => 'group_odr_page_hero',
				'title'      => 'Uvodni deo stranice (hero)',
				'menu_order' => 0,
				'fields'     => array(
					odr_f( $p, 'text', 'hero_eyebrow', 'Nadnaslov', array( 'wrapper' => array( 'width' => 50 ) ) ),
					odr_f( $p, 'text', 'hero_title', 'Naslov (H1)', array( 'wrapper' => array( 'width' => 50 ) ) ),
					odr_f( $p, 'textarea', 'hero_text', 'Tekst', array( 'rows' => 2 ) ),
					odr_f( $p, 'image', 'hero_image', 'Pozadinska slika', array( 'wrapper' => array( 'width' => 50 ) ) ),
					odr_f(
						$p,
						'select',
						'hero_image_style',
						'Jačina slike',
						array(
							'wrapper'       => array( 'width' => 25 ),
							'choices'       => array(
								'soft'   => 'Prigušena (20%)',
								'strong' => 'Izražena (70%)',
							),
							'default_value' => 'soft',
						)
					),
					odr_f( $p, 'true_false', 'hero_center', 'Centriran tekst', array( 'ui' => 1, 'wrapper' => array( 'width' => 25 ) ) ),
				),
				'location'   => array(
					odr_loc_template( 'page-templates/o-nama.php' ),
					odr_loc_template( 'page-templates/predmeti.php' ),
					odr_loc_template( 'page-templates/nastava.php' ),
					odr_loc_template( 'page-templates/paketi.php' ),
					odr_loc_template( 'page-templates/kontakt.php' ),
				),
			)
		);

		/*
		 * Front page.
		 */
		$p = 'home';
		acf_add_local_field_group(
			array(
				'key'        => 'group_odr_home',
				'title'      => 'Početna – uvodni deo',
				'menu_order' => 1,
				'fields'     => array(
					odr_f( $p, 'text', 'home_eyebrow', 'Nadnaslov' ),
					odr_f( $p, 'text', 'home_title', 'Naslov (H1)', array( 'wrapper' => array( 'width' => 60 ), 'instructions' => 'Poslednja reč se ističe zlatnom bojom.' ) ),
					odr_f( $p, 'textarea', 'home_text', 'Tekst', array( 'rows' => 2 ) ),
					odr_f( $p, 'text', 'home_ticker_prefix', 'Tekst ispred smenjujućih reči', array( 'wrapper' => array( 'width' => 40 ) ) ),
					odr_f(
						$p,
						'repeater',
						'home_ticker',
						'Smenjujuće reči',
						array(
							'layout'     => 'table',
							'max'        => 4,
							'wrapper'    => array( 'width' => 60 ),
							'sub_fields' => array( odr_sf( 'text', 'text', 'Reč / izraz' ) ),
						)
					),
					odr_f( $p, 'text', 'home_btn_primary', 'Glavno dugme (poziva telefon)', array( 'wrapper' => array( 'width' => 50 ) ) ),
					odr_f( $p, 'link', 'home_btn_secondary', 'Drugo dugme', array( 'wrapper' => array( 'width' => 50 ), 'return_format' => 'array' ) ),
					odr_f( $p, 'text', 'home_label_1', 'Animacija – oznaka 1', array( 'wrapper' => array( 'width' => 33 ) ) ),
					odr_f( $p, 'text', 'home_label_2', 'Animacija – oznaka 2', array( 'wrapper' => array( 'width' => 33 ) ) ),
					odr_f( $p, 'text', 'home_label_3', 'Animacija – oznaka 3', array( 'wrapper' => array( 'width' => 34 ) ) ),
				),
				'location'   => array(
					array(
						array(
							'param'    => 'page_type',
							'operator' => '==',
							'value'    => 'front_page',
						),
					),
				),
			)
		);

		/*
		 * O nama.
		 */
		$p = 'about';
		acf_add_local_field_group(
			array(
				'key'        => 'group_odr_about',
				'title'      => 'O nama – naša priča',
				'menu_order' => 1,
				'fields'     => array(
					odr_f( $p, 'image', 'story_image', 'Slika' ),
					odr_f( $p, 'text', 'story_eyebrow', 'Nadnaslov', array( 'wrapper' => array( 'width' => 50 ) ) ),
					odr_f( $p, 'text', 'story_title', 'Naslov', array( 'wrapper' => array( 'width' => 50 ) ) ),
					odr_f( $p, 'wysiwyg', 'story_content', 'Tekst' ),
				),
				'location'   => array( odr_loc_template( 'page-templates/o-nama.php' ) ),
			)
		);

		/*
		 * Predmeti.
		 */
		$p = 'subjects_page';
		acf_add_local_field_group(
			array(
				'key'        => 'group_odr_subjects_page',
				'title'      => 'Predmeti',
				'menu_order' => 1,
				'fields'     => array(
					array(
						'key'     => 'field_odr_subjects_page_note',
						'label'   => 'Sadržaj',
						'name'    => '',
						'type'    => 'message',
						'message' => 'Predmeti (naziv, opis i slika) uređuju se u <a href="' . esc_url( admin_url( 'admin.php?page=odr-podesavanja' ) ) . '">Podešavanja sajta → Predmeti</a>, jer se prikazuju i na početnoj.',
					),
					odr_f( $p, 'text', 'subject_label', 'Oznaka iznad naslova', array( 'instructions' => 'Dodaje se redni broj, npr. „Predmet 01”.' ) ),
				),
				'location'   => array( odr_loc_template( 'page-templates/predmeti.php' ) ),
			)
		);

		/*
		 * Pripremna nastava.
		 */
		$p = 'teaching_page';
		acf_add_local_field_group(
			array(
				'key'        => 'group_odr_teaching_page',
				'title'      => 'Pripremna nastava',
				'menu_order' => 1,
				'fields'     => array(
					array(
						'key'     => 'field_odr_teaching_page_note',
						'label'   => 'Sadržaj',
						'name'    => '',
						'type'    => 'message',
						'message' => 'Brojke, koraci i česta pitanja uređuju se u <a href="' . esc_url( admin_url( 'admin.php?page=odr-podesavanja' ) ) . '">Podešavanja sajta</a>.',
					),
					odr_f( $p, 'image', 'teaching_image', 'Slika pored naslova „Kako radimo”' ),
					odr_f( $p, 'text', 'step_label', 'Oznaka koraka', array( 'default_value' => 'Korak' ) ),
				),
				'location'   => array( odr_loc_template( 'page-templates/nastava.php' ) ),
			)
		);

		/*
		 * Kontakt.
		 */
		$p = 'contact_page';
		acf_add_local_field_group(
			array(
				'key'        => 'group_odr_contact_page',
				'title'      => 'Kontakt – formular i mapa',
				'menu_order' => 1,
				'fields'     => array(
					odr_f( $p, 'text', 'form_title', 'Naslov formulara' ),
					odr_f( $p, 'post_object', 'form_id', 'Contact Form 7 formular', array( 'post_type' => array( 'wpcf7_contact_form' ), 'return_format' => 'id', 'ui' => 1 ) ),
					odr_f( $p, 'text', 'map_query', 'Lokacija na mapi', array( 'wrapper' => array( 'width' => 60 ), 'instructions' => 'Adresa ili naziv mesta za Google mapu. Prazno = adresa iz Podešavanja sajta.' ) ),
					odr_f( $p, 'number', 'map_zoom', 'Uvećanje mape', array( 'wrapper' => array( 'width' => 40 ), 'default_value' => 16, 'min' => 10, 'max' => 20 ) ),
					odr_f( $p, 'text', 'map_link_text', 'Tekst linka za mapu' ),
				),
				'location'   => array( odr_loc_template( 'page-templates/kontakt.php' ) ),
			)
		);

		/*
		 * Galerija.
		 */
		$p = 'gallery';
		acf_add_local_field_group(
			array(
				'key'        => 'group_odr_gallery',
				'title'      => 'Galerija',
				'menu_order' => 0,
				'fields'     => array(
					odr_tab( $p, 'Uvod' ),
					odr_f( $p, 'text', 'gallery_eyebrow', 'Nadnaslov', array( 'wrapper' => array( 'width' => 50 ) ) ),
					odr_f( $p, 'text', 'gallery_title', 'Naslov (H1)', array( 'wrapper' => array( 'width' => 50 ) ) ),
					odr_f( $p, 'text', 'gallery_ticker_prefix', 'Tekst ispred smenjujućih reči' ),
					odr_f(
						$p,
						'repeater',
						'gallery_ticker',
						'Smenjujuće reči',
						array(
							'layout'     => 'table',
							'max'        => 6,
							'sub_fields' => array( odr_sf( 'text', 'text', 'Reč / izraz' ) ),
						)
					),
					odr_f( $p, 'textarea', 'gallery_text', 'Tekst', array( 'rows' => 2 ) ),

					odr_tab( $p, 'Trake sa fotografijama' ),
					odr_f(
						$p,
						'repeater',
						'gallery_rows',
						'Trake',
						array(
							'collapsed'    => 'field_odr_gallery_gallery_rows__title',
							'button_label' => 'Dodaj traku',
							'sub_fields'   => array(
								odr_sf( 'text', 'title', 'Naslov' ),
								odr_sf( 'textarea', 'text', 'Tekst', array( 'rows' => 2 ) ),
								odr_sf( 'text', 'words', 'Reči u pozadini', array( 'instructions' => 'Npr. „GRAMATIKA · GEOMETRIJA · ”' ) ),
								odr_sf(
									'gallery',
									'photos',
									'Fotografije',
									array(
										'return_format' => 'id',
										'preview_size'  => 'medium',
										'insert'        => 'append',
										'instructions'  => 'Opis fotografije (alt) unosi se u Medijima. Fotografije zadržavaju svoj odnos stranica.',
									)
								),
							),
						)
					),

					odr_tab( $p, 'Poziv na dnu' ),
					odr_f( $p, 'text', 'gallery_cta_title', 'Naslov' ),
					odr_f( $p, 'text', 'gallery_cta_button', 'Tekst dugmeta' ),
				),
				'location'   => array( odr_loc_template( 'page-templates/galerija.php' ) ),
			)
		);
	}
);
