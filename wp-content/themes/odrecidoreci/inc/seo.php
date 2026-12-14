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
	$desc = '';
	if ( defined( 'WPSEO_VERSION' ) && is_singular() ) {
		$desc = (string) get_post_meta( get_queried_object_id(), '_yoast_wpseo_metadesc', true );
	}
	if ( ! $desc && is_singular() ) {
		$desc = odr_field( 'seo_description' );
	}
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
 * Parse a displayed price such as "3.000" into a number; non-numeric labels ("Cena uskoro") return null.
 *
 * @param string $price Price label.
 * @return float|null
 */
function odr_schema_price( $price ) {
	$digits = preg_replace( '/[^\d,]/', '', (string) $price );
	if ( '' === $digits ) {
		return null;
	}
	return (float) str_replace( ',', '.', $digits );
}

/**
 * Build the JSON-LD @graph for the current request.
 *
 * Nodes reference each other by @id so Google can join them:
 * Organization (EducationalOrganization + LocalBusiness) <- WebSite <- WebPage -> BreadcrumbList / FAQPage.
 *
 * @return array
 */
function odr_schema_graph() {
	$home    = home_url( '/' );
	$contact = odr_contact();
	$name    = get_bloginfo( 'name' );
	$org_id  = $home . '#organization';
	$site_id = $home . '#website';
	$url     = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
	$page_id = $url . '#webpage';

	$address_parts = array_map( 'trim', explode( ',', $contact['address'] ) );

	$org = array(
		'@type'      => array( 'EducationalOrganization', 'LocalBusiness' ),
		'@id'        => $org_id,
		'name'       => $name,
		'url'        => $home,
		'description' => odr_opt( 'seo_default_description', get_bloginfo( 'description' ) ),
		'telephone'  => $contact['phone'],
		'email'      => $contact['email'],
		'address'    => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $address_parts[0] ?? '',
			'addressLocality' => $address_parts[1] ?? 'Beograd',
			'addressCountry'  => 'RS',
		),
		'areaServed' => $address_parts[1] ?? 'Beograd',
		'hasMap'     => $contact['maps_url'],
		'sameAs'     => array_values( array_filter( array( $contact['instagram_url'] ) ) ),
		'contactPoint' => array(
			'@type'             => 'ContactPoint',
			'telephone'         => $contact['phone'],
			'email'             => $contact['email'],
			'contactType'       => 'customer service',
			'availableLanguage' => array( 'sr' ),
		),
	);

	$logo_id = (int) odr_opt( 'site_logo' );
	if ( $logo_id && ( $logo = wp_get_attachment_image_src( $logo_id, 'full' ) ) ) {
		$org['logo'] = array(
			'@type'  => 'ImageObject',
			'@id'    => $home . '#logo',
			'url'    => $logo[0],
			'width'  => $logo[1],
			'height' => $logo[2],
		);
	}
	$image_id = (int) odr_opt( 'seo_default_image' );
	if ( $image_id && ( $image = wp_get_attachment_image_url( $image_id, 'large' ) ) ) {
		$org['image'] = $image;
	} elseif ( ! empty( $org['logo'] ) ) {
		$org['image'] = $org['logo']['url'];
	}
	if ( odr_opt( 'schema_price_range' ) ) {
		$org['priceRange'] = odr_opt( 'schema_price_range' );
	}
	$lat = odr_opt( 'schema_lat' );
	$lng = odr_opt( 'schema_lng' );
	if ( '' !== $lat && '' !== $lng ) {
		$org['geo'] = array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => (float) $lat,
			'longitude' => (float) $lng,
		);
	}
	$hours = array();
	foreach ( (array) odr_opt( 'schema_hours', array() ) as $row ) {
		if ( empty( $row['days'] ) || empty( $row['opens'] ) || empty( $row['closes'] ) ) {
			continue;
		}
		$hours[] = array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => array_values( (array) $row['days'] ),
			'opens'     => $row['opens'],
			'closes'    => $row['closes'],
		);
	}
	if ( $hours ) {
		$org['openingHoursSpecification'] = $hours;
	}

	// What the centre teaches.
	$subjects = array_values( array_filter( wp_list_pluck( (array) odr_opt( 'subjects', array() ), 'name' ) ) );
	if ( $subjects ) {
		$org['knowsAbout'] = array_map( fn( $s ) => mb_convert_case( mb_strtolower( $s ), MB_CASE_TITLE ), $subjects );
	}

	// Packages as an offer catalogue (price only when it is a real number).
	$offers = array();
	foreach ( (array) odr_opt( 'packages', array() ) as $pkg ) {
		if ( empty( $pkg['name'] ) ) {
			continue;
		}
		$offer = array(
			'@type'         => 'Offer',
			'url'           => add_query_arg( 'paket', rawurlencode( $pkg['name'] ), odr_contact_url() ),
			'availability'  => 'https://schema.org/InStock',
			'itemOffered'   => array(
				'@type'       => 'Service',
				'name'        => $pkg['name'],
				'description' => implode( ', ', odr_lines( $pkg['features'] ?? '' ) ),
				'provider'    => array( '@id' => $org_id ),
			),
		);
		$price = odr_schema_price( $pkg['price'] ?? '' );
		if ( null !== $price ) {
			$offer['priceSpecification'] = array(
				'@type'         => 'UnitPriceSpecification',
				'price'         => $price,
				'priceCurrency' => 'RSD',
				'unitText'      => $pkg['unit'] ?? '',
			);
		}
		$offers[] = $offer;
	}
	if ( $offers ) {
		$org['hasOfferCatalog'] = array(
			'@type'           => 'OfferCatalog',
			'name'            => odr_opt( 'packages_title', 'Paketi' ),
			'itemListElement' => $offers,
		);
	}

	$website = array(
		'@type'      => 'WebSite',
		'@id'        => $site_id,
		'url'        => $home,
		'name'       => $name,
		'description' => get_bloginfo( 'description' ),
		'inLanguage' => 'sr-Latn',
		'publisher'  => array( '@id' => $org_id ),
	);

	$webpage = array(
		'@type'      => is_page_template( 'page-templates/kontakt.php' ) ? array( 'WebPage', 'ContactPage' ) : ( is_page_template( 'page-templates/o-nama.php' ) ? array( 'WebPage', 'AboutPage' ) : 'WebPage' ),
		'@id'        => $page_id,
		'url'        => $url,
		'name'       => wp_get_document_title(),
		'isPartOf'   => array( '@id' => $site_id ),
		'about'      => array( '@id' => $org_id ),
		'inLanguage' => 'sr-Latn',
	);
	$desc = odr_meta_description();
	if ( $desc ) {
		$webpage['description'] = $desc;
	}
	$share = odr_meta_image();
	if ( $share ) {
		$webpage['primaryImageOfPage'] = array(
			'@type' => 'ImageObject',
			'url'   => $share,
		);
	}
	if ( is_singular() ) {
		$webpage['datePublished'] = get_the_date( 'c' );
		$webpage['dateModified']  = get_the_modified_date( 'c' );
	}

	$graph = array( $org, $website );

	if ( is_page() && ! is_front_page() ) {
		$crumb_id                = $url . '#breadcrumb';
		$webpage['breadcrumb']   = array( '@id' => $crumb_id );
		$graph[]                 = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $crumb_id,
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'Početna',
					'item'     => $home,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => get_the_title(),
					'item'     => $url,
				),
			),
		);
	}

	// Gallery photos as an image gallery.
	if ( is_page_template( 'page-templates/galerija.php' ) ) {
		$images = array();
		foreach ( (array) odr_field( 'gallery_rows', array() ) as $row ) {
			foreach ( (array) ( $row['photos'] ?? array() ) as $id ) {
				$id = (int) $id;
				if ( $id && ! isset( $images[ $id ] ) && ( $src = wp_get_attachment_image_url( $id, 'large' ) ) ) {
					$images[ $id ] = array(
						'@type'      => 'ImageObject',
						'contentUrl' => $src,
						'caption'    => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
					);
				}
			}
		}
		if ( $images ) {
			$webpage['@type']      = array( 'WebPage', 'CollectionPage' );
			$webpage['mainEntity'] = array(
				'@type' => 'ImageGallery',
				'name'  => odr_field( 'gallery_title', get_the_title() ),
				'image' => array_values( $images ),
			);
		}
	}

	$has_faq = is_front_page() || is_page_template( array( 'page-templates/nastava.php', 'page-templates/paketi.php' ) );
	$faq     = $has_faq ? (array) odr_opt( 'faq', array() ) : array();
	if ( $faq ) {
		$faq_id                = $url . '#faq';
		$webpage['hasPart']    = array( '@id' => $faq_id );
		$graph[]               = array(
			'@type'      => 'FAQPage',
			'@id'        => $faq_id,
			'isPartOf'   => array( '@id' => $page_id ),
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

	array_splice( $graph, 2, 0, array( $webpage ) );
	return $graph;
}

/**
 * Print the structured data graph.
 */
add_action(
	'wp_head',
	function () {
		// Our graph replaces Yoast's schema; other SEO plugins keep their own.
		if ( odr_seo_plugin_active() && ! defined( 'WPSEO_VERSION' ) ) {
			return;
		}
		$data = array(
			'@context' => 'https://schema.org',
			'@graph'   => odr_schema_graph(),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	},
	20
);
