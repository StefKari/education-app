<?php
/**
 * One-time content import from the original React site.
 *
 * Usage: wp eval-file wp-content/themes/odrecidoreci/bin/seed.php [images-dir]
 * images-dir defaults to bin/seed-images next to this file.
 * Idempotent: pages, media and the form are matched by slug/filename and updated in place.
 *
 * @package odrecidoreci
 */

if ( ! defined( 'WP_CLI' ) ) {
	exit;
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

$images_dir = rtrim( $args[0] ?? __DIR__ . '/seed-images', '/' );
if ( ! is_dir( $images_dir ) ) {
	WP_CLI::error( 'Images directory missing.' );
}

/*
 * Site settings.
 */
update_option( 'blogname', 'OD REČI DO REČI' );
update_option( 'blogdescription', 'Priprema za malu maturu' );
update_option( 'timezone_string', 'Europe/Belgrade' );
update_option( 'date_format', 'j. n. Y.' );
update_option( 'permalink_structure', '/%postname%/' );

/*
 * Media.
 */
$media = array(
	'logo'      => array( 'logo-od-reci-do-reci.png', 'OD REČI DO REČI — Edukativni centar' ),
	'icon'      => array( 'site-icon.png', 'OD REČI DO REČI' ),
	'hero'      => array( 'ucionica-sirina.jpg', 'Učionica sa logotipom centra OD REČI DO REČI' ),
	'books'     => array( 'ucionica-hodnik.jpg', 'Hodnik i učionica centra OD REČI DO REČI' ),
	'classroom' => array( 'ucionica-sto.jpg', 'Radni sto u učionici' ),
	'students'  => array( 'ucionica-predavac.jpg', 'Predavačica u učionici centra OD REČI DO REČI' ),
	'group'     => array( 'ucionica-grupa.jpg', 'Učenici na pripremnoj nastavi u centru OD REČI DO REČI' ),
	'lesson'    => array( 'ucionica-nastava.jpg', 'Predavačica objašnjava zadatak na tabli' ),
	'prep'      => array( 'priprema-nastava-hero.jpg', 'Pripremna nastava u maloj grupi' ),
	'pack'      => array( 'paketi-hero.jpg', 'Učionica centra OD REČI DO REČI' ),
	'writing'   => array( 'srpski-jezik-pero.jpg', 'Pero i sveska — srpski jezik i književnost' ),
	'math'      => array( 'matematika.jpg', 'Matematičke formule na tabli' ),
	'study'     => array( 'ucenje-sveske.jpg', 'Učenje uz svesku i knjige' ),
	'girl'      => array( 'ucenica-roze-dzemper.jpg', 'Devojčica u roze džemperu ispod logotipa centra' ),
	'g1'        => array( 'galerija-g1.jpg', 'Citati srpskih pisaca na zidu učionice' ),
	'g2'        => array( 'galerija-g2.jpg', 'Katedra pored table i žutog zida' ),
	'g3'        => array( 'galerija-g3.jpg', 'Učionica sa belom tablom i stolovima' ),
	'g4'        => array( 'galerija-g4.jpg', 'Učionica i natpis OD REČI DO REČI' ),
	'g5'        => array( 'galerija-g5.jpg', 'Radni sto i citati na zidu' ),
	'g6'        => array( 'galerija-g6.jpg', 'Čas u maloj grupi ispred table' ),
	'g7'        => array( 'galerija-g7.jpg', 'Ulaz u učionicu sa natpisom centra' ),
	'g8'        => array( 'galerija-g8.jpg', 'Učenica sa otvorenom sveskom u centru' ),
);

$ids = array();
foreach ( $media as $key => list( $file, $alt ) ) {
	$slug     = sanitize_title( pathinfo( $file, PATHINFO_FILENAME ) );
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'name'           => $slug,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'post_status'    => 'inherit',
		)
	);
	if ( $existing ) {
		$ids[ $key ] = $existing[0];
	} else {
		$tmp = wp_tempnam( $file );
		copy( $images_dir . '/' . $file, $tmp );
		$id = media_handle_sideload(
			array(
				'name'     => $file,
				'tmp_name' => $tmp,
			),
			0,
			$alt,
			array( 'post_name' => $slug )
		);
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $file . ': ' . $id->get_error_message() );
		}
		$ids[ $key ] = $id;
		WP_CLI::log( "Uploaded $file (#$id)" );
	}
	update_post_meta( $ids[ $key ], '_wp_attachment_image_alt', $alt );
}
update_option( 'site_icon', $ids['icon'] );

