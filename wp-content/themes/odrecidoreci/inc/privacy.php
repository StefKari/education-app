<?php
/**
 * Privacy policy page: default content (Serbian, ZZPL "Sl. glasnik RS" 87/2018) and installer.
 *
 * The page is created once (seed or the one-time live installer) and is then edited in wp-admin
 * like any other page; odr_install_privacy_page() never overwrites edited content unless forced.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

const ODR_PRIVACY_SLUG = 'politika-privatnosti';

/**
 * Default policy text as block markup, filled with the contact data from "Podešavanja sajta".
 *
 * @return string
 */
function odr_privacy_policy_content() {
	$c       = odr_contact();
	$name    = 'Edukativni centar OD REČI DO REČI';
	$address = $c['address'] ? $c['address'] : 'Vojvode Stepe 353, Beograd';
	$phone   = $c['phone'] ? $c['phone'] : '+381 61 691 5242';
	$email   = $c['email'] ? $c['email'] : 'centar@odrecidoreci.rs';
	$contact = home_url( '/kontakt/' );

	$html = <<<HTML
<p><strong>Važi od: 14. decembra 2026.</strong></p>
<p>{$name} (u daljem tekstu: „Centar”, „mi”) poštuje vašu privatnost i privatnost dece koja pohađaju naše časove. Ova politika objašnjava koje podatke o ličnosti prikupljamo preko sajta odrecidoreci.rs, zašto ih prikupljamo, koliko dugo ih čuvamo i koja su vaša prava. Podatke obrađujemo u skladu sa Zakonom o zaštiti podataka o ličnosti („Službeni glasnik RS”, br. 87/2018).</p>
<h2>1. Ko je rukovalac podacima</h2>
<p>Rukovalac podacima o ličnosti je {$name}, {$address}. Za sva pitanja o obradi podataka možete nam se obratiti na e-poštu <a href="mailto:{$email}">{$email}</a> ili telefonom na {$phone}.</p>
<h2>2. Koje podatke prikupljamo</h2>
<p>Kada popunite formular za upis na stranici <a href="{$contact}">Kontakt</a>, prikupljamo sledeće podatke:</p>
<ul>
<li>ime i prezime učenika, razred i školu koju učenik pohađa;</li>
<li>ime i prezime roditelja ili staratelja, broj telefona i adresu e-pošte;</li>
<li>izabrani paket, informaciju o tome kako ste čuli za nas i napomenu, ako je unesete.</li>
</ul>
<p>Kada nas kontaktirate telefonom, e-poštom ili preko Instagrama, obrađujemo podatke koje nam sami dostavite u toj komunikaciji.</p>
<p>Prilikom posete sajtu, server automatski beleži tehničke podatke: IP adresu, vrstu pregledača, vreme pristupa i adresu posećene stranice. Ovi podaci služe za bezbednost i ispravan rad sajta. Ako je uključena analitika (videti tačku 5), prikupljaju se i anonimizovani podaci o korišćenju sajta.</p>
<h2>3. Zašto obrađujemo podatke i po kom osnovu</h2>
<ul>
<li><strong>Odgovor na prijavu i upis učenika:</strong> podatke iz formulara koristimo da bismo vas kontaktirali, dogovorili termin, organizovali nastavu i slali mesečne izveštaje o napretku. Pravni osnov je vaš pristanak, koji dajete označavanjem polja za saglasnost u formularu, kao i radnje koje se preduzimaju na vaš zahtev pre zaključenja ugovora o pohađanju nastave.</li>
<li><strong>Izvršenje ugovora:</strong> za upisane učenike podatke koristimo radi održavanja nastave, obaveštavanja o terminima i naplate.</li>
<li><strong>Bezbednost sajta:</strong> tehničke podatke obrađujemo na osnovu legitimnog interesa da zaštitimo sajt od zloupotrebe.</li>
<li><strong>Analitika:</strong> podatke o korišćenju sajta koristimo da bismo razumeli koje su informacije posetiocima korisne i da bismo poboljšali sajt.</li>
</ul>
<p>Podatke ne koristimo za automatizovano donošenje odluka niti za profilisanje, i ne prodajemo ih trećim licima.</p>
<h2>4. Podaci o deci</h2>
<p>Naši učenici su maloletni. Podatke o učeniku unosi i dostavlja roditelj ili staratelj, koji daje i saglasnost za njihovu obradu. Od dece ne prikupljamo podatke direktno preko sajta. Ako saznamo da je podatke dostavilo dete bez znanja roditelja, obrisaćemo ih.</p>
<h2>5. Kolačići i slični alati</h2>
<p>Sajt koristi kolačiće (cookies), male tekstualne datoteke koje se čuvaju u vašem pregledaču:</p>
<ul>
<li><strong>Google Analytics i Google Tag Manager</strong> (kolačići <code>_ga</code> i <code>_ga_*</code>) beleže kako posetioci koriste sajt, na primer koje stranice posećuju i koliko dugo ostaju. Ovi alati se učitavaju posle prve interakcije sa stranicom ili nekoliko sekundi posle njenog učitavanja.</li>
<li><strong>Google mape</strong> na stranici Kontakt prikazuju lokaciju Centra. Prilikom prikaza mape Google može da postavi sopstvene kolačiće.</li>
<li><strong>Tehnički kolačići</strong> neophodni za rad sajta i formulara ne služe za praćenje posetilaca.</li>
</ul>
<p>Kolačiće možete obrisati ili blokirati u podešavanjima svog pregledača. Prikupljanje podataka preko Google Analytics-a možete isključiti i pomoću dodatka <a href="https://tools.google.com/dlpage/gaoptout" rel="noopener">Google Analytics Opt-out</a>. Blokiranje kolačića ne utiče na mogućnost slanja formulara za upis.</p>
<h2>6. Ko ima pristup podacima</h2>
<p>Podacima pristupaju samo zaposleni i predavači Centra kojima su potrebni za rad sa učenikom. Podatke poveravamo i pružaocima usluga koji nam pomažu da sajt radi, i to samo u meri u kojoj je to neophodno:</p>
<ul>
<li>pružaocu usluga hostinga, na čijim serverima se nalaze sajt i e-pošta;</li>
<li>kompaniji Google LLC, za analitiku posete i prikaz mape. Ovi podaci mogu biti preneti u Sjedinjene Američke Države, uz mere zaštite koje Google primenjuje u skladu sa propisima o zaštiti podataka.</li>
</ul>
<p>Podatke dostavljamo državnim organima samo kada je to propisano zakonom.</p>
<h2>7. Koliko dugo čuvamo podatke</h2>
<ul>
<li>Podatke iz formulara, ako ne dođe do upisa, čuvamo najduže 12 meseci od poslednjeg kontakta, a zatim ih brišemo.</li>
<li>Podatke upisanih učenika čuvamo dok traje nastava, a zatim najduže 12 meseci, osim podataka koje smo po zakonu dužni da čuvamo duže (na primer knjigovodstvene isprave).</li>
<li>Analitičke podatke čuvamo najduže 14 meseci.</li>
<li>Tehničke zapise servera čuvamo najduže nekoliko meseci, u skladu sa podešavanjima hostinga.</li>
</ul>
<h2>8. Vaša prava</h2>
<p>U vezi sa svojim podacima, kao i podacima deteta čiji ste roditelj ili staratelj, imate pravo da:</p>
<ul>
<li>tražite informaciju o tome da li obrađujemo vaše podatke i kopiju tih podataka;</li>
<li>tražite ispravku netačnih ili dopunu nepotpunih podataka;</li>
<li>tražite brisanje podataka;</li>
<li>tražite ograničenje obrade;</li>
<li>tražite da vam podatke predamo u strukturisanom, uobičajenom formatu (prenosivost);</li>
<li>uložite prigovor na obradu koja se zasniva na legitimnom interesu;</li>
<li>opozovete pristanak u svakom trenutku, pri čemu opoziv ne utiče na zakonitost obrade pre opoziva.</li>
</ul>
<p>Zahtev možete poslati na <a href="mailto:{$email}">{$email}</a>. Odgovorićemo bez odlaganja, a najkasnije u roku od 30 dana od prijema zahteva. Ako smatrate da obrada nije u skladu sa zakonom, imate pravo da podnesete pritužbu Povereniku za informacije od javnog značaja i zaštitu podataka o ličnosti, Bulevar kralja Aleksandra 15, Beograd, <a href="https://www.poverenik.rs" rel="noopener">www.poverenik.rs</a>.</p>
<h2>9. Zaštita podataka</h2>
<p>Sajt koristi šifrovanu vezu (HTTPS), pristup administraciji sajta je ograničen i zaštićen, a podacima pristupaju samo ovlašćena lica. Primenjujemo razumne tehničke i organizacione mere kako bismo podatke zaštitili od neovlašćenog pristupa, gubitka ili zloupotrebe.</p>
<h2>10. Izmene politike privatnosti</h2>
<p>Ovu politiku možemo povremeno da izmenimo. Važeća verzija je uvek objavljena na ovoj stranici, sa datumom od kada važi. O značajnim izmenama obavestićemo vas na sajtu.</p>
HTML;

	return odr_html_to_blocks( $html );
}

