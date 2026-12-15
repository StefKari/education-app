<?php
/**
 * Front page.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

get_header();

$odr_contact = odr_contact();
$odr_title   = trim( (string) odr_field( 'home_title', 'OD REČI DO REČI' ) );
$odr_words   = preg_split( '/\s+/', $odr_title );
$odr_ticker  = array_values( array_filter( wp_list_pluck( (array) odr_field( 'home_ticker', array() ), 'text' ) ) );
$odr_btn2    = odr_field( 'home_btn_secondary' );
$odr_nodes   = array(
	array( 'book-open', odr_field( 'home_label_1', 'REČ' ), 11.67, 82.69, 1 ),
	array( 'calculator', odr_field( 'home_label_2', 'BROJ' ), 50, 50, 2 ),
	array( 'graduation-cap', odr_field( 'home_label_3', 'ZNANJE' ), 88.33, 17.31, 3 ),
);
$odr_glyphs  = array(
	array( 'Š', 63.3, 65.4, 'text-6xl', 'muted', '0s' ),
	array( 'Č', 25, 23.1, 'text-5xl', 'gold', '1.4s' ),
	array( 'π', 78.3, 44.2, 'text-4xl', 'muted', '2.6s' ),
	array( 'A', 6.7, 48.1, 'text-6xl', 'muted', '3.4s' ),
	array( 'x²', 41.7, 80.8, 'text-4xl', 'gold', '4.6s' ),
	array( '7', 50, 7.7, 'text-5xl', 'muted', '5.5s' ),
	array( '=', 86.7, 73.1, 'text-5xl', 'gold', '6.3s' ),
	array( 'Z', 15, 5.8, 'text-4xl', 'muted', '7s' ),
);
$odr_notice  = odr_opt( 'notice_enabled', true ) ? odr_lines( odr_opt( 'notice_text' ) ) : array();
?>
<section class="home-hero relative isolate overflow-hidden bg-navy">
	<div class="container-x home-hero-layout relative py-16 md:py-20 xl:py-16">
		<div class="relative z-10 max-w-[37.5rem]">
			<p class="hero-rise eyebrow !text-base !text-gold" style="animation-delay:.1s"><?php echo esc_html( odr_field( 'home_eyebrow', 'Edukativni centar' ) ); ?></p>
			<h1 class="mt-4 text-5xl !text-on-dark md:text-6xl xl:text-7xl">
				<?php
				$odr_last = count( $odr_words ) - 1;
				// The title always breaks into two equal halves ("OD REČI / DO REČI") on every screen width.
				$odr_half = $odr_last > 0 ? (int) ceil( count( $odr_words ) / 2 ) - 1 : -1;
				foreach ( $odr_words as $odr_i => $odr_word ) {
					printf(
						'<span class="hero-rise inline-block%s" style="animation-delay:%.2fs">%s</span>%s',
						$odr_i === $odr_last && $odr_last > 0 ? ' !text-gold' : '',
						0.3 + $odr_i * 0.15,
						esc_html( $odr_word ),
						$odr_i === $odr_half ? ' <br>' : ( $odr_i < $odr_last ? ' ' : '' )
					);
				}
				?>
			</h1>
			<div class="hero-title-line mt-5" aria-hidden="true"></div>
			<p class="hero-rise mt-6 max-w-[32.5rem] text-lg leading-relaxed text-on-dark md:text-xl" style="animation-delay:1s"><?php echo esc_html( odr_field( 'home_text' ) ); ?></p>

			<?php if ( $odr_ticker ) : ?>
				<p class="hero-ticker hero-rise mt-7" style="animation-delay:1.2s">
					<span class="text-on-dark-muted"><?php echo esc_html( odr_field( 'home_ticker_prefix', 'Pripremamo za' ) ); ?></span>
					<span class="sr-only"><?php echo esc_html( implode( ', ', $odr_ticker ) ); ?></span>
					<span class="hero-ticker-window" aria-hidden="true">
						<span class="hero-ticker-list">
							<?php foreach ( array_merge( $odr_ticker, array( $odr_ticker[0] ) ) as $odr_item ) : ?>
								<span><?php echo esc_html( $odr_item ); ?></span>
							<?php endforeach; ?>
						</span>
					</span>
				</p>
			<?php endif; ?>

			<div class="hero-rise mt-9 flex flex-wrap gap-4" style="animation-delay:1.4s">
				<a href="<?php echo esc_attr( $odr_contact['phone_href'] ); ?>" class="btn btn-gold hero-cta"><?php echo esc_html( odr_field( 'home_btn_primary', 'Kontaktirajte nas' ) ); ?></a>
				<?php if ( ! empty( $odr_btn2['url'] ) ) : ?>
					<a href="<?php echo esc_url( $odr_btn2['url'] ); ?>" class="btn btn-hero-secondary hero-cta"<?php echo ! empty( $odr_btn2['target'] ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $odr_btn2['title'] ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<div class="learning-visual hero-fade" aria-hidden="true">
			<?php foreach ( $odr_glyphs as $odr_g ) : ?>
				<span class="learning-glyph <?php echo esc_attr( $odr_g[3] . ' ' . ( 'gold' === $odr_g[4] ? 'learning-glyph-gold' : 'learning-glyph-muted' ) ); ?>" style="left:<?php echo esc_attr( $odr_g[1] ); ?>%;top:<?php echo esc_attr( $odr_g[2] ); ?>%;animation-delay:<?php echo esc_attr( $odr_g[5] ); ?>"><?php echo esc_html( $odr_g[0] ); ?></span>
			<?php endforeach; ?>
			<svg class="absolute inset-0 h-full w-full" viewBox="0 0 600 520" fill="none">
				<path d="M 70 430 C 200 430, 210 270, 300 260 S 440 100, 530 90" stroke="currentColor" class="learning-track" stroke-width="2" stroke-dasharray="3 9" stroke-linecap="round"/>
				<path d="M 70 430 C 200 430, 210 270, 300 260 S 440 100, 530 90" pathLength="100" class="learning-progress" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
			</svg>
			<?php foreach ( $odr_nodes as $odr_n ) : ?>
				<div class="learning-point" style="left:<?php echo esc_attr( $odr_n[2] ); ?>%;top:<?php echo esc_attr( $odr_n[3] ); ?>%">
					<div class="learning-circle learning-node-<?php echo (int) $odr_n[4]; ?>">
						<span class="learning-ping learning-ping-<?php echo (int) $odr_n[4]; ?>"></span>
						<?php echo odr_icon( $odr_n[0], 'relative h-8 w-8 md:h-9 md:w-9', array( 'stroke-width' => '1.6' ) ); // phpcs:ignore ?>
					</div>
					<span class="learning-label"><?php echo esc_html( $odr_n[1] ); ?></span>
				</div>
			<?php endforeach; ?>
			<span class="learning-traveler"></span>
		</div>
	</div>
</section>

<?php if ( $odr_notice ) : ?>
	<a href="<?php echo esc_url( odr_contact_url() ); ?>" class="group flex flex-wrap items-center justify-center gap-x-4 gap-y-2 bg-gold px-5 py-5 text-center font-semibold tracking-wide text-navy transition-colors hover:bg-gold-soft md:py-6 md:text-lg">
		<span class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1">
			<?php foreach ( $odr_notice as $odr_i => $odr_part ) : ?>
				<span class="flex items-center gap-4">
					<?php if ( $odr_i > 0 ) : ?>
						<span class="h-1.5 w-1.5 rounded-full bg-navy" aria-hidden="true"></span>
					<?php endif; ?>
					<?php echo esc_html( $odr_part ); ?>
				</span>
			<?php endforeach; ?>
		</span>
		<?php echo odr_icon( 'arrow-right', 'hero-notice-arrow h-5 w-5 shrink-0' ); // phpcs:ignore ?>
	</a>
<?php endif; ?>

<?php
odr_section( 'mission-vision' );
odr_section( 'subjects' );
odr_section( 'teaching' );
odr_section( 'packages' );
odr_section( 'values' );
odr_section( 'testimonials' );
odr_section( 'faq' );
odr_section( 'cta-banner' );

get_footer();