/*
 * Contact Form 7.
 */
$form_id = 0;
if ( class_exists( 'WPCF7_ContactForm' ) ) {
	$forms = get_posts(
		array(
			'post_type'      => 'wpcf7_contact_form',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'orderby'        => 'ID',
			'order'          => 'ASC',
		)
	);
	$form  = $forms ? WPCF7_ContactForm::get_instance( $forms[0] ) : WPCF7_ContactForm::get_template();
	$form->set_title( 'Formular za upis' );
	$form->set_properties(
		array(
			'form'     => odr_cf7_form_template(),
			'mail'     => array(
				'active'             => true,
				'subject'            => 'Nova prijava za upis: [ucenik] ([paket])',
				'sender'             => '[_site_title] <noreply@odrecidoreci.rs>',
				'recipient'          => 'centar@odrecidoreci.rs',
				'body'               => "Ime i prezime učenika: [ucenik]\nRazred: [razred]\nŠkola: [skola]\nIme i prezime roditelja: [roditelj]\nTelefon: [telefon]\nE-pošta: [email]\nPaket: [paket]\nKako ste čuli za nas: [izvor]\n\nNapomena:\n[napomena]\n\n--\nPoslato sa sajta [_site_title] ([_site_url])",
				'additional_headers' => 'Reply-To: [email]',
				'attachments'        => '',
				'use_html'           => false,
				'exclude_blank'      => false,
			),
			'messages' => array_merge( $form->prop( 'messages' ) ?: array(), odr_cf7_messages() ),
		)
	);
	$form_id = $form->save();
	WP_CLI::log( "Form #$form_id saved" );
}

/*
 * Pages.
 */
$pages_def = array(
	'pocetna'   => array( 'Početna', '' ),
	'o-nama'    => array( 'O nama', 'page-templates/o-nama.php' ),
	'predmeti'  => array( 'Predmeti', 'page-templates/predmeti.php' ),
	'nastava'   => array( 'Pripremna nastava', 'page-templates/nastava.php' ),
	'paketi'    => array( 'Paketi', 'page-templates/paketi.php' ),
	'galerija'  => array( 'Galerija', 'page-templates/galerija.php' ),
	'kontakt'   => array( 'Kontakt', 'page-templates/kontakt.php' ),
);
$pages     = array();
$order     = 0;
foreach ( $pages_def as $slug => list( $title, $template ) ) {
	$page = get_page_by_path( $slug );
	$data = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_content' => '',
		'menu_order'   => $order++,
	);
	if ( $page ) {
		$data['ID'] = $page->ID;
	}
	$pages[ $slug ] = wp_insert_post( $data );
	update_post_meta( $pages[ $slug ], '_wp_page_template', $template ?: 'default' );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $pages['pocetna'] );

$sample = get_page_by_path( 'sample-page' );
if ( $sample ) {
	wp_delete_post( $sample->ID, true );
}
$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
if ( $hello ) {
	wp_delete_post( $hello->ID, true );
}

/*
 * Menu.
 */
$menu = wp_get_nav_menu_object( 'Glavni meni' );
$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( 'Glavni meni' );
foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
	wp_delete_post( $item->ID, true );
}
foreach ( $pages as $slug => $page_id ) {
	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-object-id' => $page_id,
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-title'     => 'pocetna' === $slug ? 'Početna' : get_the_title( $page_id ),
		)
	);
}
$locations            = get_theme_mod( 'nav_menu_locations', array() );
$locations['primary'] = $menu_id;
set_theme_mod( 'nav_menu_locations', $locations );

/*
 * Global options.
 */
