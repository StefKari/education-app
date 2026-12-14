<?php
/**
 * Section heading: eyebrow, H2, gold line and optional intro.
 *
 * Args: eyebrow, title, text, center (bool, default true), prominent (bool).
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_center    = $args['center'] ?? true;
$odr_prominent = ! empty( $args['prominent'] );
if ( empty( $args['title'] ) && empty( $args['eyebrow'] ) ) {
	return;
}
?>
<div class="<?php echo esc_attr( odr_cx( 'reveal mb-12 max-w-2xl', $odr_center ? 'mx-auto text-center' : '' ) ); ?>">
	<?php if ( ! empty( $args['eyebrow'] ) ) : ?>
		<p class="eyebrow desktop-eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
	<?php endif; ?>
	<h2 class="mt-3 text-4xl md:text-5xl"><?php echo esc_html( $args['title'] ?? '' ); ?></h2>
	<div class="<?php echo esc_attr( odr_cx( 'gold-line mt-5', $odr_center ? 'mx-auto' : '' ) ); ?>" aria-hidden="true"></div>
	<?php if ( ! empty( $args['text'] ) ) : ?>
		<p class="<?php echo esc_attr( odr_cx( 'mt-5 leading-relaxed text-muted-foreground', $odr_prominent ? 'md:text-2xl md:font-semibold md:text-navy' : '' ) ); ?>"><?php echo esc_html( $args['text'] ); ?></p>
	<?php endif; ?>
</div>
