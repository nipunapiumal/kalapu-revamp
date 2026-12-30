<?php
/**
 * Delivery or pickup, with a date and time.
 *
 * Settings: WooCommerce > Settings > Shipping > Delivery times.
 * Order meta: _kalapu_mode, _kalapu_date (Y-m-d), _kalapu_time (H:i), _kalapu_until (H:i).
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Settings ---------- */

/**
 * Default rules.
 *
 * @return array
 */
function kalapu_slot_defaults() {
	return array(
		'days_ahead'        => 20,
		'closed_days'       => array(),
		'closed_dates'      => '',
		'delivery_enabled'  => 'yes',
		'delivery_start'    => '11:00',
		'delivery_end'      => '22:45',
		'delivery_interval' => 60,
		'delivery_notice'   => 95,
		'delivery_limit'    => 5,
		'pickup_enabled'    => 'yes',
		'pickup_start'      => '11:00',
		'pickup_end'        => '23:00',
		'pickup_interval'   => 30,
		'pickup_notice'     => 55,
		'pickup_limit'      => 5,
	);
}

/**
 * Read a rule.
 *
 * @param string $key Key.
 * @return mixed
 */
function kalapu_slot_opt( $key ) {
	$defaults = kalapu_slot_defaults();
	$saved    = get_option( 'kalapu_slots', array() );
	return is_array( $saved ) && isset( $saved[ $key ] ) && '' !== $saved[ $key ] ? $saved[ $key ] : $defaults[ $key ];
}

add_filter( 'woocommerce_get_sections_shipping', fn( $sections ) => $sections + array( 'kalapu_slots' => __( 'Delivery times', 'kalapu' ) ) );

add_filter( 'woocommerce_get_settings_shipping', 'kalapu_slot_settings', 10, 2 );
/**
 * Settings fields.
 *
 * @param array  $settings Settings.
 * @param string $section  Section.
 * @return array
 */
function kalapu_slot_settings( $settings, $section ) {
	global $wp_locale;
	if ( 'kalapu_slots' !== $section ) {
		return $settings;
	}
	$defaults = kalapu_slot_defaults();
	$field    = function ( $key, $title, $type, $desc = '', $extra = array() ) use ( $defaults ) {
		return $extra + array(
			'id'       => "kalapu_slots[$key]",
			'title'    => $title,
			'type'     => $type,
			'desc'     => $desc,
			'desc_tip' => 'checkbox' !== $type && '' !== $desc,
			'default'  => $defaults[ $key ],
		);
	};
	$number   = fn( $min, $max ) => array(
		'css'               => 'width:90px',
		'custom_attributes' => array(
			'min'  => $min,
			'max'  => $max,
			'step' => 1,
		),
	);
	$out      = array(
		array(
			'type'  => 'title',
			'id'    => 'kalapu_slots_general',
			'title' => __( 'Delivery times', 'kalapu' ),
			/* translators: %s: time zone. */
			'desc'  => sprintf( __( 'Times use the site time zone, now %s. A mode is offered only while a matching shipping method is switched on.', 'kalapu' ), wp_timezone_string() ),
		),
		$field( 'days_ahead', __( 'Days ahead', 'kalapu' ), 'number', __( 'How many days ahead customers can order.', 'kalapu' ), $number( 0, 90 ) ),
		$field(
			'closed_days',
			__( 'Closed every', 'kalapu' ),
			'multiselect',
			'',
			array(
				'options' => $wp_locale->weekday,
				'class'   => 'wc-enhanced-select',
			)
		),
		$field( 'closed_dates', __( 'Closed dates', 'kalapu' ), 'textarea', __( 'One date per line, as 2027-04-14.', 'kalapu' ), array( 'css' => 'width:200px;height:90px' ) ),
		array(
			'type' => 'sectionend',
			'id'   => 'kalapu_slots_general',
		),
	);
	$modes    = array(
		'delivery' => __( 'Delivery', 'kalapu' ),
		'pickup'   => __( 'Pickup', 'kalapu' ),
	);
	foreach ( $modes as $mode => $label ) {
		$out[] = array(
			'type'  => 'title',
			'id'    => "kalapu_slots_$mode",
			'title' => $label,
		);
		$out[] = $field( "{$mode}_enabled", __( 'Offer', 'kalapu' ), 'checkbox', $label );
		$out[] = $field( "{$mode}_start", __( 'First time', 'kalapu' ), 'time' );
		$out[] = $field( "{$mode}_end", __( 'Last time ends', 'kalapu' ), 'time' );
		$out[] = $field( "{$mode}_interval", __( 'Length of each time (minutes)', 'kalapu' ), 'number', '', $number( 5, 720 ) );
		$out[] = $field( "{$mode}_notice", __( 'Notice needed (minutes)', 'kalapu' ), 'number', __( 'The shortest gap between ordering and the start of a time.', 'kalapu' ), $number( 0, 10080 ) );
		$out[] = $field( "{$mode}_limit", __( 'Orders per time', 'kalapu' ), 'number', __( '0 means no limit.', 'kalapu' ), $number( 0, 1000 ) );
		$out[] = array(
			'type' => 'sectionend',
			'id'   => "kalapu_slots_$mode",
		);
	}
	return $out;
}

