<?php
/**
 * Template Name: Kontakt
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

get_header();
odr_section( 'page-hero' );

$odr_contact = odr_contact();
$odr_form_id = (int) odr_field( 'form_id' );
$odr_info    = array(
	array( 'map-pin', 'Adresa', $odr_contact['address'], $odr_contact['maps_url'] ),
	array( 'phone', 'Telefon / WhatsApp', $odr_contact['phone'], $odr_contact['phone_href'] ),
	array( 'mail', 'E-pošta', antispambot( $odr_contact['email'] ), $odr_contact['email_href'] ),
	array( 'instagram', 'Instagram', $odr_contact['instagram'], $odr_contact['instagram_url'] ),
);
?>
<section class="container-x grid gap-10 py-20 lg:grid-cols-3">
	<div class="reveal lg:col-span-2">
		<div id="formular" class="odr-form scroll-mt-28 rounded-2xl border border-border bg-card p-6 shadow-soft md:p-10">
			<h2 class="text-4xl"><?php echo esc_html( odr_field( 'form_title', 'Formular za upis' ) ); ?></h2>
			<div class="gold-line mb-8 mt-4" aria-hidden="true"></div>
			<?php
			if ( $odr_form_id && shortcode_exists( 'contact-form-7' ) ) {
				echo do_shortcode( sprintf( '[contact-form-7 id="%d" html_class="odr-cf7"]', $odr_form_id ) );
			}
			?>
		</div>
	</div>
	<address class="space-y-4 not-italic">
		<?php
		foreach ( $odr_info as $odr_i => $odr_row ) :
			if ( ! $odr_row[2] ) {
				continue;
			}
			$odr_external = str_starts_with( $odr_row[3], 'http' );
			?>
			<div class="reveal grid grid-cols-[auto_minmax(0,1fr)] items-center gap-4 rounded-2xl border border-border bg-card p-5 shadow-soft" style="transition-delay:<?php echo (int) $odr_i * 80; ?>ms">
				<div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-teal-soft text-teal"><?php echo odr_icon( $odr_row[0], 'h-5 w-5' ); // phpcs:ignore ?></div>
				<div class="min-w-0">
					<p class="eyebrow !tracking-[0.15em]"><?php echo esc_html( $odr_row[1] ); ?></p>
					<a href="<?php echo esc_attr( $odr_external ? esc_url( $odr_row[3] ) : $odr_row[3] ); ?>" class="mt-1 block break-words hover:text-teal"<?php echo $odr_external ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $odr_row[2] ); ?></a>
				</div>
			</div>
		<?php endforeach; ?>
	</address>
</section>
<?php
$odr_map_query = odr_field( 'map_query', $odr_contact['address'] );
$odr_map_src   = 'https://www.google.com/maps?q=' . rawurlencode( $odr_map_query ) . '&z=' . (int) odr_field( 'map_zoom', 16 ) . '&hl=sr-Latn&output=embed';
?>
<section class="container-x pb-24" aria-labelledby="lokacija-naslov">
	<div class="reveal overflow-hidden rounded-3xl border border-border bg-card shadow-soft">
		<div class="relative aspect-[4/3] w-full bg-muted sm:aspect-[16/9] lg:aspect-[21/8]">
			<iframe class="absolute inset-0 h-full w-full border-0" src="<?php echo esc_url( $odr_map_src ); ?>" title="<?php echo esc_attr( 'Mapa: ' . $odr_contact['address'] ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		</div>
		<div class="flex flex-col items-center justify-between gap-4 p-6 text-center sm:flex-row sm:text-left md:px-10">
			<div class="flex items-center gap-4">
				<?php echo odr_icon( 'map-pin', 'h-8 w-8 shrink-0 text-teal' ); // phpcs:ignore ?>
				<h2 id="lokacija-naslov" class="font-serif text-2xl font-semibold text-navy md:text-3xl"><?php echo esc_html( $odr_contact['address'] ); ?></h2>
			</div>
			<a href="<?php echo esc_url( $odr_contact['maps_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="text-muted-foreground underline underline-offset-4 transition-colors hover:text-teal"><?php echo esc_html( odr_field( 'map_link_text', 'Otvori lokaciju na Google mapama' ) ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
