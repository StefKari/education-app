<?php
/**
 * "Kako radimo": stats and steps. Compact variant for the home page,
 * detailed variant (with image) for the Pripremna nastava page.
 *
 * Args: detailed (bool), image (attachment ID), step_label (string).
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_detailed = ! empty( $args['detailed'] );
$odr_label    = $args['step_label'] ?? 'Korak';
$odr_stats    = (array) odr_opt( 'teaching_stats', array() );
$odr_steps    = array_values( array_filter( wp_list_pluck( (array) odr_opt( 'teaching_steps', array() ), 'text' ) ) );
$odr_eyebrow  = odr_opt( 'teaching_eyebrow', 'Pripremna nastava' );
$odr_title    = odr_opt( 'teaching_title', 'Kako radimo' );
$odr_text     = odr_opt( 'teaching_text', 'Priprema za malu maturu' );
$odr_summary  = odr_opt( 'teaching_summary' );

if ( $odr_detailed ) :
	$odr_image = $args['image'] ?? 0;
	?>
	<section class="bg-card py-14 md:py-16">
		<div class="container-x">
			<div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
				<div class="reveal max-w-2xl">
					<p class="eyebrow desktop-eyebrow"><?php echo esc_html( $odr_eyebrow ); ?></p>
					<h2 class="mt-3 text-4xl md:text-5xl"><?php echo esc_html( $odr_title ); ?><?php if ( $odr_text ) : ?><span class="sr-only"> – </span><span class="mt-5 block font-sans text-base font-normal leading-relaxed text-muted-foreground md:text-2xl md:font-semibold md:text-navy"><?php echo esc_html( $odr_text ); ?></span><?php endif; ?></h2>
					<?php if ( ! $odr_text ) : ?>
						<div class="gold-line mt-5" aria-hidden="true"></div>
					<?php endif; ?>
					<?php if ( $odr_summary ) : ?>
						<p class="mt-5 leading-relaxed text-foreground/80"><?php echo esc_html( $odr_summary ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( $odr_image ) : ?>
					<div class="reveal relative" style="transition-delay:120ms">
						<div class="absolute -inset-3 rounded-3xl border border-gold/40" aria-hidden="true"></div>
						<?php
						echo odr_image( // phpcs:ignore
							$odr_image,
							'large',
							array(
								'class' => 'relative aspect-[16/10] w-full rounded-2xl object-cover shadow-lift',
								'sizes' => '(min-width: 1024px) 50vw, 100vw',
							)
						);
						?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $odr_stats ) : ?>
				<ul class="mt-20 grid gap-6 md:grid-cols-3 md:gap-8">
					<?php foreach ( $odr_stats as $odr_i => $odr_s ) : ?>
						<li class="reveal rounded-2xl border border-border bg-background p-6 shadow-soft lg:p-8" style="transition-delay:<?php echo (int) $odr_i * 100; ?>ms">
							<div class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-soft text-teal"><?php echo odr_icon( $odr_s['icon'] ?: 'clock-3', 'h-6 w-6' ); // phpcs:ignore ?></div>
							<p class="mt-6 font-serif text-3xl font-semibold text-navy lg:text-4xl"><?php echo esc_html( $odr_s['value'] ); ?></p>
							<p class="mt-2 text-sm leading-relaxed text-muted-foreground"><?php echo esc_html( $odr_s['label'] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( $odr_steps ) : ?>
				<ol class="mt-12 grid gap-4 md:grid-cols-2 md:gap-5">
					<?php foreach ( $odr_steps as $odr_i => $odr_step ) : ?>
						<li class="reveal flex h-full items-center gap-4 rounded-2xl border border-border bg-background px-5 py-4 shadow-soft md:gap-5 md:px-6 md:py-5" style="transition-delay:<?php echo (int) $odr_i * 100; ?>ms">
							<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 border-gold bg-card font-serif text-xl font-semibold text-navy md:h-11 md:w-11" aria-hidden="true"><?php echo (int) $odr_i + 1; ?></div>
							<div>
								<p class="eyebrow desktop-eyebrow"><?php echo esc_html( $odr_label . ' ' . ( $odr_i + 1 ) ); ?></p>
								<p class="mt-1 leading-snug text-foreground md:text-lg"><?php echo esc_html( $odr_step ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return;
endif;
?>
<section class="container-x py-14 md:py-16">
	<?php
	odr_section(
		'section-title',
		array(
			'eyebrow'   => $odr_eyebrow,
			'title'     => $odr_title,
			'text'      => $odr_text,
			'summary'   => $odr_summary,
			'prominent' => true,
		)
	);
	?>
	<?php if ( $odr_stats ) : ?>
		<ul class="grid gap-6 sm:grid-cols-3">
			<?php foreach ( $odr_stats as $odr_i => $odr_s ) : ?>
				<li class="reveal rounded-2xl bg-navy p-8 text-center" style="transition-delay:<?php echo (int) $odr_i * 100; ?>ms">
					<p class="font-serif text-5xl font-semibold text-gold"><?php echo esc_html( $odr_s['value'] ); ?></p>
					<p class="mt-2 text-sm text-on-dark-muted"><?php echo esc_html( $odr_s['label'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<?php if ( $odr_steps ) : ?>
		<div class="relative mt-20">
		<div class="absolute left-0 right-0 top-8 hidden h-px bg-gold/60 md:block" aria-hidden="true"></div>
		<ol class="relative grid gap-10 md:grid-cols-4">
			<?php foreach ( $odr_steps as $odr_i => $odr_step ) : ?>
				<li class="reveal relative" style="transition-delay:<?php echo (int) $odr_i * 120; ?>ms">
					<div class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full border-2 border-gold bg-card font-serif text-xl font-semibold text-navy md:h-16 md:w-16 md:text-3xl" aria-hidden="true"><?php echo (int) $odr_i + 1; ?></div>
					<p class="eyebrow desktop-eyebrow mt-5"><?php echo esc_html( $odr_label . ' ' . ( $odr_i + 1 ) ); ?></p>
					<p class="mt-2 leading-relaxed text-muted-foreground md:text-xl md:text-foreground"><?php echo esc_html( $odr_step ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
		</div>
	<?php endif; ?>
</section>