$group = '4–6';
$opts  = array(
	'site_logo'               => $ids['logo'],
	'footer_text'             => 'Gradimo znanje i veru u sopstvene mogućnosti.',
	'footer_copyright'        => 'OD REČI DO REČI',
	'footer_credit_text'      => 'Kari',
	'footer_credit_url'       => 'https://www.linkedin.com/in/stefan-karadzic-25409319a/',
	'mobile_cta_contact'      => 'Kontakt',
	'mobile_cta_call'         => 'Pozovite nas',
	'seo_default_description' => 'Pripremna nastava za malu maturu – po preporuci onih koji su već ostvarili svoje rezultate.',
	'seo_default_image'       => $ids['hero'],
	'contact_address'         => 'Vojvode Stepe 353, Beograd',
	'contact_phone'           => '+381 61 691 5242',
	'contact_email'           => 'centar@odrecidoreci.rs',
	'contact_instagram'       => '@od.reci.do.reci',
	'contact_instagram_url'   => 'https://instagram.com/od.reci.do.reci',
	'contact_maps_url'        => 'https://share.google/oStnEPTeb6QjU75GR',
	'notice_enabled'          => 1,
	'notice_text'             => "JANUARSKE GRUPE KREĆU 23.1.\nBROJ MESTA JE OGRANIČEN!",
	'cta_eyebrow'             => 'KONTAKT',
	'cta_title'               => 'Pozovite nas za sve informacije o programima, terminima i zakazivanju.',
	'cta_button'              => 'Kontaktirajte nas',
	'about_eyebrow'           => 'O nama',
	'about_title'             => 'Ko smo mi?',
	'about_title_alt'         => 'Misija i vizija',
	'about_intro'             => "Edukativni centar OD REČI DO REČI nastao je iz želje da, uz podršku i strpljenje, izgradimo sigurno znanje i samopouzdanje kod svakog učenika.\nIza našeg imena stoje dugogodišnje iskustvo, posvećen rad sa decom i puno truda. Najveća potvrda našeg rada su stvarni rezultati đaka i poverenje roditelja, zahvaljujući kojem najveći broj đaka dolazi upravo po preporuci!\nRadimo sa osnovcima i srednjoškolcima, individualno i u malim grupama od 4 do 6 učenika.",
	'mission_title'           => 'Misija',
	'mission_text'            => 'Naša misija je da kroz strpljiv, sistematičan i redovan rad izgradimo trajno znanje i time pomognemo đacima da steknu sigurnost u sebe, razumeju gradivo i ostvare svoj pun potencijal.',
	'vision_title'            => 'Vizija',
	'vision_text'             => 'Težimo da naša učionica bude mesto gde učenici grade sigurnost i trajno znanje i ne plaše se da pogreše.',
	'about_link_text'         => 'Saznaj više →',
	'google_gtm_id'           => 'GTM-T8Z7DDNT',
	'google_site_verification' => 'TwcyDLa_RejntV2DY2TK1HtnT8DeeveRZ3vvfYW0Wtg',
	'subjects_eyebrow'        => 'Predmeti',
	'subjects_title'          => 'Šta učimo',
	'subjects_summary'        => 'U centru OD REČI DO REČI učimo srpski jezik i književnost i matematiku, predmete koji se polažu na maloj maturi, ali i redovno školsko gradivo. Individualno držimo i časove hemije, fizike i engleskog jezika, uživo ili onlajn, prilagođene tempu i potrebama svakog učenika.',
	'subjects'                => array(
		array(
			'name'  => 'SRPSKI JEZIK I KNJIŽEVNOST',
			'icon'  => 'book-open',
			'text'  => 'Kroz temeljnu obradu gramatike, pravopisa, književnosti, učenici grade sigurno znanje i vežbaju jasno izražavanje. Rad u malim grupama posvećen je pripremnoj nastavi za malu maturu, dok su individualni časovi prilagođeni praćenju redovnog školskog gradiva, ali i pripremnoj nastavi za završni ispit.',
			'image' => $ids['writing'],
		),
		array(
			'name'  => 'MATEMATIKA',
			'icon'  => 'calculator',
			'text'  => 'Kroz postupno objašnjavanje i praktičan rad na zadacima, učenici povezuju gradivo i stiču sigurnost u rešavanju zadataka bez učenja napamet. Kroz individualan rad pratimo tekuće gradivo i spremamo se za malu maturu, a rad u malim grupama posvećen je pripremnoj nastavi.',
			'image' => $ids['math'],
		),
		array(
			'name'  => 'HEMIJA, FIZIKA, ENGLESKI',
			'icon'  => 'sparkles',
			'text'  => 'Nastava iz hemije, fizike i engleskog organizuje se individualno, sa fokusom na razumevanje gradiva i sigurniju pripremu za kontrolne zadatke i prijemni ispit.',
			'image' => $ids['study'],
		),
	),
	'teaching_eyebrow'        => 'Pripremna nastava',
	'teaching_title'          => 'Kako radimo',
	'teaching_text'           => 'Priprema za malu maturu',
	'teaching_summary'        => 'Pripremna nastava za malu maturu održava se vikendom, uživo, u grupama od 4 do 6 učenika, a čas traje 90 minuta. Počinjemo inicijalnim testom, sistematično obrađujemo srpski jezik i matematiku uz domaće zadatke i mesečna testiranja, a završavamo simulacijama prijemnog ispita. Roditelji svakog meseca dobijaju izveštaj.',
	'teaching_stats'          => array(
		array( 'value' => '90 minuta', 'label' => 'Trajanje časa', 'icon' => 'clock-3' ),
		array( 'value' => 'Uživo', 'label' => 'Posvećen rad sa iskusnim predavačima', 'icon' => 'presentation' ),
		array( 'value' => "$group učenika", 'label' => 'U veoma malim grupama', 'icon' => 'users-round' ),
	),
	'teaching_steps'          => array(
		array( 'text' => 'Inicijalno testiranje i upoznavanje' ),
		array( 'text' => 'Sistematična i temeljna obrada gradiva' ),
		array( 'text' => 'Vežbanje, obavezni domaći zadaci i redovna testiranja' ),
		array( 'text' => 'Simulacije prijemnog ispita' ),
	),
	'packages_eyebrow'        => 'Paketi',
	'packages_title'          => 'Izaberite svoj paket',
	'packages'                => array(
		array(
			'name'        => 'Osnovni',
			'table_lessons'  => '22 dvočasa',
			'table_subjects' => 'Srpski jezik ili matematika',
			'table_format'   => 'Uživo, grupno',
			'table_group'    => "$group učenika",
			'price'       => 'Cena uskoro',
			'unit'        => '',
			'features'    => "22 dvočasa\nJedan predmet – srpski jezik ili matematika\nRad uživo\nRedovna testiranja\nIzveštaji o radu učenika\nDomaći zadaci\nPodsticajna grupna atmosfera",
			'recommended' => 0,
			'badge'       => 'Preporučeno',
			'button'      => 'Izaberi paket',
		),
		array(
			'name'        => 'Premijum',
			'table_lessons'  => '44 dvočasa',
			'table_subjects' => 'Srpski jezik i matematika',
			'table_format'   => 'Uživo, grupno',
			'table_group'    => "$group učenika",
			'price'       => 'Cena uskoro',
			'unit'        => '',
			'features'    => "44 dvočasa\nOba predmeta – srpski jezik i matematika\nUživo u veoma malim grupama ($group đaka)\nObavezni domaći zadaci\nRedovna testiranja\nIzveštaji o radu učenika\nPodsticajna grupna atmosfera",
			'recommended' => 1,
			'badge'       => 'Preporučeno',
			'button'      => 'Izaberi paket',
		),
		array(
			'name'        => 'Individualni čas',
			'table_lessons'  => 'Po dogovoru',
			'table_subjects' => 'Srpski, matematika, hemija, fizika, engleski',
			'table_format'   => 'Uživo ili onlajn',
			'table_group'    => '1 učenik',
			'price'       => '3.000',
			'unit'        => 'dvočas',
			'features'    => "Rad potpuno prilagođen učeniku\nRad uživo ili onlajn\nObavezni domaći zadaci\nRedovna testiranja\nIzveštaji o radu učenika",
			'recommended' => 0,
			'badge'       => 'Preporučeno',
			'button'      => 'Izaberi paket',
		),
	),
	'payment_note'            => 'Mogućnost plaćanja u celosti ili na rate. Za uplate u celosti odobravamo 10% popusta.',
	'packages_table_title'    => 'Uporedni pregled paketa',
	'values_eyebrow'          => 'Vrednosti',
	'values_title'            => 'Ono u šta verujemo',
	'values'                  => array(
		array( 'title' => 'KVALITET', 'text' => 'Iskusni predavači i sistematizovano gradivo.', 'icon' => 'award' ),
		array( 'title' => 'POSVEĆENOST', 'text' => 'Odgovorno i posvećeno pripremamo materijale prilagođene potrebama učenika.', 'icon' => 'shield-check' ),
		array( 'title' => 'INDIVIDUALNI PRISTUP', 'text' => 'Svakom učeniku posvećujemo punu pažnju i pratimo njegov napredak kroz ceo proces pripreme.', 'icon' => 'user-round' ),
		array( 'title' => 'POVERENJE I PODRŠKA', 'text' => 'Negujemo podršku i otvoren odnos u kome učenik sme da pogreši i pita bez ustručavanja.', 'icon' => 'eye' ),
		array( 'title' => 'JASNA STRUKTURA', 'text' => 'Jasno organizovan proces rada u kojem svaki korak vodi ka stabilnom napretku.', 'icon' => 'trending-up' ),
	),
	'testimonials_eyebrow'    => 'Utisci roditelja',
	'testimonials_title'      => 'Poverenje koje se preporučuje',
	'testimonials_text'       => 'Najveća potvrda našeg rada su sigurnost učenika i poverenje njihovih porodica.',
	'testimonials'            => array(
		array( 'text' => 'Došli smo sa jako lošim predznanjem i bez velikih očekivanja zbog toga, a na kraju upisali prvu želju! Moje dete se radovalo svakom času. Odlična saradnja!', 'author' => 'Miloš Nikolić' ),
		array( 'text' => 'Najviše mi znači što su grupe za pripremnu nastavu bile jako male, profesorima je stalo da deca zaista nauče. Dete je dobilo kompletno i kvalitetno znanje. Sve je odlično organizovano!', 'author' => 'Jelena Vukomanović' ),
		array( 'text' => 'Profesori koji rade sa decom su veoma stručni i posvećeni, sa pravim pedagoškim pristupom. Ova škola će od mene uvek imati veliku preporuku!', 'author' => 'Sara Rajlić' ),
	),
	'faq_eyebrow'             => 'Pitanja',
	'faq_title'               => 'Česta pitanja',
	'faq'                     => array(
		array( 'question' => 'Koliko polaznika ima u grupi i kada se organizuje nastava?', 'answer' => 'Časovi se održavaju vikendom. Radimo u veoma malim grupama, od 4 do 6 đaka. Jedan čas traje 90 minuta i održava se uživo, sa iskusnim predavačima. Takva organizacija nam omogućava da se maksimalno posvetimo svakom đaku, da svako dete bude aktivno uključeno na času i kvalitetno savlada gradivo.' ),
		array( 'question' => 'Kakvo predznanje je potrebno da bi se dete upisalo na program pripremne nastave?', 'answer' => 'Predznanje deteta nije preduslov za upis. Program pripremne nastave osmišljen je tako da krećemo od samih osnova i detaljno prelazimo celokupno gradivo iz srpskog jezika i matematike. Na prvom času radimo ulazno testiranje, kako bismo procenili trenutni nivo znanja i od početka pratili napredak svakog učenika.' ),
		array( 'question' => 'Da li se đaci testiraju na programu pripremne nastave?', 'answer' => 'Da. Na početku prvog časa radi se ulazno testiranje radi procene trenutnog nivoa znanja. Kasnije učenici na kraju svakog meseca imaju redovna testiranja koja obuhvataju celokupno do tada pređeno gradivo. Na taj način redovno pratimo napredak i postepeno gradimo sigurnost za završni ispit.' ),
		array( 'question' => 'Šta ako je dete sprečeno da dođe na čas zbog bolesti ili drugih neplaniranih okolnosti?', 'answer' => 'Kada je učenik sprečen da prisustvuje času zbog bolesti ili drugih neplaniranih okolnosti, dostavljamo mu materijal sa tog časa. Tako može da nadoknadi propušteno gradivo i ne gubi kontinuitet u radu. Sve što je ostalo nejasno pojašnjavamo na početku narednog časa, kada zajedno prolazimo kroz domaće zadatke.' ),
		array( 'question' => 'Da li đaci dobijaju domaće zadatke?', 'answer' => 'Da. Domaći zadaci su obavezni posle svakog časa. Na početku narednog časa zajedno prolazimo kroz zadatke i pojašnjavamo sve što je bilo nejasno. Redovnost u izradi domaćih zadataka je ključna za napredak i deo je mesečnog izveštaja koji roditelji dobijaju na mejl, zajedno sa pregledom pređenog gradiva i odnosom učenika prema radu.' ),
		array( 'question' => 'Da li je moguće individualno se pripremati za malu maturu?', 'answer' => 'Da, moguće je. Individualna priprema se u potpunosti prilagođava tempu i potrebama učenika, uz fleksibilnije termine. Kao i u grupi, učenik ima obavezne domaće zadatke, redovna testiranja i mesečne izveštaje o radu.' ),
	),
);
foreach ( $opts as $name => $value ) {
	update_field( 'field_odr_opt_' . $name, $value, 'option' );
}

