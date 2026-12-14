<?php
/**
 * Closing call-to-action banner (calls the phone number).
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_contact = odr_contact();
?>
<section class="container-x pb-20">
	<div class="reveal relative overflow-hidden rounded-3xl bg-navy px-8 py-16 text-center md:px-16">
		<div class="absolute -right-16 -top-16 h-56 w-56 rounded-full border border-gold/40" aria-hidden="true"></div>
		<div class="absolute -bottom-20 -left-10 h-48 w-48 rounded-full border border-gold/30" aria-hidden="true"></div>
		<p class="eyebrow relative !text-gold"><?php echo esc_html( odr_opt( 'cta_eyebrow', 'Kontakt' ) ); ?></p>
		<h2 class="relative mx-auto mt-4 max-w-3xl text-4xl !text-on-dark md:text-5xl"><?php echo esc_html( odr_opt( 'cta_title', 'Pozovite nas za sve informacije o programima, terminima i zakazivanju.' ) ); ?></h2>
		<a href="<?php echo esc_attr( $odr_contact['phone_href'] ); ?>" class="btn btn-gold relative mt-8"><?php echo esc_html( odr_opt( 'cta_button', 'Kontaktirajte nas' ) ); ?></a>
	</div>
</section>