/* ---------- Rules ---------- */

/**
 * Modes on offer: switched on, and with a shipping method that can serve them.
 *
 * @return array mode => label
 */
function kalapu_modes() {
	$pickup   = false;
	$delivery = false;
	foreach ( kalapu_shipping_methods() as $method ) {
		if ( in_array( $method->id, array( 'local_pickup', 'pickup_location' ), true ) ) {
			$pickup = true;
		} else {
			$delivery = true;
		}
	}
	$modes = array();
	if ( $delivery && 'yes' === kalapu_slot_opt( 'delivery_enabled' ) ) {
		$modes['delivery'] = __( 'Delivery', 'kalapu' );
	}
	if ( $pickup && 'yes' === kalapu_slot_opt( 'pickup_enabled' ) ) {
		$modes['pickup'] = __( 'Pickup', 'kalapu' );
	}
	return $modes;
}

/**
 * Whether this cart needs a time.
 *
 * @return bool
 */
function kalapu_needs_slot() {
	return WC()->cart && WC()->cart->needs_shipping() && kalapu_modes();
}

/**
 * Minutes after midnight for a H:i time.
 *
 * @param string $time Time.
 * @return int
 */
function kalapu_minutes( $time ) {
	return preg_match( '/^(\d{1,2}):(\d{2})$/', (string) $time, $m ) ? min( 1440, (int) $m[1] * 60 + (int) $m[2] ) : 0;
}

/**
 * A valid date we are open on and that is within the ordering window.
 *
 * @param string $date Y-m-d.
 * @return bool
 */
function kalapu_date_open( $date ) {
	$day = DateTimeImmutable::createFromFormat( '!Y-m-d', (string) $date, wp_timezone() );
	if ( ! $day || $day->format( 'Y-m-d' ) !== $date ) {
		return false;
	}
	$today = new DateTimeImmutable( 'today', wp_timezone() );
	return $day >= $today
		&& $day <= $today->modify( '+' . (int) kalapu_slot_opt( 'days_ahead' ) . ' days' )
		&& ! in_array( $day->format( 'w' ), array_map( 'strval', (array) kalapu_slot_opt( 'closed_days' ) ), true )
		&& ! in_array( $date, preg_split( '/[\s,]+/', (string) kalapu_slot_opt( 'closed_dates' ) ), true );
}

/**
 * Notice needed, which is longer when a dish in the cart takes longer to prepare.
 *
 * @param string $mode Mode.
 * @return int Minutes.
 */
function kalapu_notice( $mode ) {
	$notice = (int) kalapu_slot_opt( "{$mode}_notice" );
	foreach ( WC()->cart ? WC()->cart->get_cart() : array() as $item ) {
		$notice = max( $notice, (int) get_post_meta( $item['product_id'], '_kalapu_notice', true ) );
	}
	return $notice;
}

/**
 * Times still open on a date, before counting orders.
 *
 * @param string $mode Mode.
 * @param string $date Y-m-d.
 * @return array start (H:i) => end (H:i)
 */
