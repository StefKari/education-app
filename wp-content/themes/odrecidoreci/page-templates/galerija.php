<?php
/**
 * Template Name: Galerija
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

get_header();

$odr_contact = odr_contact();
$odr_ticker  = array_values( array_filter( wp_list_pluck( (array) odr_field( 'gallery_ticker', array() ), 'text' ) ) );
$odr_rows    = (array) odr_field( 'gallery_rows', array() );

/**
 * Render one gallery photo at its natural aspect ratio (fixed height, auto width).
 *
 * @param int  $id        Attachment ID.
 * @param bool $duplicate Whether this is the visual loop copy (hidden from assistive tech).
 * @param bool $eager     Load immediately.
 */
$odr_photo = function ( $id, $duplicate, $eager ) {
	$meta  = wp_get_attachment_metadata( $id );
	$ratio = ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) ? $meta['width'] / $meta['height'] : 4 / 3;
	$attrs = array(
		'class'   => 'gal-photo',
		'loading' => $eager ? 'eager' : 'lazy',
		'sizes'   => sprintf( '(max-width: 767px) %dpx, %dpx', round( 320 * $ratio ), round( 384 * $ratio ) ),
	);
	if ( $eager ) {
		$attrs['fetchpriority'] = 'auto';
	}
	if ( $duplicate ) {
		$attrs['alt'] = '';
	}
	echo odr_image( $id, 'large', $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput
};
?>
<section class="gallery-hero relative overflow-hidden px-6 py-20 md:py-28">
	<div class="relative mx-auto flex max-w-3xl flex-col items-center text-center">
		<p class="eyebrow desktop-eyebrow hero-rise"><?php echo esc_html( odr_field( 'gallery_eyebrow', 'Galerija' ) ); ?></p>
		<h1 class="hero-rise mt-4 text-5xl md:text-7xl" style="animation-delay:.2s"><?php echo esc_html( odr_field( 'gallery_title', get_the_title() ) ); ?></h1>
		<div class="gold-line hero-rise mt-7" style="animation-delay:.4s" aria-hidden="true"></div>
		<?php if ( $odr_ticker ) : ?>
			<p class="hero-rise mt-8 flex flex-col items-center gap-1" style="animation-delay:.6s">
				<span class="text-muted-foreground"><?php echo esc_html( odr_field( 'gallery_ticker_prefix', 'Ovde se uči' ) ); ?></span>
				<span class="sr-only"><?php echo esc_html( implode( ', ', $odr_ticker ) ); ?></span>
				<span class="gal-ticker-window" aria-hidden="true">
					<span class="gal-ticker-list">
						<?php foreach ( array_merge( $odr_ticker, array( $odr_ticker[0] ) ) as $odr_t ) : ?>
							<span><?php echo esc_html( $odr_t ); ?></span>
						<?php endforeach; ?>
					</span>
				</span>
			</p>
		<?php endif; ?>
		<?php if ( odr_field( 'gallery_text' ) ) : ?>
			<p class="hero-rise mt-7 max-w-xl leading-relaxed text-muted-foreground" style="animation-delay:.8s"><?php echo esc_html( odr_field( 'gallery_text' ) ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
foreach ( $odr_rows as $odr_r => $odr_row ) :
	$odr_dark   = 0 === $odr_r % 2;
	$odr_photos = array_filter( array_map( 'intval', (array) ( $odr_row['photos'] ?? array() ) ) );
	?>
	<section class="<?php echo esc_attr( odr_cx( 'overflow-hidden py-14 md:py-16', $odr_dark ? 'bg-navy' : 'bg-background' ) ); ?>" aria-labelledby="galerija-<?php echo (int) $odr_r; ?>">
		<div class="reveal container-x flex flex-wrap items-end justify-between gap-x-10 gap-y-4">
			<div class="flex items-baseline gap-5">
				<span class="font-serif text-3xl font-semibold text-gold" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $odr_r + 1 ) ); ?></span>
				<h2 id="galerija-<?php echo (int) $odr_r; ?>" class="<?php echo esc_attr( odr_cx( 'text-4xl md:text-5xl', $odr_dark ? '!text-on-dark' : '' ) ); ?>"><?php echo esc_html( $odr_row['title'] ); ?></h2>
			</div>
			<?php if ( ! empty( $odr_row['text'] ) ) : ?>
				<p class="<?php echo esc_attr( odr_cx( 'max-w-md whitespace-pre-line leading-relaxed', $odr_dark ? 'text-on-dark-muted' : 'text-muted-foreground' ) ); ?>"><?php echo esc_html( $odr_row['text'] ); ?></p>
			<?php endif; ?>
		</div>
		<div class="relative mt-8">
			<?php if ( ! empty( $odr_row['words'] ) ) : ?>
				<div aria-hidden="true" class="overflow-hidden">
					<div class="<?php echo esc_attr( odr_cx( 'gal-words', $odr_dark ? 'gal-words-dark gal-reverse' : 'gal-words-light' ) ); ?>">
						<span><?php echo esc_html( $odr_row['words'] ); ?></span><span><?php echo esc_html( $odr_row['words'] ); ?></span>
					</div>
				</div>
			<?php endif; ?>
			<?php if ( $odr_photos ) : ?>
				<div class="gal-strip">
					<ul class="<?php echo esc_attr( odr_cx( 'gal-track', $odr_r % 2 ? 'gal-reverse' : '' ) ); ?>">
						<?php foreach ( $odr_photos as $odr_id ) : ?>
							<li class="shrink-0"><?php $odr_photo( $odr_id, false, 0 === $odr_r ); ?></li>
						<?php endforeach; ?>
						<?php foreach ( $odr_photos as $odr_id ) : ?>
							<li class="shrink-0" aria-hidden="true"><?php $odr_photo( $odr_id, true, false ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endforeach; ?>

<section class="bg-gold">
	<div class="container-x flex flex-wrap items-center justify-between gap-6 py-12">
		<div>
			<h2 class="text-4xl md:text-5xl"><?php echo esc_html( odr_field( 'gallery_cta_title', 'Pozovite nas i rezervišite svoje mesto na vreme!' ) ); ?></h2>
			<div class="mt-6 flex flex-wrap gap-x-12 gap-y-4 text-xl font-semibold text-navy md:text-2xl">
				<a href="<?php echo esc_url( $odr_contact['maps_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="underline-offset-4 hover:underline"><?php echo esc_html( $odr_contact['address'] ); ?></a>
				<a href="<?php echo esc_attr( $odr_contact['phone_href'] ); ?>" class="underline-offset-4 hover:underline"><?php echo esc_html( $odr_contact['phone'] ); ?></a>
			</div>
		</div>
		<a href="<?php echo esc_attr( $odr_contact['phone_href'] ); ?>" class="btn btn-primary"><?php echo esc_html( odr_field( 'gallery_cta_button', 'Kontaktirajte nas' ) ); ?></a>
	</div>
</section>
<?php
get_footer();
