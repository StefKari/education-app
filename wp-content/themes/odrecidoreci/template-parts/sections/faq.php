<?php
/**
 * FAQ accordion built on native <details> (one open at a time via the name attribute).
 *
 * Args: wide (bool).
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_faq  = (array) odr_opt( 'faq', array() );
$odr_wide = ! empty( $args['wide'] );
if ( ! $odr_faq ) {
	return;
}
?>
<section class="<?php echo esc_attr( odr_cx( 'container-x py-14 md:py-16', $odr_wide ? 'max-w-5xl' : 'max-w-3xl' ) ); ?>">
	<?php
	odr_section(
		'section-title',
		array(
			'eyebrow' => odr_opt( 'faq_eyebrow', 'Pitanja' ),
			'title'   => odr_opt( 'faq_title', 'Česta pitanja' ),
		)
	);
	?>
	<div class="reveal">
		<div class="<?php echo esc_attr( odr_cx( 'rounded-2xl border border-border bg-card px-6 shadow-soft', $odr_wide ? 'md:px-10' : '' ) ); ?>">
			<?php foreach ( $odr_faq as $odr_row ) : ?>
				<details class="faq-item" name="faq">
					<summary class="<?php echo esc_attr( odr_cx( 'flex items-center justify-between gap-4 py-4 text-left font-serif text-xl font-semibold text-navy transition-colors hover:text-teal', $odr_wide ? 'md:py-6 md:text-2xl' : '' ) ); ?>">
						<h3 class="faq-q"><?php echo esc_html( $odr_row['question'] ); ?></h3>
						<?php echo odr_icon( 'chevron-down', 'faq-chevron h-4 w-4 shrink-0 text-muted-foreground' ); // phpcs:ignore ?>
					</summary>
					<div class="pb-4 text-sm leading-relaxed text-muted-foreground"><?php echo wp_kses_post( wpautop( $odr_row['answer'] ) ); ?></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