function kalapu_times( $mode, $date ) {
	if ( ! isset( kalapu_modes()[ $mode ] ) || ! kalapu_date_open( $date ) ) {
		return array();
	}
	$start    = kalapu_minutes( kalapu_slot_opt( "{$mode}_start" ) );
	$end      = kalapu_minutes( kalapu_slot_opt( "{$mode}_end" ) );
	$step     = max( 5, (int) kalapu_slot_opt( "{$mode}_interval" ) );
	$earliest = time() + 60 * kalapu_notice( $mode );
	$clock    = fn( $m ) => sprintf( '%02d:%02d', intdiv( $m, 60 ), $m % 60 );
	$times    = array();
	for ( $m = $start; $m < $end && $m < 1440; $m += $step ) {
		$from = $clock( $m );
		$at   = new DateTimeImmutable( "$date $from", wp_timezone() );
		if ( $at->getTimestamp() >= $earliest ) {
			$times[ $from ] = $clock( min( $m + $step, $end, 1439 ) );
		}
	}
	return $times;
}

/**
 * Orders already booked for each time of a date.
 *
 * @param string $mode Mode.
 * @param string $date Y-m-d.
 * @return array H:i => count
 */
function kalapu_booked( $mode, $date ) {
	$orders = wc_get_orders(
		array(
			'limit'      => -1,
			'type'       => 'shop_order',
			'status'     => array_diff( array_keys( wc_get_order_statuses() ), array( 'wc-cancelled', 'wc-failed', 'wc-refunded', 'wc-checkout-draft' ) ),
			'meta_key'   => '_kalapu_date', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => $date, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	$own    = WC()->session ? (int) WC()->session->get( 'order_awaiting_payment' ) : 0;
	$count  = array();
	foreach ( $orders as $order ) {
		$made = $order->get_date_created();
		// An unpaid order the customer walked away from stops holding its time after an hour.
		$stale = $order->has_status( 'pending' ) && $made && $made->getTimestamp() < time() - HOUR_IN_SECONDS;
		if ( $order->get_id() === $own || $stale || $order->get_meta( '_kalapu_date' ) !== $date || $order->get_meta( '_kalapu_mode' ) !== $mode ) {
			continue;
		}
		$time           = $order->get_meta( '_kalapu_time' );
		$count[ $time ] = ( $count[ $time ] ?? 0 ) + 1;
	}
	return $count;
}

/**
 * Times a customer can choose now.
 *
 * @param string $mode Mode.
 * @param string $date Y-m-d.
 * @return array start => end
 */
function kalapu_open_times( $mode, $date ) {
	$times = kalapu_times( $mode, $date );
	$limit = (int) kalapu_slot_opt( "{$mode}_limit" );
	if ( $times && $limit > 0 ) {
		$booked = kalapu_booked( $mode, $date );
		$times  = array_filter( $times, fn( $from ) => ( $booked[ $from ] ?? 0 ) < $limit, ARRAY_FILTER_USE_KEY );
	}
	return $times;
}

/**
 * Dates with at least one time left by the clock.
 *
 * @param string $mode Mode.
 * @return array Y-m-d => label
 */
function kalapu_dates( $mode ) {
	$dates = array();
	$today = new DateTimeImmutable( 'today', wp_timezone() );
	$ahead = (int) kalapu_slot_opt( 'days_ahead' );
	for ( $i = 0; $i <= $ahead; $i++ ) {
		$day  = $today->modify( "+$i days" );
		$date = $day->format( 'Y-m-d' );
		if ( kalapu_times( $mode, $date ) ) {
			$label = wp_date( 'D j M', $day->getTimestamp() );
			if ( 0 === $i ) {
				/* translators: %s: date. */
				$label = sprintf( __( 'Today, %s', 'kalapu' ), $label );
			} elseif ( 1 === $i ) {
				/* translators: %s: date. */
				$label = sprintf( __( 'Tomorrow, %s', 'kalapu' ), $label );
			}
			$dates[ $date ] = $label;
		}
	}
	return $dates;
}

/**
 * Time range for people.
 *
 * @param string $from H:i.
 * @param string $to   H:i.
 * @return string
 */
function kalapu_time_label( $from, $to ) {
	$show = fn( $t ) => wp_date( get_option( 'time_format', 'g:i a' ), strtotime( "2000-01-01 $t UTC" ), new DateTimeZone( 'UTC' ) );
	return $to ? $show( $from ) . ' – ' . $show( $to ) : $show( $from );
}

/* ---------- Mode in the session, and the rates it allows ---------- */

/**
 * The mode the customer picked.
 *
 * @return string
 */
function kalapu_mode() {
	$modes = kalapu_modes();
	$mode  = WC()->session ? (string) WC()->session->get( 'kalapu_mode' ) : '';
	return isset( $modes[ $mode ] ) ? $mode : (string) array_key_first( $modes );
}

/**
 * Remember a mode.
 *
 * @param mixed $mode Mode.
 */
function kalapu_set_mode( $mode ) {
	if ( is_string( $mode ) && isset( kalapu_modes()[ $mode ] ) && WC()->session ) {
		WC()->session->set( 'kalapu_mode', $mode );
	}
}

add_action( 'woocommerce_checkout_update_order_review', 'kalapu_mode_from_form' );
/**
 * Follow the form while totals update.
 *
 * @param string $data Serialized form.
 */
function kalapu_mode_from_form( $data ) {
	parse_str( (string) $data, $form );
	kalapu_set_mode( $form['kalapu_mode'] ?? '' );
}

add_action( 'woocommerce_before_checkout_process', 'kalapu_mode_from_post' );
/**
 * Use the submitted mode. WooCommerce checks the nonce right after this.
 */
function kalapu_mode_from_post() {
	kalapu_set_mode( isset( $_POST['kalapu_mode'] ) ? sanitize_key( wp_unslash( $_POST['kalapu_mode'] ) ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
}

add_filter( 'woocommerce_cart_shipping_packages', 'kalapu_package_mode' );
/**
 * Put the mode in the package so that cached rates are per mode.
 *
 * @param array $packages Packages.
 * @return array
 */
function kalapu_package_mode( $packages ) {
	foreach ( $packages as &$package ) {
		$package['kalapu_mode'] = kalapu_mode();
	}
	return $packages;
}

add_filter( 'woocommerce_package_rates', 'kalapu_rates_for_mode', 100 );
/**
 * Pickup shows pickup rates only, delivery shows the others.
 *
 * @param array $rates Rates.
 * @return array
 */
function kalapu_rates_for_mode( $rates ) {
	$mode = kalapu_mode();
	if ( ! $mode ) {
		return $rates;
	}
	return array_filter( $rates, fn( $rate ) => in_array( $rate->get_method_id(), array( 'local_pickup', 'pickup_location' ), true ) === ( 'pickup' === $mode ) );
}

/* ---------- Checkout ---------- */

add_action( 'woocommerce_checkout_before_customer_details', 'kalapu_slot_fields' );
/**
 * Print mode, date and time.
 */
function kalapu_slot_fields() {
	if ( ! kalapu_needs_slot() ) {
		return;
	}
	$modes = kalapu_modes();
	$mode  = kalapu_mode();
	$dates = kalapu_dates( $mode );
	?>
	<section class="slot" id="kalapu-slot" aria-labelledby="slot-title">
		<h3 id="slot-title"><?php esc_html_e( 'When would you like it?', 'kalapu' ); ?></h3>
		<div class="slot__modes" role="radiogroup" aria-label="<?php esc_attr_e( 'Delivery or pickup', 'kalapu' ); ?>">
			<?php foreach ( $modes as $key => $label ) : ?>
				<label class="choice"><input type="radio" name="kalapu_mode" value="<?php echo esc_attr( $key ); ?>" <?php checked( $key, $mode ); ?>><span><?php echo esc_html( $label ); ?></span></label>
			<?php endforeach; ?>
		</div>
		<?php if ( isset( $modes['pickup'] ) && kalapu_opt( 'address' ) ) : ?>
			<p class="slot__address" data-pickup-note<?php echo 'pickup' === $mode ? '' : ' hidden'; ?>><?php echo esc_html( __( 'Collect from', 'kalapu' ) . ' ' . preg_replace( '/\s*\R\s*/', ' ', kalapu_opt( 'address' ) ) ); ?></p>
		<?php endif; ?>
		<div class="slot__when">
			<p class="form-row validate-required" id="kalapu_date_field">
				<label for="kalapu_date"><?php esc_html_e( 'Date', 'kalapu' ); ?> <span class="required" aria-hidden="true">*</span></label>
				<select name="kalapu_date" id="kalapu_date" required>
					<?php foreach ( $dates as $date => $label ) : ?>
						<option value="<?php echo esc_attr( $date ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="form-row validate-required" id="kalapu_time_field">
				<label for="kalapu_time"><?php esc_html_e( 'Time', 'kalapu' ); ?> <span class="required" aria-hidden="true">*</span></label>
				<select name="kalapu_time" id="kalapu_time" required>
					<option value=""><?php esc_html_e( 'Choose a time', 'kalapu' ); ?></option>
					<?php foreach ( $dates ? kalapu_open_times( $mode, (string) array_key_first( $dates ) ) : array() as $from => $to ) : ?>
						<option value="<?php echo esc_attr( $from ); ?>"><?php echo esc_html( kalapu_time_label( $from, $to ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
		</div>
		<p class="slot__status" role="status"><?php echo $dates ? '' : esc_html__( 'There are no times open for online orders at the moment.', 'kalapu' ); ?></p>
	</section>
	<?php
}

add_action( 'wc_ajax_kalapu_slots', 'kalapu_slots_ajax' );
/**
 * Dates and times for a mode. Reads only, so no nonce is needed.
 */
function kalapu_slots_ajax() {
	nocache_headers();
	$mode  = isset( $_GET['mode'] ) ? sanitize_key( wp_unslash( $_GET['mode'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$date  = isset( $_GET['date'] ) ? sanitize_text_field( wp_unslash( $_GET['date'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$dates = kalapu_dates( $mode );
	if ( ! isset( $dates[ $date ] ) ) {
		$date = (string) array_key_first( $dates );
	}
	$times = array();
	foreach ( $date ? kalapu_open_times( $mode, $date ) : array() as $from => $to ) {
		$times[] = array( $from, kalapu_time_label( $from, $to ) );
	}
	if ( ! $dates ) {
		$message = __( 'There are no times open for online orders at the moment.', 'kalapu' );
	} else {
		$message = $times ? '' : __( 'Every time on this day is taken. Please choose another date.', 'kalapu' );
	}
	wp_send_json(
		array(
			'dates'   => array_map( null, array_keys( $dates ), array_values( $dates ) ),
			'date'    => $date,
			'times'   => $times,
			'message' => $message,
		)
	);
}

add_action( 'woocommerce_after_checkout_validation', 'kalapu_check_slot', 50, 2 );
/**
 * Check the time when the order is placed.
 *
 * A database lock covers the gap between this check and saving the order, so two customers
 * cannot both take the last place.
 *
 * @param array    $data   Posted data.
 * @param WP_Error $errors Errors.
 */
function kalapu_check_slot( $data, $errors ) {
	if ( ! kalapu_needs_slot() ) {
		return;
	}
	list( $mode, $date, $time ) = kalapu_posted_slot();
	if ( ! isset( kalapu_modes()[ $mode ] ) ) {
		$errors->add( 'kalapu_mode', __( 'Please choose delivery or pickup.', 'kalapu' ), array( 'id' => 'kalapu_mode' ) );
		return;
	}
	if ( ! isset( kalapu_dates( $mode )[ $date ] ) ) {
		$errors->add( 'kalapu_date', __( 'Please choose a date we are open.', 'kalapu' ), array( 'id' => 'kalapu_date' ) );
		return;
	}
	if ( '' === $time ) {
		$errors->add( 'kalapu_time', __( 'Please choose a time.', 'kalapu' ), array( 'id' => 'kalapu_time' ) );
		return;
	}
	if ( ! $errors->has_errors() && ! wc_notice_count( 'error' ) ) {
		kalapu_slot_lock( $date );
	}
	if ( ! isset( kalapu_open_times( $mode, $date )[ $time ] ) ) {
		kalapu_slot_lock( null );
		$errors->add( 'kalapu_time', __( 'That time is no longer available. Please choose another one.', 'kalapu' ), array( 'id' => 'kalapu_time' ) );
	}
}

/**
 * Mode, date and time from the checkout form, whose nonce WooCommerce has checked.
 *
 * @return string[]
 */
function kalapu_posted_slot() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	return array(
		isset( $_POST['kalapu_mode'] ) ? sanitize_key( wp_unslash( $_POST['kalapu_mode'] ) ) : '',
		isset( $_POST['kalapu_date'] ) ? sanitize_text_field( wp_unslash( $_POST['kalapu_date'] ) ) : '',
		isset( $_POST['kalapu_time'] ) ? sanitize_text_field( wp_unslash( $_POST['kalapu_time'] ) ) : '',
	);
	// phpcs:enable
}

/**
 * Take or release the lock for a date.
 *
 * @param string|null $date Date, or null to release.
 */
function kalapu_slot_lock( $date ) {
	global $wpdb;
	static $held = '';
	if ( $held ) {
		$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $held ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$held = '';
	}
	if ( $date ) {
		$held = substr( 'kalapu_' . md5( DB_NAME . $wpdb->prefix ) . $date, 0, 64 );
		$wpdb->query( $wpdb->prepare( 'SELECT GET_LOCK(%s, 10)', $held ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}
}

add_action( 'woocommerce_checkout_create_order', 'kalapu_save_slot' );
/**
 * Save the time on the order.
 *
 * @param WC_Order $order Order.
 */
function kalapu_save_slot( $order ) {
	if ( ! kalapu_needs_slot() ) {
		return;
	}
	list( $mode, $date, $time ) = kalapu_posted_slot();
	$order->update_meta_data( '_kalapu_mode', $mode );
	$order->update_meta_data( '_kalapu_date', $date );
	$order->update_meta_data( '_kalapu_time', $time );
	$order->update_meta_data( '_kalapu_until', kalapu_times( $mode, $date )[ $time ] ?? '' );
}

add_action( 'woocommerce_checkout_order_created', fn() => kalapu_slot_lock( null ) );

add_action( 'woocommerce_store_api_checkout_update_order_from_request', 'kalapu_block_checkout_guard' );
/**
 * The block checkout has no time field, so refuse orders that would arrive without one.
 *
 * @param WC_Order $order Order.
 * @throws \Automattic\WooCommerce\StoreApi\Exceptions\RouteException When no time is set.
 */
function kalapu_block_checkout_guard( $order ) {
	if ( kalapu_needs_slot() && ! $order->get_meta( '_kalapu_time' ) ) {
		throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException( 'kalapu_slot', esc_html__( 'Please use the checkout page to choose a delivery or pickup time.', 'kalapu' ), 400 );
	}
}

/* ---------- Showing the time ---------- */

/**
 * "Delivery: Friday 1 January 2027, 6:00 pm – 7:00 pm" in two parts.
 *
 * @param WC_Order $order Order.
 * @param string   $format Date format.
 * @return string[] Label and time, or empty.
 */
function kalapu_order_slot( $order, $format = 'l j F Y' ) {
	$date = $order->get_meta( '_kalapu_date' );
	$day  = $date ? DateTimeImmutable::createFromFormat( '!Y-m-d', $date, wp_timezone() ) : false;
	if ( ! $day ) {
		return array();
	}
	return array(
		'pickup' === $order->get_meta( '_kalapu_mode' ) ? __( 'Pickup time', 'kalapu' ) : __( 'Delivery time', 'kalapu' ),
		wp_date( $format, $day->getTimestamp() ) . ', ' . kalapu_time_label( $order->get_meta( '_kalapu_time' ), $order->get_meta( '_kalapu_until' ) ),
	);
}

add_filter( 'woocommerce_get_order_item_totals', 'kalapu_slot_in_totals', 10, 2 );
/**
 * Show the time on the confirmation, in emails and in the account.
 *
 * @param array    $rows  Rows.
 * @param WC_Order $order Order.
 * @return array
 */
function kalapu_slot_in_totals( $rows, $order ) {
	$slot = $order instanceof WC_Order ? kalapu_order_slot( $order ) : array();
	if ( $slot ) {
		$rows = array(
			'kalapu_slot' => array(
				'label' => $slot[0] . ':',
				'value' => esc_html( $slot[1] ),
			),
		) + $rows;
	}
	return $rows;
}

add_action( 'woocommerce_admin_order_data_after_shipping_address', 'kalapu_slot_admin' );
/**
 * Let staff see and change the time on the order screen.
 *
 * @param WC_Order $order Order.
 */
function kalapu_slot_admin( $order ) {
	$slot = kalapu_order_slot( $order );
	?>
	<h3 style="clear:both"><?php esc_html_e( 'Delivery or pickup time', 'kalapu' ); ?></h3>
	<p><strong><?php echo $slot ? esc_html( $slot[0] . ': ' . $slot[1] ) : esc_html__( 'Not set', 'kalapu' ); ?></strong></p>
	<p class="form-field form-field-wide">
		<select name="kalapu_slot_mode" aria-label="<?php esc_attr_e( 'Delivery or pickup', 'kalapu' ); ?>" style="width:auto">
			<option value="delivery" <?php selected( $order->get_meta( '_kalapu_mode' ), 'delivery' ); ?>><?php esc_html_e( 'Delivery', 'kalapu' ); ?></option>
			<option value="pickup" <?php selected( $order->get_meta( '_kalapu_mode' ), 'pickup' ); ?>><?php esc_html_e( 'Pickup', 'kalapu' ); ?></option>
		</select>
		<input type="date" name="kalapu_slot_date" aria-label="<?php esc_attr_e( 'Date', 'kalapu' ); ?>" value="<?php echo esc_attr( $order->get_meta( '_kalapu_date' ) ); ?>" style="width:auto">
		<input type="time" name="kalapu_slot_time" aria-label="<?php esc_attr_e( 'From', 'kalapu' ); ?>" value="<?php echo esc_attr( $order->get_meta( '_kalapu_time' ) ); ?>" style="width:auto">
		<input type="time" name="kalapu_slot_until" aria-label="<?php esc_attr_e( 'Until', 'kalapu' ); ?>" value="<?php echo esc_attr( $order->get_meta( '_kalapu_until' ) ); ?>" style="width:auto">
	</p>
	<?php
}

add_action( 'woocommerce_process_shop_order_meta', 'kalapu_slot_admin_save', 60 );
/**
 * Save a changed time. WooCommerce has already checked the nonce and permissions.
 *
 * @param int $order_id Order.
 */
function kalapu_slot_admin_save( $order_id ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	$order = wc_get_order( $order_id );
	if ( ! $order || ! isset( $_POST['kalapu_slot_mode'], $_POST['kalapu_slot_date'], $_POST['kalapu_slot_time'], $_POST['kalapu_slot_until'] ) ) {
		return;
	}
	$date  = sanitize_text_field( wp_unslash( $_POST['kalapu_slot_date'] ) );
	$time  = sanitize_text_field( wp_unslash( $_POST['kalapu_slot_time'] ) );
	$until = sanitize_text_field( wp_unslash( $_POST['kalapu_slot_until'] ) );
	$clock = '/^([01]\d|2[0-3]):[0-5]\d$/';
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) || ! preg_match( $clock, $time ) ) {
		return;
	}
	$order->update_meta_data( '_kalapu_mode', 'pickup' === $_POST['kalapu_slot_mode'] ? 'pickup' : 'delivery' );
	$order->update_meta_data( '_kalapu_date', $date );
	$order->update_meta_data( '_kalapu_time', $time );
	$order->update_meta_data( '_kalapu_until', preg_match( $clock, $until ) ? $until : '' );
	$order->save();
	// phpcs:enable
}

// Column in the order list, for both ways WooCommerce can store orders.
foreach ( array( 'manage_edit-shop_order_columns', 'manage_woocommerce_page_wc-orders_columns' ) as $kalapu_hook ) {
	add_filter( $kalapu_hook, 'kalapu_slot_column' );
}
foreach ( array( 'manage_shop_order_posts_custom_column', 'manage_woocommerce_page_wc-orders_custom_column' ) as $kalapu_hook ) {
	add_action( $kalapu_hook, 'kalapu_slot_column_value', 10, 2 );
}

/**
 * Add the column after the status.
 *
 * @param array $columns Columns.
 * @return array
 */
function kalapu_slot_column( $columns ) {
	$out = array();
	foreach ( $columns as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'order_status' === $key ) {
			$out['kalapu_slot'] = __( 'Wanted for', 'kalapu' );
		}
	}
	return $out;
}

/**
 * Print the column.
 *
 * @param string       $column Column.
 * @param int|WC_Order $order  Order or ID.
 */
function kalapu_slot_column_value( $column, $order ) {
	if ( 'kalapu_slot' !== $column ) {
		return;
	}
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order );
	$slot  = $order ? kalapu_order_slot( $order, 'D j M' ) : array();
	echo $slot ? esc_html( ( 'pickup' === $order->get_meta( '_kalapu_mode' ) ? __( 'Pickup', 'kalapu' ) : __( 'Delivery', 'kalapu' ) ) . ': ' . $slot[1] ) : '—';
}
