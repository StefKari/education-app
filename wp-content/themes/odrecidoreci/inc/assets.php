<?php
/**
 * Styles, scripts and resource hints.
 *
 * The compiled Tailwind CSS is small, so it is inlined into <head> to avoid a
 * render-blocking request. Main JS is deferred.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the current request renders one of the theme's own templates (no block content).
 *
 * @return bool
 */
function odr_is_theme_template() {
	return is_front_page() || is_page_template() && str_starts_with( (string) get_page_template_slug(), 'page-templates/' );
}

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_script( 'odr-main', ODR_URI . '/assets/js/main.js', array(), (string) filemtime( ODR_DIR . '/assets/js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );

		if ( odr_is_theme_template() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'wp-block-library-theme' );
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
			wp_dequeue_style( 'core-block-supports' );
		}

		// Contact Form 7 assets only where the form is rendered; its CSS is replaced by theme styles.
		wp_dequeue_style( 'contact-form-7' );
		if ( ! is_page_template( 'page-templates/kontakt.php' ) ) {
			wp_dequeue_script( 'contact-form-7' );
			wp_dequeue_script( 'swv' );
			wp_dequeue_script( 'wpcf7-recaptcha' );
			wp_dequeue_script( 'google-recaptcha' );
		}
	},
	100
);

add_action(
	'wp_head',
	function () {
		// Flag JS availability before first paint (used by scroll-reveal styles).
		echo "<script>document.documentElement.classList.add('js')</script>\n";

		$fonts = array(
			'montserrat-latin-wght-normal.woff2',
			'cormorant-garamond-latin-wght-normal.woff2',
		);
		foreach ( $fonts as $font ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( ODR_URI . '/assets/fonts/' . $font ) );
		}

		$css_file = ODR_DIR . '/assets/css/main.css';
		if ( is_readable( $css_file ) ) {
			$css = (string) file_get_contents( $css_file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			// Relative font URLs must resolve against the theme once the CSS is inlined.
			$css = str_replace( '../fonts/', ODR_URI . '/assets/fonts/', $css );
			echo '<style id="odr-main-css">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	},
	2
);

/**
 * Preload the LCP hero image on pages that have one.
 */
add_action(
	'wp_head',
	function () {
		if ( ! is_page() || is_front_page() ) {
			return;
		}
		$image = odr_field( 'hero_image' );
		$id    = is_array( $image ) ? ( $image['ID'] ?? 0 ) : (int) $image;
		if ( ! $id ) {
			return;
		}
		$src    = wp_get_attachment_image_src( $id, 'odr-hero' );
		$srcset = wp_get_attachment_image_srcset( $id, 'odr-hero' );
		if ( $src ) {
			printf(
				'<link rel="preload" as="image" href="%s" imagesrcset="%s" imagesizes="100vw" fetchpriority="high">' . "\n",
				esc_url( $src[0] ),
				esc_attr( (string) $srcset )
			);
		}
	},
	3
);
