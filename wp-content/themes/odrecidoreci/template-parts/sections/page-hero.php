<?php
/**
 * Inner page hero with background image (fields from the "Uvodni deo stranice" group).
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_eyebrow = odr_field( 'hero_eyebrow' );
$odr_title   = odr_field( 'hero_title', get_the_title() );
$odr_text    = odr_field( 'hero_text' );
$odr_image   = odr_field( 'hero_image' );
$odr_center  = (bool) odr_field( 'hero_center' );
$odr_strong  = 'strong' === odr_field( 'hero_image_style', 'soft' );
?>
<section class="relative overflow-hidden bg-navy">
	<?php
	if ( $odr_image ) {
		echo odr_image( // phpcs:ignore WordPress.Security.EscapeOutput
			$odr_image,
			'odr-hero',
			array(
				'class'   => odr_cx( 'absolute inset-0 h-full w-full object-cover object-center', $odr_strong ? 'opacity-70' : 'opacity-20' ),
				'alt'     => '',
				'loading' => 'eager',
				'sizes'   => '100vw',
			)
		);
	}
	?>
	<div class="page-hero-shade" aria-hidden="true"></div>
	<div class="<?php echo esc_attr( odr_cx( 'container-x relative py-28 md:py-32', $odr_center ? 'text-center' : '' ) ); ?>">
		<?php if ( $odr_eyebrow ) : ?>
			<p class="eyebrow desktop-eyebrow !text-gold"><?php echo esc_html( $odr_eyebrow ); ?></p>
		<?php endif; ?>
		<h1 class="<?php echo esc_attr( odr_cx( 'mt-4 max-w-3xl text-5xl !text-on-dark md:text-6xl', $odr_center ? 'mx-auto' : '' ) ); ?>"><?php echo esc_html( $odr_title ); ?></h1>
		<div class="<?php echo esc_attr( odr_cx( 'gold-line mt-6', $odr_center ? 'mx-auto' : '' ) ); ?>" aria-hidden="true"></div>
		<?php if ( $odr_text ) : ?>
			<p class="<?php echo esc_attr( odr_cx( 'mt-6 max-w-2xl leading-relaxed text-on-dark md:text-2xl', $odr_center ? 'mx-auto' : '' ) ); ?>"><?php echo esc_html( $odr_text ); ?></p>
		<?php endif; ?>
	</div>
</section>
