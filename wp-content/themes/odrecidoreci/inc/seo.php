<?php
/**
 * Titles, meta description, Open Graph and structured data.
 *
 * Skipped automatically when a dedicated SEO plugin (Yoast, Rank Math, SEOPress, AIOSEO) is active.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether a dedicated SEO plugin handles meta tags.
 *
 * @return bool
 */
function odr_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

add_filter(
	'document_title_separator',
	fn() => is_front_page() ? '–' : '|'
);

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( odr_seo_plugin_active() || ! is_singular() ) {
			return $title;
		}
		$custom = odr_field( 'seo_title' );
		return $custom ? wp_strip_all_tags( $custom ) : $title;
	}
);

/**
 * Meta description for the current request.
 *
 * @return string
 */
function odr_meta_description() {
	$desc = is_singular() ? odr_field( 'seo_description' ) : '';
	if ( ! $desc && is_page() ) {
		$desc = odr_field( 'hero_text' );
	}
	if ( ! $desc ) {
		$desc = odr_opt( 'seo_default_description', get_bloginfo( 'description' ) );
	}
	return trim( wp_strip_all_tags( (string) $desc ) );
}

/**
 * Share image URL for the current request.
 *
 * @return string
 */
function odr_meta_image() {
	$candidates = array();
	if ( is_singular() ) {
		$candidates[] = odr_field( 'seo_image' );
		$candidates[] = odr_field( 'hero_image' );
		$candidates[] = get_post_thumbnail_id();
	}
	$candidates[] = odr_opt( 'seo_default_image' );
	$candidates[] = odr_opt( 'site_logo' );
	foreach ( $candidates as $image ) {
		$id = is_array( $image ) ? ( $image['ID'] ?? 0 ) : (int) $image;
		if ( $id ) {
			$src = wp_get_attachment_image_src( $id, 'large' );
			if ( $src ) {
				return $src[0];
			}
		}
	}
	return '';
}

add_action(
	'wp_head',
	function () {
		if ( odr_seo_plugin_active() ) {
			return;
		}
		$desc  = odr_meta_description();
		$image = odr_meta_image();
		$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
		$title = wp_get_document_title();

		if ( $desc ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		printf( '<meta property="og:locale" content="sr_RS">' . "\n" );
		printf( '<meta property="og:type" content="website">' . "\n" );
		printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
		if ( $desc ) {
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
		if ( $image ) {
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
		}
		printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );
	},
	1
);

/**
 * JSON-LD: the education centre on every page, FAQ where the FAQ section is shown.
 */
add_action(
	'wp_head',
	function () {
		if ( odr_seo_plugin_active() ) {
			return;
		}
		$contact = odr_contact();
		$logo    = odr_opt( 'site_logo' );
		$logo    = $logo ? wp_get_attachment_image_url( (int) $logo, 'full' ) : '';

		$org = array(
			'@context'  => 'https://schema.org',
			'@type'     => array( 'EducationalOrganization', 'LocalBusiness' ),
			'@id'       => home_url( '/#organization' ),
			'name'      => get_bloginfo( 'name' ),
			'url'       => home_url( '/' ),
			'telephone' => $contact['phone'],
			'email'     => $contact['email'],
			'address'   => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => trim( explode( ',', $contact['address'] )[0] ),
				'addressLocality' => trim( explode( ',', $contact['address'] )[1] ?? 'Beograd' ),
				'addressCountry'  => 'RS',
			),
			'sameAs'    => array_values( array_filter( array( $contact['instagram_url'] ) ) ),
		);
		if ( $logo ) {
			$org['logo']  = $logo;
			$org['image'] = $logo;
		}
		$graph = array( $org );

		$has_faq = is_front_page() || is_page_template( array( 'page-templates/nastava.php', 'page-templates/paketi.php' ) );
		$faq     = $has_faq ? (array) odr_opt( 'faq', array() ) : array();
		if ( $faq ) {
			$graph[] = array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => array_map(
					fn( $row ) => array(
						'@type'          => 'Question',
						'name'           => $row['question'],
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => $row['answer'],
						),
					),
					$faq
				),
			);
		}
		foreach ( $graph as $item ) {
			echo '<script type="application/ld+json">' . wp_json_encode( $item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
		}
	},
	20
);
