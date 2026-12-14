<?php
/**
 * "Ko smo mi" intro with mission and vision cards.
 *
 * Args: link (bool, default true), show_intro (bool, default true).
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_link  = $args['link'] ?? true;
$odr_intro = $args['show_intro'] ?? true;
$odr_cards = array(
	array( 'target', odr_opt( 'mission_title', 'Misija' ), odr_opt( 'mission_text' ) ),
	array( 'compass', odr_opt( 'vision_title', 'Vizija' ), odr_opt( 'vision_text' ) ),
);
?>
<section class="<?php echo esc_attr( odr_cx( 'container-x py-14 md:py-16', $odr_intro ? '' : 'pb-0 md:pb-0' ) ); ?>">
	<?php
	odr_section(
		'section-title',
		array(
			'eyebrow' => odr_opt( 'about_eyebrow', 'O nama' ),
			'title'   => $odr_intro ? odr_opt( 'about_title', 'Ko smo mi?' ) : odr_opt( 'about_title_alt', 'Misija i vizija' ),
			'text'    => $odr_intro ? odr_opt( 'about_intro' ) : '',
		)
	);
	?>
	<div class="grid gap-6 md:grid-cols-2">
		<?php foreach ( $odr_cards as $odr_i => $odr_card ) : ?>
			<div class="reveal rounded-2xl border border-border bg-card p-10 shadow-soft" style="transition-delay:<?php echo (int) $odr_i * 120; ?>ms">
				<?php echo odr_icon( $odr_card[0], 'h-8 w-8 text-gold' ); // phpcs:ignore ?>
				<h3 class="mt-5 text-3xl"><?php echo esc_html( $odr_card[1] ); ?></h3>
				<p class="mt-4 leading-relaxed text-foreground/80"><?php echo esc_html( $odr_card[2] ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
	<?php if ( $odr_link ) : ?>
		<div class="mt-10 text-center">
			<a href="<?php echo esc_url( odr_template_url( 'page-templates/o-nama.php' ) ); ?>" class="font-semibold text-teal underline-offset-4 hover:underline"><?php echo esc_html( odr_opt( 'about_link_text', 'Saznaj više →' ) ); ?></a>
		</div>
	<?php endif; ?>
</section>
