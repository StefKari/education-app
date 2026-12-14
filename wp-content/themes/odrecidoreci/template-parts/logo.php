<?php
/**
 * Logo linking to the home page.
 *
 * @package odrecidoreci
 *
 * Args: class (string) image height classes, light (bool) white pill background for dark areas,
 * eager (bool) load immediately (default true unless light).
 */

defined( 'ABSPATH' ) || exit;

$odr_class = $args['class'] ?? 'h-16';
$odr_light = ! empty( $args['light'] );
$odr_eager = ! $odr_light && ( $args['eager'] ?? true );
$odr_logo  = (int) odr_opt( 'site_logo' );
$odr_name  = get_bloginfo( 'name' );

$odr_img = $odr_logo
	? odr_image(
		$odr_logo,
		'medium_large',
		array(
			'class'         => odr_cx( 'w-auto', $odr_class ),
			'alt'           => $odr_name . ' — Edukativni centar',
			'loading'       => $odr_eager ? 'eager' : 'lazy',
			'fetchpriority' => 'auto',
			'sizes'         => '(min-width: 1024px) 240px, 160px',
		)
	)
	: '<span class="font-serif text-2xl font-semibold text-navy">' . esc_html( $odr_name ) . '</span>';
?>
<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex" aria-label="<?php echo esc_attr( $odr_name ); ?> — početna strana" rel="home">
	<?php if ( $odr_light ) : ?>
		<span class="inline-flex items-center justify-center rounded-2xl bg-card px-4 py-2 shadow-soft"><?php echo $odr_img; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
	<?php else : ?>
		<?php echo $odr_img; // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<?php endif; ?>
</a>
