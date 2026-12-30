<?php
/**
 * Delivery fees by city, as a WooCommerce shipping method.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

add_action( 'woocommerce_shipping_init', fn() => require_once get_template_directory() . '/inc/class-kalapu-city-shipping.php' );
add_filter( 'woocommerce_shipping_methods', fn( $methods ) => $methods + array( 'kalapu_city' => 'Kalapu_City_Shipping' ) );

/**
 * Read a "City | fee" table.
 *
 * @param string $text One city per line.
 * @return array{0: array<string,float>, 1: string[]} Fees by city, and lines that could not be read.
 */
function kalapu_parse_cities( $text ) {
	$cities = array();
	$bad    = array();
	foreach ( preg_split( '/\R/', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$cut  = strrpos( $line, '|' );
		$city = false === $cut ? '' : sanitize_text_field( substr( $line, 0, $cut ) );
		$fee  = false === $cut ? '' : str_replace( ',', '', trim( substr( $line, $cut + 1 ) ) );
		if ( '' === $city || ! is_numeric( $fee ) || (float) $fee < 0 ) {
			$bad[] = $line;
		} else {
			$cities[ $city ] = (float) $fee;
		}
	}
	return array( $cities, $bad );
}

/**
 * Compare city names without minding case or spacing.
 *
 * @param string $city Name.
 * @return string
 */
function kalapu_city_key( $city ) {
	return strtolower( preg_replace( '/\s+/', ' ', trim( html_entity_decode( (string) $city, ENT_QUOTES, 'UTF-8' ) ) ) );
}

/**
 * Enabled shipping methods for Sri Lanka.
 *
 * @return WC_Shipping_Method[]
 */
function kalapu_shipping_methods() {
	static $methods = null;
	if ( null === $methods ) {
		WC()->shipping(); // Loads the method classes.
		$zone    = WC_Shipping_Zones::get_zone_matching_package(
			array(
				'destination' => array(
					'country'  => 'LK',
					'state'    => '',
					'postcode' => '',
				),
			)
		);
		$methods = $zone->get_shipping_methods( true );
	}
	return $methods;
}

/**
 * Cities we deliver to, for the checkout list. Empty when the method is not in use.
 *
 * @return string[]
 */
function kalapu_cities() {
	$cities = array();
	foreach ( kalapu_shipping_methods() as $method ) {
		if ( $method instanceof Kalapu_City_Shipping ) {
			$cities += $method->get_cities();
		}
	}
	return array_keys( $cities );
}

add_shortcode( 'kalapu_delivery_fees', 'kalapu_fees_shortcode' );
/**
 * [kalapu_delivery_fees]: the current fee table, for the FAQ.
 *
 * @return string
 */
function kalapu_fees_shortcode() {
	$cities = array();
	foreach ( kalapu_shipping_methods() as $method ) {
		if ( $method instanceof Kalapu_City_Shipping ) {
			$cities += $method->get_cities();
		}
	}
	if ( ! $cities ) {
		return '';
	}
	$html = '<table class="fees"><thead><tr><th scope="col">' . esc_html__( 'City', 'kalapu' ) . '</th><th scope="col">' . esc_html__( 'Delivery fee', 'kalapu' ) . '</th></tr></thead><tbody>';
	foreach ( $cities as $city => $fee ) {
		$html .= '<tr><td>' . esc_html( $city ) . '</td><td>' . wp_kses_post( wc_price( $fee ) ) . '</td></tr>';
	}
	return $html . '</tbody></table>';
}
