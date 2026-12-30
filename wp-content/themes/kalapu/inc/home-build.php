<?php
/**
 * Home page layout "Three dishes": full-screen dishes that build themselves, one per step.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether this request shows the three-dish home page.
 *
 * @return bool
 */
function kalapu_is_build() {
	return is_front_page() && 'full' !== kalapu_opt( 'home_layout' );
}

add_filter( 'body_class', fn( $classes ) => kalapu_is_build() ? array_merge( $classes, array( 'is-build' ), kalapu_opt( 'notice' ) ? array( 'has-notice' ) : array() ) : $classes );

/**
 * Film for one dish, or an empty array when only the picture should be shown.
 *
 * @param int $i Dish, 1 to 3.
 * @return array Addresses with the keys wide and phone.
 */
function kalapu_build_film( $i ) {
	$wide = wp_get_attachment_url( (int) kalapu_opt( "build{$i}_video" ) );
	if ( $wide ) {
		$phone = wp_get_attachment_url( (int) kalapu_opt( "build{$i}_phone" ) );
		return array(
			'wide'  => $wide,
			'phone' => $phone ? $phone : $wide,
		);
	}
	// The supplied film starts and ends on the supplied pictures, so it only fits those.
	if ( (int) kalapu_opt( "build{$i}_start" ) || (int) kalapu_opt( "build{$i}_end" ) || ! file_exists( get_theme_file_path( "assets/video/build-$i.mp4" ) ) ) {
		return array();
	}
	return array(
		'wide'  => add_query_arg( 'ver', KALAPU_VERSION, get_theme_file_uri( "assets/video/build-$i.mp4" ) ),
		'phone' => add_query_arg( 'ver', KALAPU_VERSION, get_theme_file_uri( "assets/video/build-$i-phone.mp4" ) ),
	);
}

/**
 * What the order form of a dish needs.
 *
 * Dishes that need more than one short choice are ordered on their own page.
 *
 * @param WC_Product $product Dish.
 * @return array|null Null when the dish needs its own page. Keys: sizes, attribute, group.
 */
function kalapu_build_form( $product ) {
	$form = array(
		'sizes'     => array(),
		'attribute' => '',
		'group'     => null,
	);
	if ( $product->is_type( 'variable' ) ) {
		$attributes = $product->get_variation_attributes();
		if ( 1 !== count( $attributes ) ) {
			return null;
		}
		$name              = (string) key( $attributes );
		$form['attribute'] = $name;
		$key               = 'attribute_' . sanitize_title( $name );
		foreach ( $product->get_available_variations( 'objects' ) as $size ) {
			$value = $size->get_variation_attributes()[ $key ] ?? '';
			if ( '' === $value ) {
				return null;
			}
			if ( ! $size->is_purchasable() || ! $size->is_in_stock() ) {
				continue;
			}
			$term            = taxonomy_exists( $name ) ? get_term_by( 'slug', $value, $name ) : false;
			$form['sizes'][] = array(
				'value' => $value,
				'label' => $term ? $term->name : $value,
				'price' => $size->get_price_html(),
			);
		}
		if ( ! $form['sizes'] || count( $form['sizes'] ) > 4 ) {
			return null;
		}
	} elseif ( ! $product->is_type( 'simple' ) ) {
		return null;
	}
	foreach ( kalapu_options( $product ) as $group ) {
		if ( ! $group['required'] ) {
			continue; // Optional extras are offered on the dish page.
		}
		if ( $form['group'] || $form['sizes'] || 'checkbox' === $group['type'] ) {
			return null;
		}
		$form['group'] = $group;
	}
	return $form;
}

/**
 * "Needs 3 hours' notice", or an empty string.
 *
 * @param WC_Product $product Dish.
 * @return string
 */
function kalapu_build_notice( $product ) {
	$minutes = (int) $product->get_meta( '_kalapu_notice' );
	if ( $minutes < 60 ) {
		return '';
	}
	$hours = $minutes / 60;
	/* translators: %s: number of hours. */
	return sprintf( _n( 'Needs %s hour’s notice', 'Needs %s hours’ notice', (int) ceil( $hours ), 'kalapu' ), number_format_i18n( $hours, $minutes % 60 ? 1 : 0 ) );
}

add_action( 'wp_loaded', 'kalapu_build_match_size', 15 );
/**
 * Find the size when a form names it without WooCommerce's own script, which normally does this in the browser.
 * WooCommerce checks and adds the dish right after, at priority 20.
 */
function kalapu_build_match_size() {
	// phpcs:disable WordPress.Security.NonceVerification -- the same public request WooCommerce handles without a nonce.
	if ( ! function_exists( 'wc_get_product' ) || empty( $_POST['add-to-cart'] ) || ! is_numeric( $_POST['add-to-cart'] ) || ! empty( $_REQUEST['variation_id'] ) ) {
		return;
	}
	$product = wc_get_product( absint( $_POST['add-to-cart'] ) );
	if ( ! $product || ! $product->is_type( 'variable' ) ) {
		return;
	}
	$picked = array();
	foreach ( array_keys( $product->get_variation_attributes() ) as $name ) {
		$key = 'attribute_' . sanitize_title( $name );
		if ( empty( $_POST[ $key ] ) || ! is_string( $_POST[ $key ] ) ) {
			return;
		}
		$picked[ $key ] = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
	}
	// phpcs:enable
	$found = WC_Data_Store::load( 'product' )->find_matching_product_variation( $product, $picked );
	if ( $found ) {
		$_REQUEST['variation_id'] = $found;
	}
}

/**
 * Leave out links that the main menu, printed just above, already has.
 *
 * @param array $items Menu items.
 * @return array
 */
function kalapu_build_new_links( $items ) {
	$places = get_nav_menu_locations();
	$main   = empty( $places['main'] ) ? array() : wp_get_nav_menu_items( $places['main'] );
	$known  = wp_list_pluck( $main ? $main : array(), 'url' );
	return array_filter( $items, fn( $item ) => ! in_array( $item->url, $known, true ) );
}

/**
 * Print a small line drawing. The control around it carries the label.
 *
 * @param string $name Drawing.
 */
function kalapu_build_icon( $name ) {
	$icons                       = array(
		'bag'   => array( '0 0 36 38', 2, '<path d="M4 12h28l-2 23H6z" stroke-linejoin="round"/><path d="M12 15V9a6 6 0 0 1 12 0v6"/>' ),
		'menu'  => array( '0 0 36 38', 2, '<path d="M3 14h30M3 25h30"/>' ),
		'less'  => array( '0 0 18 18', 1.8, '<path d="M3 9h12"/>' ),
		'more'  => array( '0 0 18 18', 1.8, '<path d="M3 9h12M9 3v12"/>' ),
		'arrow' => array( '0 0 34 20', 2, '<path d="M2 2l15 15L32 2"/>' ),
	);
	list( $box, $width, $paths ) = $icons[ $name ];
	echo '<svg viewBox="' . esc_attr( $box ) . '" fill="none" stroke="currentColor" stroke-width="' . esc_attr( $width ) . '" aria-hidden="true" focusable="false">' . $paths . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup.
}
