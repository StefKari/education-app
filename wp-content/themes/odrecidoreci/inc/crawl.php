<?php
/**
 * Crawl and index hygiene for a brochure site without a blog.
 *
 * - Empty WordPress archives (category, tag, date, author) and feeds return 404 instead of thin 200 pages.
 * - On-site search results: noindex, nofollow.
 * - Mixed-case URLs 301 to their lowercase form (one canonical URL per page).
 * - robots.txt explicitly admits AI retrieval bots and points to the sitemap.
 * - REST user listing is not public (no username enumeration).
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'feed_links', 2 );
		remove_action( 'wp_head', 'feed_links_extra', 3 );
	}
);

add_action(
	'template_redirect',
	function () {
		if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return;
		}

		// Lowercase canonical paths.
		$path = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( $path && preg_match( '/[A-Z]/', $path ) && ! preg_match( '#^/(wp-content|wp-includes|wp-admin)/#', $path ) ) {
			$query = (string) wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_QUERY ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			wp_safe_redirect( home_url( strtolower( $path ) . ( $query ? '?' . $query : '' ) ), 301 );
			exit;
		}

		// The site has no blog: archives and feeds are soft-404 candidates.
		if ( is_feed() || is_category() || is_tag() || is_date() || is_author() || ( is_home() && ! is_front_page() ) ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		}
	},
	1
);

// Feeds would otherwise be served before template_redirect decides; replace them with a 404.
foreach ( array( 'do_feed', 'do_feed_rdf', 'do_feed_rss', 'do_feed_rss2', 'do_feed_atom', 'do_feed_rss2_comments', 'do_feed_atom_comments' ) as $odr_feed_hook ) {
	add_action(
		$odr_feed_hook,
		function () {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
			include get_query_template( '404' );
			exit;
		},
		1
	);
}

add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( is_search() ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
			unset( $robots['follow'] );
		}
		return $robots;
	}
);

add_filter(
	'robots_txt',
	function ( $output, $public ) {
		if ( ! $public ) {
			return $output;
		}
		$sitemap = defined( 'WPSEO_VERSION' ) ? home_url( '/sitemap_index.xml' ) : home_url( '/wp-sitemap.xml' );
		$lines   = array(
			'User-agent: *',
			'Disallow: /wp-admin/',
			'Allow: /wp-admin/admin-ajax.php',
			'',
			'# AI search and retrieval bots (ChatGPT search, Google AI, Perplexity)',
			'User-agent: OAI-SearchBot',
			'User-agent: GPTBot',
			'User-agent: ChatGPT-User',
			'User-agent: Google-Extended',
			'User-agent: PerplexityBot',
			'User-agent: Bingbot',
			'Allow: /',
			'Disallow: /wp-admin/',
			'',
			'Sitemap: ' . $sitemap,
		);
		return implode( "\n", $lines ) . "\n";
	},
	PHP_INT_MAX,
	2
);

// Only pages belong in the sitemap (no users, taxonomies or posts on this site).
add_filter(
	'wp_sitemaps_add_provider',
	fn( $provider, $name ) => 'users' === $name || 'taxonomies' === $name ? false : $provider,
	10,
	2
);
add_filter(
	'wp_sitemaps_post_types',
	fn( $types ) => array_intersect_key( $types, array( 'page' => true ) )
);

add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);
