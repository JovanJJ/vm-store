<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package fishing-store
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function fishing_store_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'fishing_store_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function fishing_store_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'fishing_store_pingback_header' );

/**
 * Whether a variation attribute represents colors.
 *
 * @param string $attribute_name Attribute name.
 * @param string $label          Attribute label.
 * @return bool
 */
function fishing_store_is_color_attribute( $attribute_name, $label = '' ) {
	$haystack = strtolower( remove_accents( $attribute_name . ' ' . $label ) );
	$haystack = str_replace( array( '_', '-' ), ' ', $haystack );

	return (bool) preg_match( '/\bboj[a-z]*\b|\bcolou?rs?\b/', $haystack );
}

/**
 * Whether a variation attribute represents sizes.
 *
 * @param string $attribute_name Attribute name.
 * @param string $label          Attribute label.
 * @return bool
 */
function fishing_store_is_size_attribute( $attribute_name, $label = '' ) {
	$haystack = strtolower( remove_accents( $attribute_name . ' ' . $label ) );
	$haystack = str_replace( array( '_', '-' ), ' ', $haystack );

	return (bool) preg_match( '/\bvelicin[a-z]*\b|\bsizes?\b/', $haystack );
}

/**
 * Resolve a swatch color for a variation attribute term.
 *
 * WooCommerce stores the available terms, not their colors. Read the common
 * swatch meta keys first, then a hex value from the term description, and
 * finally use the term name when it is a valid CSS color keyword.
 *
 * @param WP_Term|string $term          Term object or color name.
 * @param string         $fallback_name Fallback color name.
 * @return string CSS color candidate or empty string when unavailable.
 */
function fishing_store_get_swatch_color( $term = null, $fallback_name = '' ) {
	$name = $fallback_name;
	$variation_name = $term instanceof WP_Term ? $term->name : $fallback_name;
	$known_colors = array(
		'bela'       => '#ECE9ED',
		'crna'       => '#171617',
		'roza'       => '#E999B6',
		'siva'       => '#C7C5C7',
		'maslinasta' => '#454029',
	);
	$normalized_name = strtolower( remove_accents( trim( (string) $variation_name ) ) );

	if ( isset( $known_colors[ $normalized_name ] ) ) {
		return $known_colors[ $normalized_name ];
	}

	if ( $term instanceof WP_Term ) {
		$name = $term->name;

		foreach ( array( 'color', 'product_attribute_color', 'swatch_color', '_swatch_color', 'yith_wccl_value' ) as $meta_key ) {
			$color = fishing_store_normalize_swatch_color( get_term_meta( $term->term_id, $meta_key, true ) );

			if ( $color ) {
				return $color;
			}
		}

		if ( $term->description && preg_match( '/#([0-9a-f]{3}|[0-9a-f]{6})\b/i', $term->description, $matches ) ) {
			return '#' . strtolower( $matches[1] );
		}
	}

	return fishing_store_normalize_swatch_color( $name );
}

/**
 * Normalize a swatch color for a CSS custom property.
 *
 * @param string $value Raw color value.
 * @return string Normalized hex or alphabetic color candidate, or empty string.
 */
function fishing_store_normalize_swatch_color( $value ) {
	$value = trim( (string) $value );

	if ( preg_match( '/^#?([0-9a-f]{3}|[0-9a-f]{6})$/i', $value, $matches ) ) {
		return '#' . strtolower( $matches[1] );
	}

	if ( preg_match( '/^[a-z]+$/i', $value ) ) {
		return strtolower( $value );
	}

	return '';
}
