<?php
/**
 * Package comparison table (structured data for readers and AI retrieval, factor C8).
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_title    = odr_opt( 'packages_table_title' );
$odr_packages = array_filter(
	(array) odr_opt( 'packages', array() ),
	fn( $p ) => ! empty( $p['table_lessons'] ) || ! empty( $p['table_subjects'] ) || ! empty( $p['table_format'] ) || ! empty( $p['table_group'] )
);
if ( ! $odr_title || ! $odr_packages ) {
	return;
}
$odr_price = function ( $pkg ) {
	return $pkg['price'] . ( ! empty( $pkg['unit'] ) ? ' din / ' . $pkg['unit'] : '' );
};
?>
<section class="container-x max-w-5xl py-14 md:py-16" aria-labelledby="paketi-tabela">
	<div class="reveal">
		<h2 id="paketi-tabela" class="text-center text-4xl md:text-5xl"><?php echo esc_html( $odr_title ); ?></h2>
		<div class="gold-line mx-auto mt-5 mb-10" aria-hidden="true"></div>
		<div class="overflow-x-auto rounded-2xl border border-border bg-card shadow-soft">
			<table class="w-full min-w-[40rem] border-collapse text-left text-sm">
				<caption class="sr-only"><?php echo esc_html( $odr_title ); ?></caption>
				<thead class="bg-navy text-on-dark">
					<tr>
						<th scope="col" class="px-5 py-4 font-semibold">Paket</th>
						<th scope="col" class="px-5 py-4 font-semibold">Broj dvočasova</th>
						<th scope="col" class="px-5 py-4 font-semibold">Predmeti</th>
						<th scope="col" class="px-5 py-4 font-semibold">Način rada</th>
						<th scope="col" class="px-5 py-4 font-semibold">Grupa</th>
						<th scope="col" class="px-5 py-4 font-semibold">Cena</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $odr_packages as $odr_pkg ) : ?>
						<tr class="border-t border-border">
							<th scope="row" class="px-5 py-4 font-serif text-xl font-semibold text-navy"><?php echo esc_html( $odr_pkg['name'] ); ?></th>
							<td class="px-5 py-4"><?php echo esc_html( $odr_pkg['table_lessons'] ?? '' ); ?></td>
							<td class="px-5 py-4"><?php echo esc_html( $odr_pkg['table_subjects'] ?? '' ); ?></td>
							<td class="px-5 py-4"><?php echo esc_html( $odr_pkg['table_format'] ?? '' ); ?></td>
							<td class="px-5 py-4"><?php echo esc_html( $odr_pkg['table_group'] ?? '' ); ?></td>
							<td class="px-5 py-4 font-semibold text-navy"><?php echo esc_html( $odr_price( $odr_pkg ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php if ( odr_opt( 'payment_note' ) ) : ?>
			<p class="mt-5 text-center text-sm text-muted-foreground"><?php echo esc_html( odr_opt( 'payment_note' ) ); ?></p>
		<?php endif; ?>
	</div>
</section>
