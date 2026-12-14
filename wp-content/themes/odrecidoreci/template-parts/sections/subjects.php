<?php
/**
 * Subjects overview cards (home page).
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_subjects = (array) odr_opt( 'subjects', array() );
if ( ! $odr_subjects ) {
	return;
}
?>
<section class="bg-card py-14 md:py-16">
	<div class="container-x">
		<?php
		odr_section(
			'section-title',
			array(
				'eyebrow' => odr_opt( 'subjects_eyebrow', 'Predmeti' ),
				'title'   => odr_opt( 'subjects_title', 'Šta učimo' ),
				'summary' => odr_opt( 'subjects_summary' ),
			)
		);
		?>
		<div class="grid gap-8 md:grid-cols-3">
			<?php foreach ( $odr_subjects as $odr_i => $odr_s ) : ?>
				<article class="reveal group rounded-2xl border border-border bg-background p-8 transition-all hover:-translate-y-1 hover:shadow-lift md:p-10" style="transition-delay:<?php echo (int) $odr_i * 120; ?>ms">
					<div class="flex h-14 w-14 items-center justify-center rounded-xl bg-teal-soft text-teal transition-colors group-hover:bg-teal group-hover:text-on-dark"><?php echo odr_icon( $odr_s['icon'] ?: 'book-open', 'h-6 w-6' ); // phpcs:ignore ?></div>
					<h3 class="mt-6 text-3xl"><?php echo esc_html( $odr_s['name'] ); ?></h3>
					<p class="mt-3 leading-relaxed text-muted-foreground"><?php echo esc_html( $odr_s['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
