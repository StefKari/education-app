<?php
/**
 * Section heading: eyebrow, H2, gold line and optional intro.
 *
 * Args: eyebrow, title, text (one paragraph per line), summary (direct answer paragraph),
 * center (bool, default true), prominent (bool).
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
	<?php
	/*
	 * With a direct-answer summary, a one-line prominent subtitle becomes part of the H2,
	 * so the answer paragraph follows the heading immediately (AI answer extraction).
	 */
	$odr_lines_text = odr_lines( $args['text'] ?? '' );
	$odr_subtitle   = ( $odr_prominent && ! empty( $args['summary'] ) && 1 === count( $odr_lines_text ) ) ? array_shift( $odr_lines_text ) : '';
	?>
	<h2 class="mt-3 text-4xl md:text-5xl"><?php echo esc_html( $args['title'] ?? '' ); ?><?php if ( $odr_subtitle ) : ?><span class="sr-only"> – </span><span class="mt-5 block font-sans text-base font-normal leading-relaxed text-muted-foreground md:text-2xl md:font-semibold md:text-navy"><?php echo esc_html( $odr_subtitle ); ?></span><?php endif; ?></h2>
	<div class="<?php echo esc_attr( odr_cx( 'gold-line mt-5', $odr_center ? 'mx-auto' : '', $odr_subtitle ? 'hidden' : '' ) ); ?>" aria-hidden="true"></div>
	<?php foreach ( $odr_lines_text as $odr_i => $odr_para ) : ?>
		<p class="<?php echo esc_attr( odr_cx( 'leading-relaxed text-muted-foreground', $odr_i ? 'mt-3' : 'mt-5', $odr_prominent ? 'md:text-2xl md:font-semibold md:text-navy' : '' ) ); ?>"><?php echo esc_html( $odr_para ); ?></p>
	<?php endforeach; ?>
	<?php if ( ! empty( $args['summary'] ) ) : ?>
		<p class="mx-auto mt-5 max-w-2xl leading-relaxed text-foreground/80"><?php echo esc_html( $args['summary'] ); ?></p>
	<?php endif; ?>
</div>