/*
 * Page fields.
 */
$hero_text = 'Individualna i grupna nastava za učenike svih uzrasta – priprema za prijemni i podrška u savladavanju redovnog gradiva.';
$page_fields = array(
	'pocetna'  => array(
		'home_eyebrow'       => 'EDUKATIVNI CENTAR',
		'home_title'         => 'OD REČI DO REČI',
		'home_text'          => $hero_text,
		'home_ticker_prefix' => 'Pripremamo za',
		'home_ticker'        => array( array( 'text' => 'malu maturu' ), array( 'text' => 'prijemni ispit' ), array( 'text' => 'srpski jezik i književnost' ), array( 'text' => 'matematiku' ) ),
		'home_btn_primary'   => 'Kontaktirajte nas',
		'home_btn_secondary' => array( 'title' => 'Pogledaj pakete', 'url' => get_permalink( $pages['paketi'] ), 'target' => '' ),
		'home_label_1'       => 'REČ',
		'home_label_2'       => 'BROJ',
		'home_label_3'       => 'ZNANJE',
	),
	'o-nama'   => array(
		'hero_eyebrow'     => 'O nama',
		'hero_title'       => 'Ko smo mi?',
		'hero_text'        => $hero_text,
		'hero_image'       => $ids['hero'],
		'hero_image_style' => 'soft',
		'hero_center'      => 0,
		'story_image'      => $ids['hero'],
		'story_eyebrow'    => 'Naša priča',
		'story_title'      => 'OD REČI DO REČI',
		'story_content'    => '<p>Edukativni centar OD REČI DO REČI nastao je iz želje da, uz podršku i strpljenje, izgradimo sigurno znanje i samopouzdanje kod svakog učenika.</p><p>Iza našeg imena stoje dugogodišnje iskustvo, posvećen rad sa decom i puno truda.</p><p>Najveća potvrda našeg rada su stvarni rezultati đaka i poverenje roditelja, zahvaljujući kojem najveći broj đaka dolazi upravo po preporuci!</p><p>Radimo sa učenicima osnovnih i srednjih škola. Pripremamo đake za prijemne ispite, ali im takođe pomažemo i u savladavanju redovnog školskog gradiva.</p><p>Nastava se organizuje individualno i u malim grupama.</p><p>Na kraju svakog meseca roditeljima na mejl dostavljamo detaljan izveštaj o napretku svakog učenika. Izveštaj obuhvata pregled pređenog gradiva, redovnost u izradi domaćih zadataka, opšti utisak i odnos prema radu, kao i jasne smernice šta je potrebno dodatno utvrditi.</p>',
	),
	'predmeti' => array(
		'hero_eyebrow'     => 'Predmeti',
		'hero_title'       => 'Šta učimo',
		'hero_text'        => $hero_text,
		'hero_image'       => $ids['study'],
		'hero_image_style' => 'soft',
		'hero_center'      => 0,
		'subject_label'    => 'Predmet',
	),
	'nastava'  => array(
		'hero_eyebrow'     => 'Pripremna nastava',
		'hero_title'       => 'Kako radimo',
		'hero_text'        => 'Priprema za malu maturu osmišljena je tako da učenici temeljno savladaju gradivo i izgrade samopouzdanje.',
		'hero_image'       => $ids['prep'],
		'hero_image_style' => 'strong',
		'hero_center'      => 0,
		'teaching_image'   => $ids['group'],
		'step_label'       => 'Korak',
	),
	'paketi'   => array(
		'hero_eyebrow'     => 'Paketi',
		'hero_title'       => 'Izaberite svoj paket',
		'hero_text'        => 'Grupni paketi za srpski jezik i matematiku ili individualni časovi prilagođeni učeniku.',
		'hero_image'       => $ids['pack'],
		'hero_image_style' => 'strong',
		'hero_center'      => 1,
	),
	'galerija' => array(
		'gallery_eyebrow'       => 'Galerija',
		'gallery_title'         => 'Mesto gde reči postaju znanje',
		'gallery_ticker_prefix' => 'Ovde se uči',
		'gallery_ticker'        => array_map( fn( $t ) => array( 'text' => $t ), array( 'bez straha od greške', 'srpski jezik', 'matematika', 'hemija', 'fizika', 'engleski' ) ),
		'gallery_text'          => 'Zavirite u naše učionice: male grupe, tabla puna zadataka i prostor u kome je u redu pitati.',
		'gallery_rows'          => array(
			array(
				'title'  => 'Priprema za malu maturu',
				'text'   => "Temeljno, zanimljivo, posvećeno.\nDok strah ne postane sigurnost.",
				'words'  => 'GRAMATIKA · GEOMETRIJA · KNJIŽEVNOST · JEDNAČINE · ',
				'photos' => array( $ids['g6'], $ids['g1'], $ids['girl'], $ids['g2'], $ids['lesson'], $ids['g4'], $ids['g8'], $ids['g5'], $ids['g3'], $ids['g7'] ),
			),
			array(
				'title'  => 'Hemija, fizika, engleski',
				'text'   => 'Korak po korak gradimo kvalitetno znanje.',
				'words'  => 'HEMIJA · FIZIKA · ENGLESKI · ',
				'photos' => array( $ids['girl'], $ids['g5'], $ids['lesson'], $ids['g7'], $ids['g1'], $ids['g6'], $ids['g2'], $ids['g8'], $ids['g3'], $ids['g4'] ),
			),
		),
		'gallery_cta_title'     => 'Pozovite nas i rezervišite svoje mesto na vreme!',
		'gallery_cta_button'    => 'Kontaktirajte nas',
	),
	'kontakt'  => array(
		'hero_eyebrow'     => 'Kontakt / Upis',
		'hero_title'       => 'Kontaktirajte nas',
		'hero_text'        => 'Pozovite nas za sve informacije o programima, terminima i zakazivanju.',
		'hero_image'       => $ids['hero'],
		'hero_image_style' => 'soft',
		'hero_center'      => 0,
		'form_title'       => 'Formular za upis',
		'form_id'          => $form_id,
		'map_query'        => 'Edukativni centar Od reči do reči, Vojvode Stepe 353, Beograd',
		'map_link_text'    => 'Otvori lokaciju na Google mapama',
	),
);

