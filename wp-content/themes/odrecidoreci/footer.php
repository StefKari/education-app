<?php
/**
 * Site footer.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

$odr_contact = odr_contact();
?>
</main>

<footer class="bg-navy text-on-dark-muted">
	<div class="container-x grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-4">
		<div class="lg:col-span-2">
			<?php get_template_part( 'template-parts/logo', null, array( 'class' => 'h-24', 'light' => true ) ); ?>
			<p class="mt-6 max-w-sm leading-relaxed"><?php echo esc_html( odr_opt( 'footer_text', 'Gradimo znanje i veru u sopstvene mogućnosti.' ) ); ?></p>
			<?php if ( $odr_contact['instagram_url'] ) : ?>
				<div class="mt-6 flex gap-3">
					<a href="<?php echo esc_url( $odr_contact['instagram_url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram — <?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="flex h-10 w-10 items-center justify-center rounded-full border border-gold/50 text-gold transition-colors hover:bg-gold hover:text-navy">
						<?php echo odr_icon( 'instagram', 'h-4 w-4' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
		<nav aria-labelledby="footer-links-title">
			<p id="footer-links-title" class="font-serif text-xl font-semibold leading-tight text-on-dark">Brzi linkovi</p>
			<div class="gold-line mt-3 mb-5 w-10" aria-hidden="true"></div>
			<ul class="space-y-2 text-sm">
				<?php foreach ( odr_nav_items() as $odr_item ) : ?>
					<li><a href="<?php echo esc_url( $odr_item['url'] ); ?>" class="hover:text-gold"><?php echo esc_html( $odr_item['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<div>
			<p class="font-serif text-xl font-semibold leading-tight text-on-dark">Kontakt</p>
			<div class="gold-line mt-3 mb-5 w-10" aria-hidden="true"></div>
			<address class="not-italic">
				<ul class="space-y-3 text-sm">
					<li class="grid grid-cols-[auto_minmax(0,1fr)] gap-3"><?php echo odr_icon( 'map-pin', 'mt-1 h-4 w-4 shrink-0 text-gold' ); // phpcs:ignore ?><a href="<?php echo esc_url( $odr_contact['maps_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="hover:text-gold"><?php echo esc_html( $odr_contact['address'] ); ?></a></li>
					<li class="grid grid-cols-[auto_minmax(0,1fr)] gap-3"><?php echo odr_icon( 'phone', 'mt-1 h-4 w-4 shrink-0 text-gold' ); // phpcs:ignore ?><a href="<?php echo esc_attr( $odr_contact['phone_href'] ); ?>" class="hover:text-gold"><?php echo esc_html( $odr_contact['phone'] ); ?></a></li>
					<li class="grid grid-cols-[auto_minmax(0,1fr)] gap-3"><?php echo odr_icon( 'mail', 'mt-1 h-4 w-4 shrink-0 text-gold' ); // phpcs:ignore ?><a href="<?php echo esc_attr( $odr_contact['email_href'] ); ?>" class="break-words hover:text-gold"><?php echo esc_html( antispambot( $odr_contact['email'] ) ); ?></a></li>
					<?php if ( $odr_contact['instagram_url'] ) : ?>
						<li class="grid grid-cols-[auto_minmax(0,1fr)] gap-3"><?php echo odr_icon( 'instagram', 'mt-1 h-4 w-4 shrink-0 text-gold' ); // phpcs:ignore ?><a href="<?php echo esc_url( $odr_contact['instagram_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="hover:text-gold"><?php echo esc_html( $odr_contact['instagram'] ); ?></a></li>
					<?php endif; ?>
				</ul>
			</address>
		</div>
	</div>
	<div class="border-t border-on-dark/10 py-6 text-center text-xs">
		&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . odr_opt( 'footer_copyright', get_bloginfo( 'name' ) ) ); ?>
		<?php if ( get_privacy_policy_url() ) : ?>
			<span class="mx-3 inline-block h-3.5 w-px bg-gold/60 align-[-2px]" aria-hidden="true"></span><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>" class="underline underline-offset-4 hover:text-gold"><?php echo esc_html( get_the_title( (int) get_option( 'wp_page_for_privacy_policy' ) ) ); ?></a>
		<?php endif; ?>
		<?php
		$odr_credit     = odr_opt( 'footer_credit_text', 'Kari' );
		$odr_credit_url = odr_opt( 'footer_credit_url', 'https://www.linkedin.com/in/stefan-karadzic-25409319a/' );
		if ( $odr_credit ) :
			?>
			<span class="mx-3 inline-block h-3.5 w-px bg-gold/60 align-[-2px]" aria-hidden="true"></span>Created by:
			<?php if ( $odr_credit_url ) : ?>
				<a href="<?php echo esc_url( $odr_credit_url ); ?>" target="_blank" rel="noopener" class="underline underline-offset-4 hover:text-gold"><?php echo esc_html( $odr_credit ); ?></a>
			<?php else : ?>
				<?php echo esc_html( $odr_credit ); ?>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</footer>

<?php
$odr_cta_contact = odr_opt( 'mobile_cta_contact', 'Kontakt' );
$odr_cta_call    = odr_opt( 'mobile_cta_call', 'Pozovite nas' );
$odr_cta_phone   = odr_contact()['phone_href'];
if ( $odr_cta_contact || ( $odr_cta_call && $odr_cta_phone ) ) :
	?>
	<nav class="mobile-cta fixed inset-x-0 bottom-0 z-40 flex gap-3 px-4 pt-3 lg:hidden" aria-label="Brzi kontakt">
		<?php if ( $odr_cta_contact ) : ?>
			<a href="<?php echo esc_url( odr_contact_url() . '#formular' ); ?>" class="mobile-cta-btn">
				<?php echo odr_icon( 'mail', 'h-5 w-5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php echo esc_html( $odr_cta_contact ); ?>
			</a>
		<?php endif; ?>
		<?php if ( $odr_cta_call && $odr_cta_phone ) : ?>
			<a href="<?php echo esc_attr( $odr_cta_phone ); ?>" class="mobile-cta-btn">
				<?php echo odr_icon( 'phone', 'h-5 w-5' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php echo esc_html( $odr_cta_call ); ?>
			</a>
		<?php endif; ?>
	</nav>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
