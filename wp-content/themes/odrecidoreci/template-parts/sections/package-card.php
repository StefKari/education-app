<?php
/**
 * Single package card.
 *
 * Args: pkg (array from the "packages" repeater).
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_pkg  = $args['pkg'] ?? array();
$odr_rec  = ! empty( $odr_pkg['recommended'] );
$odr_unit = $odr_pkg['unit'] ?? '';
$odr_url  = add_query_arg( 'paket', rawurlencode( $odr_pkg['name'] ?? '' ), odr_contact_url() );
?>
<article class="<?php echo esc_attr( odr_cx( 'relative flex h-full flex-col rounded-2xl bg-card p-8 shadow-soft transition-transform duration-300 hover:-translate-y-1', $odr_rec ? 'border-2 border-gold shadow-lift md:-my-4 md:py-12' : 'border border-border' ) ); ?>">
	<?php if ( $odr_rec ) : ?>
		<span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-gold px-4 py-1 text-xs font-semibold uppercase tracking-widest text-navy"><?php echo esc_html( $odr_pkg['badge'] ?: 'Preporučeno' ); ?></span>
	<?php endif; ?>
	<h3 class="text-3xl"><?php echo esc_html( $odr_pkg['name'] ?? '' ); ?></h3>
	<p class="mt-4">
		<span class="<?php echo esc_attr( odr_cx( 'font-serif font-semibold text-navy', $odr_unit ? 'text-5xl' : 'text-3xl' ) ); ?>"><?php echo esc_html( $odr_pkg['price'] ?? '' ); ?></span>
		<?php if ( $odr_unit ) : ?>
			<span class="ml-1 text-sm text-muted-foreground">dinara / <?php echo esc_html( $odr_unit ); ?></span>
		<?php endif; ?>
	</p>
	<div class="gold-line my-6" aria-hidden="true"></div>
	<ul class="flex-1 space-y-3 text-sm">
		<?php foreach ( odr_lines( $odr_pkg['features'] ?? '' ) as $odr_feature ) : ?>
			<li class="flex gap-3"><?php echo odr_icon( 'check', 'mt-0.5 h-4 w-4 shrink-0 text-teal' ); // phpcs:ignore ?><?php echo esc_html( $odr_feature ); ?></li>
		<?php endforeach; ?>
	</ul>
	<a href="<?php echo esc_url( $odr_url ); ?>" class="<?php echo esc_attr( odr_cx( 'btn mt-8 w-full', $odr_rec ? 'btn-primary' : 'btn-secondary' ) ); ?>" aria-label="<?php echo esc_attr( ( $odr_pkg['button'] ?: 'Izaberi paket' ) . ': ' . ( $odr_pkg['name'] ?? '' ) ); ?>"><?php echo esc_html( $odr_pkg['button'] ?: 'Izaberi paket' ); ?></a>
</article>