// Map field names to their registered keys.
$key_of = array();
foreach ( acf_get_field_groups() as $group_def ) {
	foreach ( acf_get_fields( $group_def['key'] ) as $field ) {
		$key_of[ $field['name'] ] = $field['key'];
	}
}
foreach ( $page_fields as $slug => $fields ) {
	foreach ( $fields as $name => $value ) {
		if ( empty( $key_of[ $name ] ) ) {
			WP_CLI::warning( "Unknown field $name" );
			continue;
		}
		update_field( $key_of[ $name ], $value, $pages[ $slug ] );
	}
}


/*
 * SEO titles and descriptions (pattern: main keyword first | brand, title max 60, description max 155).
 */
$seo_meta = array(
	'pocetna' => array( 'Priprema za malu maturu Beograd | OD REČI DO REČI', 'Priprema za malu maturu iz srpskog jezika i matematike u grupama od 4 do 6 učenika. Časovi uživo, vikendom, na Voždovcu. Pozovite +381 61 691 5242.', 'priprema za malu maturu' ),
	'o-nama' => array( 'Edukativni centar Voždovac, Beograd | OD REČI DO REČI', 'Edukativni centar OD REČI DO REČI na Voždovcu: individualna i grupna nastava za osnovce i srednjoškolce, uz mesečne izveštaje o napretku za roditelje.', 'edukativni centar Voždovac' ),
	'predmeti' => array( 'Časovi srpskog jezika i matematike | OD REČI DO REČI', 'Časovi srpskog jezika i matematike za malu maturu i redovno gradivo, kao i individualni časovi hemije, fizike i engleskog. Vojvode Stepe 353, Beograd.', 'časovi srpskog jezika i matematike' ),
	'nastava' => array( 'Pripremna nastava za malu maturu | OD REČI DO REČI', 'Pripremna nastava za malu maturu: časovi od 90 minuta, grupe od 4 do 6 učenika, obavezni domaći zadaci, mesečna testiranja i simulacije prijemnog ispita.', 'pripremna nastava za malu maturu' ),
	'paketi' => array( 'Cene časova i paketi za malu maturu | OD REČI DO REČI', 'Paketi za malu maturu: Osnovni (22 dvočasa), Premijum (44 dvočasa) i individualni čas od 3.000 dinara. Za uplatu u celosti odobravamo 10% popusta.', 'cene časova za malu maturu' ),
	'galerija' => array( 'Galerija učionica na Voždovcu | OD REČI DO REČI', 'Pogledajte učionice centra OD REČI DO REČI na Voždovcu: male grupe, tabla puna zadataka i prostor u kome je u redu pitati i pogrešiti.', 'učionice OD REČI DO REČI' ),
	'kontakt' => array( 'Kontakt i upis na pripremnu nastavu | OD REČI DO REČI', 'Upis na pripremnu nastavu za malu maturu: Vojvode Stepe 353, Beograd. Pozovite +381 61 691 5242 ili popunite formular za upis na sajtu.', 'upis na pripremnu nastavu' ),
);
foreach ( $seo_meta as $slug => list( $title, $desc, $focus ) ) {
	update_field( 'field_odr_seo_seo_title', $title, $pages[ $slug ] );
	update_field( 'field_odr_seo_seo_description', $desc, $pages[ $slug ] );
	if ( defined( 'WPSEO_VERSION' ) ) {
		update_post_meta( $pages[ $slug ], '_yoast_wpseo_title', $title );
		update_post_meta( $pages[ $slug ], '_yoast_wpseo_metadesc', $desc );
		update_post_meta( $pages[ $slug ], '_yoast_wpseo_focuskw', $focus );
	}
}

