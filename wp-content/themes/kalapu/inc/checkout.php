<?php
/**
 * Checkout and address fields for Sri Lanka.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_states', 'kalapu_districts' );
/**
 * Districts as Sri Lanka's "states", grouped by province. Uses ISO 3166-2 codes, so the
 * district works everywhere WooCommerce shows an address and in shipping zones.
 *
 * @param array $states States.
 * @return array
 */
function kalapu_districts( $states ) {
	$provinces = array(
		__( 'Western', 'kalapu' )       => array(
			'11' => __( 'Colombo', 'kalapu' ),
			'12' => __( 'Gampaha', 'kalapu' ),
			'13' => __( 'Kalutara', 'kalapu' ),
		),
		__( 'Central', 'kalapu' )       => array(
			'21' => __( 'Kandy', 'kalapu' ),
			'22' => __( 'Matale', 'kalapu' ),
			'23' => __( 'Nuwara Eliya', 'kalapu' ),
		),
		__( 'Southern', 'kalapu' )      => array(
			'31' => __( 'Galle', 'kalapu' ),
			'32' => __( 'Matara', 'kalapu' ),
			'33' => __( 'Hambantota', 'kalapu' ),
		),
		__( 'Northern', 'kalapu' )      => array(
			'41' => __( 'Jaffna', 'kalapu' ),
			'42' => __( 'Kilinochchi', 'kalapu' ),
			'43' => __( 'Mannar', 'kalapu' ),
			'44' => __( 'Vavuniya', 'kalapu' ),
			'45' => __( 'Mullaitivu', 'kalapu' ),
		),
		__( 'Eastern', 'kalapu' )       => array(
			'51' => __( 'Batticaloa', 'kalapu' ),
			'52' => __( 'Ampara', 'kalapu' ),
			'53' => __( 'Trincomalee', 'kalapu' ),
		),
		__( 'North Western', 'kalapu' ) => array(
			'61' => __( 'Kurunegala', 'kalapu' ),
			'62' => __( 'Puttalam', 'kalapu' ),
		),
		__( 'North Central', 'kalapu' ) => array(
			'71' => __( 'Anuradhapura', 'kalapu' ),
			'72' => __( 'Polonnaruwa', 'kalapu' ),
		),
		__( 'Uva', 'kalapu' )           => array(
			'81' => __( 'Badulla', 'kalapu' ),
			'82' => __( 'Monaragala', 'kalapu' ),
		),
		__( 'Sabaragamuwa', 'kalapu' )  => array(
			'91' => __( 'Ratnapura', 'kalapu' ),
			'92' => __( 'Kegalle', 'kalapu' ),
		),
	);
	$list      = array();
	foreach ( $provinces as $province => $districts ) {
		foreach ( $districts as $code => $district ) {
			/* translators: 1: district, 2: province. */
			$list[ "LK-$code" ] = sprintf( __( '%1$s (%2$s Province)', 'kalapu' ), $district, $province );
		}
	}
	$states['LK'] = $list;
	return $states;
}

add_filter( 'woocommerce_get_country_locale_default', 'kalapu_locale_default' );
/**
 * Labels WooCommerce's script re-applies when the country changes.
 *
 * @param array $fields Fields.
 * @return array
 */
function kalapu_locale_default( $fields ) {
	$fields['address_1']['label']       = __( 'Address', 'kalapu' );
	$fields['address_1']['placeholder'] = __( 'House number, street, lane', 'kalapu' );
	$fields['city']['label']            = __( 'City', 'kalapu' );
	$fields['postcode']['label']        = __( 'Postcode', 'kalapu' );
	$fields['phone']                    = array(
		'label'       => __( 'Mobile number', 'kalapu' ),
		'required'    => true,
		'priority'    => 30,
		'class'       => array( 'form-row-first' ),
		'placeholder' => '077 123 4567',
	) + ( $fields['phone'] ?? array() );
	return $fields;
}

add_filter( 'woocommerce_get_country_locale', 'kalapu_locale' );
/**
 * Rules for Sri Lankan addresses.
 *
 * @param array $locale Locale.
 * @return array
 */
function kalapu_locale( $locale ) {
	$locale['LK'] = array(
		'state'    => array(
			'label'    => __( 'District', 'kalapu' ),
			'required' => false,
			'hidden'   => ! kalapu_opt( 'ask_district' ),
		),
		'postcode' => array(
			'required' => false,
			'priority' => 90,
		),
	);
	return $locale;
}

