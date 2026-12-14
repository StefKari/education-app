<?php
/**
 * Yoast SEO integration.
 *
 * Yoast owns titles, meta descriptions, Open Graph, canonical, robots meta and the XML sitemap.
 * The theme keeps its own, more complete JSON-LD graph (inc/seo.php), so Yoast's schema output
 * is switched off to avoid two competing graphs. The ACF "SEO" box is hidden while Yoast is active.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WPSEO_VERSION' ) ) {
	return;
}

add_filter( 'wpseo_json_ld_output', '__return_false' );

// Hide the theme's ACF SEO box; Yoast's meta box is the single place to edit SEO.
add_filter(
	'acf/load_field_group',
	function ( $group ) {
		if ( isset( $group['key'] ) && 'group_odr_seo' === $group['key'] ) {
			$group['active'] = false;
		}
		return $group;
	}
);

// Open Graph image fallback: the page hero image when no Yoast social image is set.
add_filter(
	'wpseo_add_opengraph_images',
	function ( $images ) {
		if ( ! is_page() ) {
			return;
		}
		$id = get_queried_object_id();
		if ( get_post_meta( $id, '_yoast_wpseo_opengraph-image', true ) ) {
			return;
		}
		$hero = (int) odr_field( 'hero_image', 0, $id );
		if ( $hero && is_object( $images ) && method_exists( $images, 'add_image_by_id' ) ) {
			$images->add_image_by_id( $hero );
		}
	}
);

// Strip the Yoast HTML comments from the page source.
add_filter( 'wpseo_debug_markers', '__return_false' );