/*
 * Yoast SEO settings: no blog, so archives are off; schema comes from the theme.
 */
if ( defined( 'WPSEO_VERSION' ) && class_exists( 'WPSEO_Options' ) ) {
	$yoast = array(
		'separator'               => 'sc-pipe',
		'title-page'              => '%%title%% %%sep%% %%sitename%%',
		'disable-author'          => true,
		'disable-date'            => true,
		'disable-post_format'     => true,
		'disable-attachment'      => true,
		'noindex-tax-category'    => true,
		'noindex-tax-post_tag'    => true,
		'noindex-tax-post_format' => true,
		'noindex-post'            => true,
		'company_or_person'       => 'company',
		'company_name'            => 'OD REČI DO REČI',
		'company_logo'            => wp_get_attachment_url( $ids['logo'] ),
		'company_logo_id'         => $ids['logo'],
		'website_name'            => 'OD REČI DO REČI',
		'breadcrumbs-enable'      => false,
	);
	foreach ( $yoast as $key => $value ) {
		WPSEO_Options::set( $key, $value );
	}
	WPSEO_Options::set( 'opengraph', true );
	WPSEO_Options::set( 'og_default_image', wp_get_attachment_url( $ids['hero'] ) );
	WPSEO_Options::set( 'og_default_image_id', $ids['hero'] );
	WPSEO_Options::set( 'other_social_urls', array( 'https://instagram.com/od.reci.do.reci' ) );
	WPSEO_Options::set( 'enable_xml_sitemap', true );
	WP_CLI::log( 'Yoast settings saved' );
}

// Privacy policy page (content stays editable; not overwritten on reseed).
$privacy_id = odr_install_privacy_page();
WP_CLI::log( 'Privacy policy page #' . $privacy_id );

flush_rewrite_rules( false );
WP_CLI::success( 'Content imported.' );
