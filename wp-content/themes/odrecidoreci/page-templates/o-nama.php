<?php
/**
 * Template Name: O nama
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

get_header();
odr_section( 'page-hero' );

$odr_image = odr_field( 'story_image' );
?>
<section class="container-x grid items-center gap-12 py-20 pb-0 md:py-24 md:pb-0 lg:grid-cols-2">
	<?php if ( $odr_image ) : ?>
		<div class="reveal">
			<?php
			echo odr_image( // phpcs:ignore
				$odr_image,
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
		<p class="eyebrow desktop-eyebrow"><?php echo esc_html( odr_field( 'story_eyebrow', 'Naša priča' ) ); ?></p>
		<h2 class="mt-3 text-4xl md:text-5xl"><?php echo esc_html( odr_field( 'story_title', get_bloginfo( 'name' ) ) ); ?></h2>
		<div class="gold-line mt-5" aria-hidden="true"></div>
		<div class="mt-6 space-y-4 leading-relaxed text-foreground/80"><?php echo wp_kses_post( odr_field( 'story_content' ) ); ?></div>
	</div>
</section>
<?php
odr_section(
	'mission-vision',
	array(
		'link'       => false,
		'show_intro' => false,
	)
);
odr_section( 'values' );
odr_section( 'cta-banner' );

get_footer();
