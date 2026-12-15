<?php
/**
 * Theme supports, menus, image handling and front-end cleanup.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );

		register_nav_menus(
			array(
				'primary' => 'Glavni meni',
			)
		);

		// Card / subject images (4:3) and full-width hero backgrounds.
		add_image_size( 'odr-card', 1200, 900, true );
		add_image_size( 'odr-hero', 1920, 0, false );
	}
);

/**
 * Generate WebP sub-sizes for uploaded JPEG/PNG images (smaller payloads, better Lighthouse).
 */
add_filter(
	'image_editor_output_format',
	function ( $formats ) {
		$formats['image/jpeg'] = 'image/webp';
		return $formats;
	}
);

add_filter( 'wp_editor_set_quality', fn() => 78 );

/**
 * The site is written in Serbian Latin script.
 */
add_filter(
	'language_attributes',
	function ( $output ) {
		return preg_replace( '/lang="[^"]*"/', 'lang="sr-Latn"', $output ) ?: 'lang="sr-Latn"';
	}
);

/**
 * Remove front-end bloat that this theme does not use.
 */
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
		remove_action( 'wp_head', 'feed_links_extra', 3 );
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'rest_output_link_wp_head' );
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		add_filter( 'emoji_svg_url', '__return_false' );
	}
);

/**
 * Speculative prefetch of internal links makes page-to-page navigation feel instant.
 */
add_filter(
	'wp_speculation_rules_configuration',
	function ( $config ) {
		if ( is_array( $config ) ) {
			$config['mode']      = 'prerender';
			$config['eagerness'] = 'moderate';
		}
		return $config;
	}
);

/**
 * ACF options page for global content.
 */
add_action(
	'acf/init',
	function () {
		if ( function_exists( 'acf_add_options_page' ) ) {
			acf_add_options_page(
				array(
					'page_title' => 'Podešavanja sajta',
					'menu_title' => 'Podešavanja sajta',
					'menu_slug'  => 'odr-podesavanja',
					'capability' => 'edit_pages',
					'icon_url'   => 'dashicons-welcome-learn-more',
					'position'   => 3,
					'redirect'   => false,
				)
			);
		}
	}
);

/**
 * Pages are edited through ACF, so the block editor is not needed on theme templates.
 */
add_filter(
	'use_block_editor_for_post',
	function ( $use, $post ) {
		if ( 'page' !== $post->post_type ) {
			return $use;
		}
		$template = get_page_template_slug( $post );
		$is_front = (int) get_option( 'page_on_front' ) === (int) $post->ID;
		return ( $is_front || str_starts_with( (string) $template, 'page-templates/' ) ) ? false : $use;
	},
	10,
	2
);

add_action(
	'admin_init',
	function () {
		// Hide the content editor on ACF-driven pages to avoid confusion.
		$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
		if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
			return;
		}
		$template = get_page_template_slug( $post_id );
		if ( (int) get_option( 'page_on_front' ) === $post_id || str_starts_with( (string) $template, 'page-templates/' ) ) {
			remove_post_type_support( 'page', 'editor' );
		}
	}
);

/**
 * Favicons at the sizes browsers and Google expect (32 px, ICO 16/32/48, 180 px Apple, 192 px Android),
 * served from the theme instead of the core site icon, whose generated sizes were wrong.
 */
remove_action( 'wp_head', 'wp_site_icon', 99 );
add_action(
	'wp_head',
	function () {
		$base = ODR_URI . '/assets/icons/';
		printf( '<link rel="icon" href="%s" sizes="48x48">' . "\n", esc_url( $base . 'favicon.ico' ) );
		printf( '<link rel="icon" href="%s" type="image/png" sizes="32x32">' . "\n", esc_url( $base . 'favicon-32.png' ) );
		printf( '<link rel="icon" href="%s" type="image/png" sizes="192x192">' . "\n", esc_url( $base . 'icon-192.png' ) );
		printf( '<link rel="apple-touch-icon" href="%s" sizes="180x180">' . "\n", esc_url( $base . 'apple-touch-icon.png' ) );
	},
	99
);
