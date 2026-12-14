<?php
/**
 * Template helpers: ACF accessors, icons, images, navigation.
 *
 * @package odrecidoreci
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read a field from the "Podešavanja sajta" options page.
 *
 * @param string $name    Field name.
 * @param mixed  $default Fallback when the field is empty or ACF is inactive.
 * @return mixed
 */
function odr_opt( $name, $default = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$value = get_field( $name, 'option' );
	return ( null === $value || '' === $value || false === $value || array() === $value ) ? $default : $value;
}

/**
 * Read a field from the current (or given) post.
 *
 * @param string   $name    Field name.
 * @param mixed    $default Fallback value.
 * @param int|null $post_id Post ID, defaults to the queried object.
 * @return mixed
 */
function odr_field( $name, $default = '', $post_id = null ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$value = get_field( $name, $post_id ?: get_queried_object_id() );
	return ( null === $value || '' === $value || false === $value || array() === $value ) ? $default : $value;
}

/**
 * Join CSS class names, skipping empty values.
 *
 * @param mixed ...$classes Class strings or falsy values.
 * @return string
 */
function odr_cx( ...$classes ) {
	return trim( implode( ' ', array_filter( $classes ) ) );
}

/**
 * Return an inline Lucide SVG icon.
 *
 * @param string $name  Icon name.
 * @param string $class CSS classes.
 * @param array  $attrs Extra attributes (e.g. stroke-width).
 * @return string
 */
function odr_icon( $name, $class = 'h-6 w-6', $attrs = array() ) {
	static $icons = null;
	if ( null === $icons ) {
		$icons = require ODR_DIR . '/inc/icons-data.php';
	}
	if ( empty( $icons[ $name ] ) ) {
		return '';
	}
	$attrs = array_merge(
		array(
			'stroke-width' => '2',
		),
		$attrs
	);
	$extra = '';
	foreach ( $attrs as $key => $val ) {
		$extra .= sprintf( ' %s="%s"', esc_attr( $key ), esc_attr( $val ) );
	}
	return sprintf(
		'<svg class="%s" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"%s>%s</svg>',
		esc_attr( $class ),
		$extra,
		$icons[ $name ]
	);
}

/**
 * Icon choices offered in ACF select fields.
 *
 * @return array
 */
function odr_icon_choices() {
	return array(
		'book-open'      => 'Knjiga',
		'calculator'     => 'Kalkulator',
		'sparkles'       => 'Iskre',
		'award'          => 'Medalja',
		'shield-check'   => 'Štit',
		'user-round'     => 'Osoba',
		'users-round'    => 'Grupa',
		'eye'            => 'Oko',
		'trending-up'    => 'Rast',
		'target'         => 'Meta',
		'compass'        => 'Kompas',
		'clock-3'        => 'Sat',
		'presentation'   => 'Tabla',
		'graduation-cap' => 'Kapa',
		'quote'          => 'Navodnici',
		'check'          => 'Kvačica',
	);
}

/**
 * Render an attachment image with srcset, intrinsic size and sensible loading defaults.
 *
 * @param int|array $image ACF image (ID or array).
 * @param string    $size  Image size.
 * @param array     $attrs Attributes passed to wp_get_attachment_image().
 * @return string
 */
function odr_image( $image, $size = 'large', $attrs = array() ) {
	$id = is_array( $image ) ? ( $image['ID'] ?? 0 ) : (int) $image;
	if ( ! $id ) {
		return '';
	}
	$attrs = array_merge(
		array(
			'loading'  => 'lazy',
			'decoding' => 'async',
		),
		$attrs
	);
	if ( isset( $attrs['loading'] ) && 'eager' === $attrs['loading'] ) {
		$attrs['fetchpriority'] = $attrs['fetchpriority'] ?? 'high';
	}
	if ( ! isset( $attrs['alt'] ) ) {
		$attrs['alt'] = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	}
	return wp_get_attachment_image( $id, $size, false, $attrs );
}

/**
 * URL of the first published page that uses the given page template.
 *
 * @param string $template Template file relative to the theme.
 * @return string
 */
function odr_template_url( $template ) {
	static $cache = array();
	if ( ! isset( $cache[ $template ] ) ) {
		$pages              = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'meta_key'       => '_wp_page_template',
				'meta_value'     => $template,
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		$cache[ $template ] = $pages ? get_permalink( $pages[0] ) : home_url( '/' );
	}
	return $cache[ $template ];
}

/**
 * Contact page URL (template "Kontakt").
 *
 * @return string
 */
function odr_contact_url() {
	return odr_template_url( 'page-templates/kontakt.php' );
}

/**
 * Normalise a phone number into a tel: href.
 *
 * @param string $phone Human readable phone number.
 * @return string
 */
function odr_tel( $phone ) {
	return 'tel:' . preg_replace( '/[^+\d]/', '', (string) $phone );
}

/**
 * Global contact data from options.
 *
 * @return array
 */
function odr_contact() {
	$address = odr_opt( 'contact_address', 'Vojvode Stepe 353, Beograd' );
	$phone   = odr_opt( 'contact_phone', '+381 61 691 5242' );
	$email   = odr_opt( 'contact_email', 'centar@odrecidoreci.rs' );
	return array(
		'address'       => $address,
		'phone'         => $phone,
		'phone_href'    => odr_tel( $phone ),
		'email'         => $email,
		'email_href'    => 'mailto:' . antispambot( $email ),
		'instagram'     => odr_opt( 'contact_instagram', '@od.reci.do.reci' ),
		'instagram_url' => odr_opt( 'contact_instagram_url', 'https://instagram.com/od.reci.do.reci' ),
		'maps_url'      => odr_opt( 'contact_maps_url', 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address ) ),
	);
}

/**
 * Primary navigation items with current-page detection.
 *
 * @return array<int, array{url:string,label:string,current:bool}>
 */
function odr_nav_items() {
	static $items = null;
	if ( null !== $items ) {
		return $items;
	}
	$items     = array();
	$queried   = get_queried_object_id();
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) ) {
		$menu_items = wp_get_nav_menu_items( $locations['primary'] );
		foreach ( (array) $menu_items as $item ) {
			if ( (int) $item->menu_item_parent ) {
				continue;
			}
			$items[] = array(
				'url'     => $item->url,
				'label'   => $item->title,
				'current' => ( 'post_type' === $item->type && (int) $item->object_id === $queried )
					|| ( 'custom' === $item->type && untrailingslashit( $item->url ) === untrailingslashit( home_url( add_query_arg( array() ) ) ) ),
			);
		}
	}
	if ( ! $items ) {
		foreach ( get_pages( array( 'sort_column' => 'menu_order' ) ) as $page ) {
			$items[] = array(
				'url'     => get_permalink( $page ),
				'label'   => $page->post_title,
				'current' => $page->ID === $queried,
			);
		}
	}
	return $items;
}

/**
 * Split a textarea value into trimmed non-empty lines.
 *
 * @param string $text Raw textarea value.
 * @return string[]
 */
function odr_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
}

/**
 * Render a template part with arguments.
 *
 * @param string $name Part name in template-parts/sections.
 * @param array  $args Arguments.
 */
function odr_section( $name, $args = array() ) {
	get_template_part( 'template-parts/sections/' . $name, null, $args );
}
