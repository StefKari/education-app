<?php
/**
 * Values grid ("Ono u šta verujemo").
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_values = (array) odr_opt( 'values', array() );
if ( ! $odr_values ) {
	return;
}
?>
<section class="container-x py-14 md:py-16">
	<?php
	odr_section(
		'section-title',
		array(
			'eyebrow' => odr_opt( 'values_eyebrow', 'Vrednosti' ),
			'title'   => odr_opt( 'values_title', 'Ono u šta verujemo' ),
		)
	);
	?>
	<ul class="values-grid grid gap-8 sm:grid-cols-2 lg:grid-cols-6">
		<?php foreach ( $odr_values as $odr_i => $odr_v ) : ?>
			<li class="reveal rounded-2xl border border-border bg-card p-8 text-center shadow-soft md:p-10 lg:col-span-2" style="transition-delay:<?php echo (int) $odr_i * 80; ?>ms">
				<?php echo odr_icon( $odr_v['icon'] ?: 'award', 'mx-auto h-8 w-8 text-gold' ); // phpcs:ignore ?>
				<h3 class="mt-4 text-xl font-bold"><?php echo esc_html( $odr_v['title'] ); ?></h3>
				<p class="mt-2 text-sm leading-relaxed text-muted-foreground"><?php echo esc_html( $odr_v['text'] ); ?></p>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