add_filter( 'woocommerce_billing_fields', 'kalapu_billing_fields', 20 );
/**
 * Short, mobile-first form. Used at checkout and in the account.
 *
 * @param array $fields Fields.
 * @return array
 */
function kalapu_billing_fields( $fields ) {
	unset( $fields['billing_company'], $fields['billing_address_2'] );
	if ( isset( $fields['billing_phone'] ) ) {
		$fields['billing_phone'] = array(
			'label'       => __( 'Mobile number', 'kalapu' ),
			'required'    => true,
			'priority'    => 30,
			'placeholder' => '077 123 4567',
			'class'       => array( 'form-row-first' ),
		) + $fields['billing_phone'];
	}
	if ( isset( $fields['billing_email'] ) ) {
		$fields['billing_email']['priority'] = 35;
		$fields['billing_email']['class']    = array( 'form-row-last' );
	}
	if ( isset( $fields['billing_address_1'] ) ) {
		$fields['billing_address_1']['label'] = __( 'Address', 'kalapu' );
	}
	if ( isset( $fields['billing_country'] ) && 1 === count( WC()->countries->get_allowed_countries() ) ) {
		$fields['billing_country']['class'][] = 'only-country';
	}
	$cities = kalapu_cities();
	if ( $cities && isset( $fields['billing_city'] ) ) {
		$fields['billing_city'] = array(
			'type'    => 'select',
			'label'   => __( 'City', 'kalapu' ),
			'options' => array( '' => __( 'Choose your city', 'kalapu' ) ) + array_combine( $cities, $cities ),
		) + $fields['billing_city'];
	}
	if ( is_checkout() || doing_action( 'wc_ajax_checkout' ) ) {
		foreach ( array( 'billing_address_1', 'billing_city', 'billing_state', 'billing_postcode' ) as $key ) {
			if ( isset( $fields[ $key ] ) ) {
				$fields[ $key ]['class'][] = 'only-delivery';
			}
		}
	}
	return $fields;
}

add_filter( 'woocommerce_checkout_fields', 'kalapu_checkout_fields', 20 );
/**
 * Pickup needs no address.
 *
 * @param array $fields Fields.
 * @return array
 */
function kalapu_checkout_fields( $fields ) {
	if ( kalapu_needs_slot() && 'pickup' === kalapu_mode() ) {
		foreach ( array( 'billing_address_1', 'billing_city', 'billing_state', 'billing_postcode' ) as $key ) {
			if ( isset( $fields['billing'][ $key ] ) ) {
				$fields['billing'][ $key ]['required'] = false;
			}
		}
	}
	if ( isset( $fields['order']['order_comments'] ) ) {
		$fields['order']['order_comments']['label']       = __( 'Notes for the kitchen or driver', 'kalapu' );
		$fields['order']['order_comments']['placeholder'] = __( 'Allergies, spice level, landmarks near you', 'kalapu' );
	}
	return $fields;
}

add_filter( 'woocommerce_checkout_posted_data', 'kalapu_posted_phone' );
/**
 * Store numbers as +94XXXXXXXXX.
 *
 * @param array $data Data.
 * @return array
 */
function kalapu_posted_phone( $data ) {
	foreach ( array( 'billing_phone', 'shipping_phone' ) as $key ) {
		if ( ! empty( $data[ $key ] ) ) {
			$data[ $key ] = kalapu_phone( $data[ $key ] ) ? kalapu_phone( $data[ $key ] ) : $data[ $key ];
		}
	}
	return $data;
}

add_action( 'woocommerce_after_checkout_validation', 'kalapu_check_phone_city', 10, 2 );
/**
 * Check the number, and that we deliver to the city.
 *
 * @param array    $data   Data.
 * @param WP_Error $errors Errors.
 */
function kalapu_check_phone_city( $data, $errors ) {
	if ( ! empty( $data['billing_phone'] ) && ! kalapu_phone( $data['billing_phone'] ) ) {
		foreach ( array( 'billing_phone_validation', 'billing_phone_required' ) as $code ) {
			$errors->remove( $code );
		}
		$errors->add( 'billing_phone_validation', __( 'Please enter a valid mobile number, for example 077 123 4567.', 'kalapu' ), array( 'id' => 'billing_phone' ) );
	}
	$cities = kalapu_cities();
	if ( $cities && kalapu_needs_slot() && 'delivery' === kalapu_mode() && ! empty( $data['billing_city'] )
		&& ! in_array( kalapu_city_key( $data['billing_city'] ), array_map( 'kalapu_city_key', $cities ), true ) ) {
		$errors->add( 'billing_city_validation', __( 'We do not deliver to that city yet. Please choose a city from the list, or choose pickup.', 'kalapu' ), array( 'id' => 'billing_city' ) );
	}
}