/**
 * Wrap simple HTML (h2, p, ul) in block-editor comments so the page edits cleanly in Gutenberg.
 *
 * @param string $html HTML with one top-level element per line group.
 * @return string
 */
function odr_html_to_blocks( $html ) {
	preg_match_all( '#<(h2|p|ul)>.*?</\1>#s', $html, $m );
	$out = array();
	foreach ( $m[0] as $el ) {
		if ( str_starts_with( $el, '<h2' ) ) {
			$out[] = "<!-- wp:heading -->\n" . str_replace( '<h2>', '<h2 class="wp-block-heading">', $el ) . "\n<!-- /wp:heading -->";
		} elseif ( str_starts_with( $el, '<ul' ) ) {
			$items = preg_replace( '#<li>(.*?)</li>#s', "<!-- wp:list-item -->\n<li>$1</li>\n<!-- /wp:list-item -->", $el );
			$out[] = "<!-- wp:list -->\n" . str_replace( '<ul>', '<ul class="wp-block-list">', $items ) . "\n<!-- /wp:list -->";
		} else {
			$out[] = "<!-- wp:paragraph -->\n{$el}\n<!-- /wp:paragraph -->";
		}
	}
	return implode( "\n\n", $out );
}

/**
 * Create the privacy policy page if missing and register it as WordPress' privacy page.
 *
 * @param bool $force Overwrite the content of an existing page.
 * @return int Page ID.
 */
function odr_install_privacy_page( $force = false ) {
	$page = get_page_by_path( ODR_PRIVACY_SLUG );
	$data = array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'post_title'     => 'Politika privatnosti',
		'post_name'      => ODR_PRIVACY_SLUG,
		'post_content'   => odr_privacy_policy_content(),
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
	);
	if ( $page ) {
		$id = $page->ID;
		if ( $force ) {
			$data['ID'] = $id;
			wp_update_post( wp_slash( $data ) );
		}
	} else {
		$id = wp_insert_post( wp_slash( $data ) );
	}
	update_option( 'wp_page_for_privacy_policy', $id );

	$title = 'Politika privatnosti | OD REČI DO REČI';
	$desc  = 'Kako Edukativni centar OD REČI DO REČI prikuplja, koristi i čuva podatke iz formulara za upis, koje kolačiće sajt koristi i koja su vaša prava.';
	update_post_meta( $id, '_yoast_wpseo_title', $title );
	update_post_meta( $id, '_yoast_wpseo_metadesc', $desc );
	if ( function_exists( 'update_field' ) ) {
		update_field( 'field_odr_seo_seo_title', $title, $id );
		update_field( 'field_odr_seo_seo_description', $desc, $id );
	}
	return (int) $id;
}
