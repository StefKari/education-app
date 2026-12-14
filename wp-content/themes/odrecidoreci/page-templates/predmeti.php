<?php
/**
 * Template Name: Predmeti
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

get_header();
odr_section( 'page-hero' );

$odr_label = odr_field( 'subject_label', 'Predmet' );
?>
<div class="container-x space-y-16 py-14 md:space-y-20 md:py-16">
	<?php foreach ( (array) odr_opt( 'subjects', array() ) as $odr_i => $odr_s ) : ?>
		<section class="grid items-center gap-12 lg:grid-cols-2" aria-labelledby="predmet-<?php echo (int) $odr_i; ?>">
			<?php if ( ! empty( $odr_s['image'] ) ) : ?>
				<div class="<?php echo esc_attr( odr_cx( 'reveal', $odr_i % 2 ? 'lg:order-2' : '' ) ); ?>">
					<?php
					echo odr_image( // phpcs:ignore
						$odr_s['image'],
						'odr-card',
						array(
							'class' => 'aspect-[4/3] w-full rounded-3xl object-cover shadow-lift',
							'sizes' => '(min-width: 1024px) 50vw, 100vw',
						)
					);
					?>
				</div>
			<?php endif; ?>
			<div class="reveal" style="transition-delay:120ms">
				<p class="eyebrow"><?php echo esc_html( sprintf( '%s %02d', $odr_label, $odr_i + 1 ) ); ?></p>
				<h2 id="predmet-<?php echo (int) $odr_i; ?>" class="mt-3 text-4xl md:text-5xl"><?php echo esc_html( $odr_s['name'] ); ?></h2>
				<div class="gold-line mt-5" aria-hidden="true"></div>
				<p class="mt-6 leading-relaxed text-muted-foreground"><?php echo esc_html( $odr_s['text'] ); ?></p>
			</div>
		</section>
	<?php endforeach; ?>
</div>
<?php
odr_section( 'cta-banner' );

get_footer();
