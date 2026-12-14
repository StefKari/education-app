<?php
/**
 * Packages grid with payment note.
 *
 * Args: title (bool, default true).
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_packages = (array) odr_opt( 'packages', array() );
if ( ! $odr_packages ) {
	return;
}
?>
<section class="bg-card py-14 md:py-16">
	<div class="container-x">
		<?php
		if ( $args['title'] ?? true ) {
			odr_section(
				'section-title',
				array(
					'eyebrow' => odr_opt( 'packages_eyebrow', 'Paketi' ),
					'title'   => odr_opt( 'packages_title', 'Izaberite svoj paket' ),
				)
			);
		} else {
			echo '<h2 class="sr-only">' . esc_html( odr_opt( 'packages_title', 'Paketi' ) ) . '</h2>';
		}
		?>
		<div class="grid items-stretch gap-8 md:grid-cols-3">
			<?php foreach ( $odr_packages as $odr_i => $odr_pkg ) : ?>
				<div class="reveal" style="transition-delay:<?php echo (int) $odr_i * 120; ?>ms">
					<?php odr_section( 'package-card', array( 'pkg' => $odr_pkg ) ); ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( odr_opt( 'payment_note' ) ) : ?>
			<p class="mx-auto mt-10 max-w-4xl text-center font-semibold leading-relaxed text-navy md:text-2xl"><?php echo esc_html( odr_opt( 'payment_note' ) ); ?></p>
		<?php endif; ?>
	</div>
</section>
