<?php
/**
 * Parent testimonials.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_items = (array) odr_opt( 'testimonials', array() );
if ( ! $odr_items ) {
	return;
}
?>
<section class="bg-card py-14 md:py-16">
	<div class="container-x">
		<?php
		odr_section(
			'section-title',
			array(
				'eyebrow' => odr_opt( 'testimonials_eyebrow', 'Utisci roditelja' ),
				'title'   => odr_opt( 'testimonials_title', 'Poverenje koje se preporučuje' ),
				'text'    => odr_opt( 'testimonials_text' ),
			)
		);
		?>
		<div class="grid gap-8 md:grid-cols-3">
			<?php foreach ( $odr_items as $odr_i => $odr_t ) : ?>
				<div class="reveal" style="transition-delay:<?php echo (int) $odr_i * 120; ?>ms">
					<figure class="flex h-full flex-col rounded-2xl border border-border bg-background p-8 shadow-soft md:p-10">
						<?php echo odr_icon( 'quote', 'h-8 w-8 text-gold' ); // phpcs:ignore ?>
						<blockquote class="mt-6 flex-1 leading-relaxed text-foreground/80">„<?php echo esc_html( $odr_t['text'] ); ?>“</blockquote>
						<figcaption class="mt-8 border-t border-border pt-5 text-sm font-semibold text-navy"><?php echo esc_html( $odr_t['author'] ); ?></figcaption>
					</figure>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
