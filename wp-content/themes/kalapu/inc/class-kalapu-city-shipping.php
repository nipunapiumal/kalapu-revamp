<?php
/**
 * Shipping method: one fee per city.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Fees are kept in the method's own settings. A city that is not listed gets no rate.
 */
class Kalapu_City_Shipping extends WC_Shipping_Method {

	/**
	 * Set up the method.
	 *
	 * @param int $instance_id Instance.
	 */
	public function __construct( $instance_id = 0 ) {
		$this->id                 = 'kalapu_city';
		$this->instance_id        = absint( $instance_id );
		$this->method_title       = __( 'Delivery by city', 'kalapu' );
		$this->method_description = __( 'Charge a delivery fee for each city. Cities that are not listed cannot choose delivery.', 'kalapu' );
		$this->supports           = array( 'shipping-zones', 'instance-settings' );

		$this->instance_form_fields = array(
			'title'     => array(
				'title'   => __( 'Name at checkout', 'kalapu' ),
				'type'    => 'text',
				'default' => __( 'Delivery', 'kalapu' ),
			),
			'cities'    => array(
				'title'       => __( 'Cities and fees', 'kalapu' ),
				'type'        => 'textarea',
				'description' => __( 'One city per line, then | and the fee. Example: Colombo 03 - Kollupitiya | 300', 'kalapu' ),
				'default'     => '',
				'css'         => 'width:100%;max-width:520px;height:420px;font-family:monospace',
			),
			'free_over' => array(
				'title'       => __( 'Free delivery from', 'kalapu' ),
				'type'        => 'price',
				'description' => __( 'Order value for free delivery. Leave empty to always charge.', 'kalapu' ),
				'default'     => '',
			),
		);

		$this->title      = $this->get_option( 'title' );
		$this->tax_status = 'taxable';
		add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'process_admin_options' ) );
	}

	/**
	 * Check the table when saving. A mistake keeps the old table.
	 *
	 * @param string $key   Field.
	 * @param string $value Text.
	 * @return string
	 * @throws Exception When lines cannot be read.
	 */
	public function validate_cities_field( $key, $value ) {
		list( $cities, $bad ) = kalapu_parse_cities( wp_unslash( $value ) );
		if ( $bad ) {
			/* translators: %s: lines. */
			throw new Exception( esc_html( sprintf( __( 'The city table was not saved. Please correct: %s', 'kalapu' ), implode( '; ', array_slice( $bad, 0, 5 ) ) ) ) );
		}
		return implode( "\n", array_map( fn( $city, $fee ) => "$city | $fee", array_keys( $cities ), $cities ) );
	}

	/**
	 * Fees by city.
	 *
	 * @return array
	 */
	public function get_cities() {
		return kalapu_parse_cities( $this->get_option( 'cities' ) )[0];
	}

	/**
	 * Offer a rate when the city is listed.
	 *
	 * @param array $package Package.
	 */
	public function calculate_shipping( $package = array() ) {
		$city = kalapu_city_key( $package['destination']['city'] ?? '' );
		foreach ( '' === $city ? array() : $this->get_cities() as $name => $fee ) {
			if ( kalapu_city_key( $name ) !== $city ) {
				continue;
			}
			$free = (float) $this->get_option( 'free_over' );
			if ( $free > 0 && (float) ( $package['contents_cost'] ?? 0 ) >= $free ) {
				$fee = 0;
			}
			$this->add_rate(
				array(
					'id'      => $this->get_rate_id(),
					'label'   => $this->title,
					'cost'    => $fee,
					'package' => $package,
				)
			);
			return;
		}
	}
}
