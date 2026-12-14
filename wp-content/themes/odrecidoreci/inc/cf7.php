<?php
/**
 * Contact Form 7 integration: package list from ACF, clean markup, default form template.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

// Keep the form markup exactly as written (no auto <p>/<br>).
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/**
 * Provide package names to `[select ... data:odr_paketi]` so the list always follows ACF.
 */
add_filter(
	'wpcf7_form_tag_data_option',
	function ( $data, $options, $args ) {
		if ( in_array( 'odr_paketi', (array) $options, true ) ) {
			$names = array();
			foreach ( (array) odr_opt( 'packages', array() ) as $pkg ) {
				if ( ! empty( $pkg['name'] ) ) {
					$names[] = $pkg['name'];
				}
			}
			return array_merge( (array) $data, $names );
		}
		return $data;
	},
	10,
	3
);

/**
 * Default form markup used when the form is created (see bin/seed.php).
 * Labels and messages are in Serbian, styles come from the theme (.odr-form).
 *
 * @return string
 */
function odr_cf7_form_template() {
	return <<<'FORM'
<div class="grid gap-5 sm:grid-cols-2">
<label class="block"><span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-navy">Ime i prezime učenika</span>[text* ucenik autocomplete:off]</label>
<label class="block"><span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-navy">Razred</span>[text* razred]</label>
<label class="block"><span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-navy">Škola</span>[text* skola]</label>
<label class="block"><span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-navy">Ime i prezime roditelja</span>[text* roditelj autocomplete:name]</label>
<label class="block"><span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-navy">Telefon</span>[tel* telefon autocomplete:tel]</label>
<label class="block"><span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-navy">E-pošta</span>[email* email autocomplete:email]</label>
<label class="block"><span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-navy">Paket</span>[select* paket first_as_label data:odr_paketi default:get "Izaberite paket"]</label>
<label class="block"><span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-navy">Kako ste čuli za nas</span>[select izvor first_as_label "Izaberite" "Preporuka" "Društvene mreže" "Internet pretraga" "Ostalo"]</label>
<label class="block sm:col-span-2"><span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-navy">Napomena</span>[textarea napomena x4]</label>
<div class="sm:col-span-2">[acceptance saglasnost]Saglasan/na sam sa obradom unetih podataka radi odgovora na moju prijavu, u skladu sa <a href="/politika-privatnosti/" target="_blank">Politikom privatnosti</a>.[/acceptance]</div>
</div>
[submit class:btn class:btn-primary "Pošalji prijavu"]
FORM;
}

/**
 * Serbian validation and status messages.
 *
 * @return array
 */
function odr_cf7_messages() {
	return array(
		'mail_sent_ok'             => 'Prijava je uspešno poslata! Hvala vam na poverenju.',
		'mail_sent_ng'             => 'Došlo je do greške pri slanju. Pokušajte ponovo ili nas pozovite.',
		'validation_error'         => 'Proverite označena polja.',
		'spam'                     => 'Došlo je do greške pri slanju. Pokušajte ponovo kasnije.',
		'accept_terms'             => 'Potrebna je saglasnost.',
		'invalid_required'         => 'Obavezno polje',
		'invalid_too_long'         => 'Uneti tekst je predugačak.',
		'invalid_too_short'        => 'Uneti tekst je prekratak.',
		'upload_failed'            => 'Greška pri otpremanju fajla.',
		'invalid_email'            => 'Unesite ispravnu e-poštu',
		'invalid_tel'              => 'Unesite ispravan broj telefona',
		'invalid_url'              => 'Unesite ispravan URL.',
		'invalid_number'           => 'Unesite ispravan broj.',
		'invalid_date'             => 'Unesite ispravan datum.',
	);
}