add_filter( 'woocommerce_process_myaccount_field_billing_phone', 'kalapu_account_phone' );
/**
 * Same rule when saving an address in the account.
 *
 * @param string $value Number.
 * @return string
 */
function kalapu_account_phone( $value ) {
	$phone = kalapu_phone( $value );
	if ( $value && ! $phone ) {
		wc_add_notice( __( 'Please enter a valid mobile number, for example 077 123 4567.', 'kalapu' ), 'error' );
	}
	return $phone ? $phone : $value;
}

add_filter( 'woocommerce_no_shipping_available_html', 'kalapu_no_rate_text' );
add_filter( 'woocommerce_shipping_may_be_available_html', 'kalapu_no_rate_text' );
/**
 * Say what to do when there is no delivery rate.
 *
 * @return string
 */
function kalapu_no_rate_text() {
	$city = WC()->customer ? WC()->customer->get_shipping_city() : '';
	return esc_html( $city && ! in_array( kalapu_city_key( $city ), array_map( 'kalapu_city_key', kalapu_cities() ), true ) ? __( 'We do not deliver to that city yet.', 'kalapu' ) : __( 'Choose your city to see the fee.', 'kalapu' ) );
}

// The cart page has no city or mode yet, so the fee is worked out at checkout.
add_filter( 'pre_option_woocommerce_enable_shipping_calc', fn() => 'no' );
add_filter( 'woocommerce_cart_ready_to_calc_shipping', fn( $ready ) => is_cart() ? false : $ready );

add_action( 'woocommerce_cart_totals_before_order_total', 'kalapu_cart_delivery_note' );
/**
 * Tell people a delivery fee may follow.
 */
function kalapu_cart_delivery_note() {
	if ( WC()->cart->needs_shipping() ) {
		echo '<tr class="cart-delivery"><th>' . esc_html__( 'Delivery', 'kalapu' ) . '</th><td>' . esc_html__( 'Worked out at checkout from your city', 'kalapu' ) . '</td></tr>';
	}
}

add_action( 'wp_enqueue_scripts', 'kalapu_native_selects', 100 );
/**
 * Use the phone's own pickers for district and country instead of a scripted dropdown.
 */
function kalapu_native_selects() {
	if ( is_checkout() || is_account_page() ) {
		wp_dequeue_script( 'selectWoo' );
		wp_dequeue_style( 'select2' );
	}
}

// Two columns on wide screens: form on the left, order on the right.
add_action( 'woocommerce_checkout_before_customer_details', fn() => print '<div class="checkout-main">', 1 );
add_action( 'woocommerce_checkout_after_customer_details', fn() => print '</div>', 99 );
add_action( 'woocommerce_checkout_before_order_review_heading', fn() => print '<div class="checkout-aside">', 1 );
add_action( 'woocommerce_checkout_after_order_review', fn() => print '</div>', 99 );

add_filter( 'woocommerce_shipping_package_name', fn() => 'pickup' === kalapu_mode() ? __( 'Pickup', 'kalapu' ) : __( 'Delivery', 'kalapu' ) );
add_filter(
	'woocommerce_get_order_item_totals',
	function ( $rows ) {
		if ( isset( $rows['shipping'] ) ) {
			$rows['shipping']['label'] = __( 'Delivery method:', 'kalapu' );
		}
		return $rows;
	}
);

add_filter( 'gettext_woocommerce', 'kalapu_wording', 10, 2 );
/**
 * Plainer headings for a food order.
 *
 * @param string $text   Translation.
 * @param string $source English text.
 * @return string
 */
function kalapu_wording( $text, $source ) {
	switch ( $source ) {
		case 'Billing &amp; Shipping':
		case 'Billing details':
			return __( 'Your details', 'kalapu' );
		case 'Additional information':
			return __( 'Anything else?', 'kalapu' );
		case 'Cart totals':
			return __( 'Your order', 'kalapu' );
	}
	return $text;
}
