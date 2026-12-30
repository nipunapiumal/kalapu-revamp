<?php
/**
 * Dish options: choices such as sides and sauces, with optional extra prices.
 *
 * Stored on the product as JSON in `_kalapu_options`:
 * [ { id, name, type: radio|select|checkbox, required, choices: [ { id, label, price, per: line|item } ] } ]
 *
 * The cart keeps only the IDs that were chosen. Prices are always read from the product.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Clean a list of option groups. Used when saving and when reading.
 *
 * @param mixed $groups Raw groups.
 * @return array
 */
function kalapu_clean_options( $groups ) {
	$clean = array();
	$used  = array();
	foreach ( is_array( $groups ) ? $groups : array() as $group ) {
		$name    = sanitize_text_field( $group['name'] ?? '' );
		$choices = array();
		foreach ( is_array( $group['choices'] ?? null ) ? $group['choices'] : array() as $choice ) {
			$label = sanitize_text_field( $choice['label'] ?? '' );
			if ( '' === $label ) {
				continue;
			}
			$id = kalapu_option_id( $choice['id'] ?? '', $label, $choices );

			$choices[ $id ] = array(
				'id'    => $id,
				'label' => $label,
				'price' => max( 0, (float) wc_format_decimal( $choice['price'] ?? 0 ) ),
				'per'   => 'item' === ( $choice['per'] ?? '' ) ? 'item' : 'line',
			);
		}
		if ( '' === $name || ! $choices ) {
			continue;
		}
		$id      = kalapu_option_id( $group['id'] ?? '', $name, $used );
		$type    = $group['type'] ?? '';
		$clean[] = array(
			'id'       => $id,
			'name'     => $name,
			'type'     => in_array( $type, array( 'radio', 'select', 'checkbox' ), true ) ? $type : 'radio',
			'required' => ! empty( $group['required'] ),
			'choices'  => array_values( $choices ),
		);

		$used[ $id ] = true;
	}
	return $clean;
}

/**
 * A stable ID that is unique in its list.
 *
 * @param string $id    Existing ID.
 * @param string $label Label to build one from.
 * @param array  $used  IDs in use, as keys.
 * @return string
 */
function kalapu_option_id( $id, $label, $used ) {
	$base = substr( sanitize_key( $id ), 0, 40 );
	if ( '' === $base ) {
		$base = trim( substr( sanitize_key( sanitize_title( $label ) ), 0, 40 ), '-' );
	}
	if ( '' === $base ) {
		$base = 'o' . substr( md5( $label ), 0, 8 );
	}
	// A leading letter keeps PHP from turning numeric IDs into integers.
	if ( is_numeric( $base ) ) {
		$base = "o$base";
	}
	$try = $base;
	$n   = 2;
	while ( isset( $used[ $try ] ) ) {
		$try = $base . '-' . $n;
		++$n;
	}
	return $try;
}

/**
 * Option groups of a dish. Variations use the groups of their parent.
 *
 * @param WC_Product|int $product Product or ID.
 * @return array
 */
function kalapu_options( $product ) {
	$product = is_object( $product ) ? $product : wc_get_product( $product );
	if ( $product && $product->is_type( 'variation' ) ) {
		$product = wc_get_product( $product->get_parent_id() );
	}
	$raw = $product ? $product->get_meta( '_kalapu_options' ) : '';
	return $raw ? kalapu_clean_options( is_array( $raw ) ? $raw : json_decode( $raw, true ) ) : array();
}

/**
 * Check a selection against a dish.
 *
 * @param array $groups Groups from kalapu_options().
 * @param mixed $input  group ID => choice ID or list of choice IDs.
 * @return array{0: array, 1: string[]} Clean selection and error messages.
 */
function kalapu_check_selection( $groups, $input ) {
	$input     = is_array( $input ) ? $input : array();
	$selection = array();
	$errors    = array();
	foreach ( $groups as $group ) {
		$picked = array_filter( (array) ( $input[ $group['id'] ] ?? array() ), 'is_string' );
		$picked = array_values( array_unique( array_filter( $picked, 'strlen' ) ) );
		$valid  = array_values( array_intersect( wp_list_pluck( $group['choices'], 'id' ), $picked ) );
		if ( count( $valid ) !== count( $picked ) || ( 'checkbox' !== $group['type'] && count( $valid ) > 1 ) ) {
			/* translators: %s: option name. */
			$errors[] = sprintf( __( 'Your choice for "%s" is not available. Please choose again.', 'kalapu' ), $group['name'] );
		} elseif ( ! $valid && $group['required'] ) {
			/* translators: %s: option name. */
			$errors[] = sprintf( __( 'Please choose an option for "%s".', 'kalapu' ), $group['name'] );
		} elseif ( $valid ) {
			$selection[ $group['id'] ] = $valid;
		}
	}
	return array( $selection, $errors );
}

/**
 * Names and extra prices of a selection.
 *
 * @param array $groups    Groups.
 * @param array $selection Selection.
 * @return array{line: float, item: float, rows: array}
 */
function kalapu_selection_details( $groups, $selection ) {
	$out = array(
		'line' => 0.0,
		'item' => 0.0,
		'rows' => array(),
	);
	foreach ( $groups as $group ) {
		foreach ( $group['choices'] as $choice ) {
			if ( in_array( $choice['id'], (array) ( $selection[ $group['id'] ] ?? array() ), true ) ) {
				$out[ $choice['per'] ]          += $choice['price'];
				$out['rows'][ $group['name'] ][] = $choice;
			}
		}
	}
	return $out;
}

/**
 * Label of a choice with its extra price, as plain text.
 *
 * @param array      $choice  Choice.
 * @param WC_Product $product Product, for tax display.
 * @return string
 */
function kalapu_choice_label( $choice, $product ) {
	if ( ! $choice['price'] ) {
		return $choice['label'];
	}
	$price = wc_get_price_to_display( $product, array( 'price' => $choice['price'] ) );
	$price = html_entity_decode( wp_strip_all_tags( wc_price( $price ) ), ENT_QUOTES, 'UTF-8' );
	return 'item' === $choice['per']
		/* translators: 1: choice, 2: price. */
		? sprintf( __( '%1$s (+%2$s each)', 'kalapu' ), $choice['label'], $price )
		/* translators: 1: choice, 2: price. */
		: sprintf( __( '%1$s (+%2$s)', 'kalapu' ), $choice['label'], $price );
}

/* ---------- Dish page ---------- */

add_action( 'woocommerce_before_add_to_cart_button', 'kalapu_render_options' );
/**
 * Print the choices in the order form.
 */
function kalapu_render_options() {
	global $product;
	$groups = $product instanceof WC_Product ? kalapu_options( $product ) : array();
	if ( ! $groups ) {
		return;
	}
	echo '<div class="dish-options">';
	foreach ( $groups as $group ) {
		$name = "kalapu_opt[{$group['id']}]";
		$id   = "opt-{$group['id']}";
		$note = $group['required'] ? __( 'Required', 'kalapu' ) : __( 'Optional', 'kalapu' );
		if ( 'select' === $group['type'] ) {
			printf( '<div class="dish-option"><label class="dish-option__name" for="%s">%s <small>%s</small></label>', esc_attr( $id ), esc_html( $group['name'] ), esc_html( $note ) );
			printf( '<select id="%s" name="%s"%s><option value="">%s</option>', esc_attr( $id ), esc_attr( $name ), $group['required'] ? ' required' : '', esc_html__( 'Choose…', 'kalapu' ) );
			foreach ( $group['choices'] as $choice ) {
				printf(
					'<option value="%s" data-price="%s" data-per="%s">%s</option>',
					esc_attr( $choice['id'] ),
					esc_attr( wc_get_price_to_display( $product, array( 'price' => $choice['price'] ) ) ),
					esc_attr( $choice['per'] ),
					esc_html( kalapu_choice_label( $choice, $product ) )
				);
			}
			echo '</select></div>';
			continue;
		}
		$check = 'checkbox' === $group['type'];
		printf( '<fieldset class="dish-option"%s><legend class="dish-option__name">%s <small>%s</small></legend>', $check && $group['required'] ? ' data-need-one' : '', esc_html( $group['name'] ), esc_html( $note ) );
		if ( ! $check && ! $group['required'] ) {
			// Lets people undo an optional choice.
			printf( '<label class="choice"><input type="radio" name="%s" value="" checked><span>%s</span></label>', esc_attr( $name ), esc_html__( 'No thanks', 'kalapu' ) );
		}
		foreach ( $group['choices'] as $choice ) {
			printf(
				'<label class="choice"><input type="%s" name="%s" value="%s" data-price="%s" data-per="%s"%s><span>%s</span></label>',
				esc_attr( $group['type'] ),
				esc_attr( $check ? $name . '[]' : $name ),
				esc_attr( $choice['id'] ),
				esc_attr( wc_get_price_to_display( $product, array( 'price' => $choice['price'] ) ) ),
				esc_attr( $choice['per'] ),
				$group['required'] && ! $check ? ' required' : '',
				esc_html( kalapu_choice_label( $choice, $product ) )
			);
		}
		echo '</fieldset>';
	}
	echo '</div>';
	if ( ! $product->is_type( 'variable' ) ) {
		printf(
			'<p class="dish-total" data-base="%s" hidden>%s <strong></strong></p>',
			esc_attr( wc_get_price_to_display( $product ) ),
			esc_html__( 'Total', 'kalapu' )
		);
	} else {
		printf( '<p class="dish-total" hidden>%s <strong></strong></p>', esc_html__( 'Total', 'kalapu' ) );
	}
}

// Dishes with choices send people to their page from lists.
add_filter( 'woocommerce_product_add_to_cart_url', fn( $url, $product ) => $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() && kalapu_options( $product ) ? $product->get_permalink() : $url, 10, 2 );
add_filter( 'woocommerce_product_add_to_cart_text', fn( $text, $product ) => $product->is_type( array( 'simple', 'variable' ) ) && $product->is_purchasable() && $product->is_in_stock() && ( $product->is_type( 'variable' ) || kalapu_options( $product ) ) ? __( 'Choose options', 'kalapu' ) : $text, 10, 2 );
add_filter( 'woocommerce_product_supports', fn( $supports, $feature, $product ) => 'ajax_add_to_cart' === $feature && $supports && kalapu_options( $product ) ? false : $supports, 10, 3 );

/* ---------- Cart ---------- */

/**
 * Selection sent with the current request.
 *
 * @return array
 */
function kalapu_posted_selection() {
	// WooCommerce's add-to-cart form carries no nonce, and nothing is stored until it is checked against the dish.
	return isset( $_POST['kalapu_opt'] ) && is_array( $_POST['kalapu_opt'] ) ? map_deep( wp_unslash( $_POST['kalapu_opt'] ), 'sanitize_text_field' ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing
}

add_filter( 'woocommerce_add_to_cart_validation', 'kalapu_validate_options', 10, 6 );
/**
 * Refuse a dish whose choices are missing or unknown.
 *
 * @param bool  $passed       Result so far.
 * @param int   $product_id   Product.
 * @param int   $quantity     Quantity.
 * @param int   $variation_id Variation.
 * @param array $variations   Attributes.
 * @param array $item_data    Set when ordering again.
 * @return bool
 */
function kalapu_validate_options( $passed, $product_id, $quantity, $variation_id = 0, $variations = array(), $item_data = array() ) {
	$groups = kalapu_options( $product_id );
	if ( ! $passed || ! $groups ) {
		return $passed;
	}
	list( , $errors ) = kalapu_check_selection( $groups, $item_data['kalapu_options'] ?? kalapu_posted_selection() );
	foreach ( $errors as $error ) {
		wc_add_notice( esc_html( get_the_title( $product_id ) . ': ' . $error ), 'error' );
	}
	return ! $errors;
}

add_filter( 'woocommerce_add_cart_item_data', 'kalapu_add_selection', 10, 2 );
/**
 * Keep the chosen IDs with the cart line.
 *
 * @param array $item_data  Data.
 * @param int   $product_id Product.
 * @return array
 */
function kalapu_add_selection( $item_data, $product_id ) {
	$groups = kalapu_options( $product_id );
	if ( $groups ) {
		list( $selection ) = kalapu_check_selection( $groups, $item_data['kalapu_options'] ?? kalapu_posted_selection() );
		unset( $item_data['kalapu_options'] );
		if ( $selection ) {
			$item_data['kalapu_options'] = $selection;
		}
	}
	return $item_data;
}

add_action( 'woocommerce_check_cart_items', 'kalapu_check_cart_options' );
/**
 * Stop checkout when a dish changed after it was added, or was added without its choices.
 */
function kalapu_check_cart_options() {
	foreach ( WC()->cart->get_cart() as $item ) {
		$groups = kalapu_options( $item['product_id'] );
		if ( $groups && kalapu_check_selection( $groups, $item['kalapu_options'] ?? array() )[1] ) {
			/* translators: %s: dish name. */
			wc_add_notice( esc_html( sprintf( __( 'The choices for %s need to be made again. Please remove it and add it once more.', 'kalapu' ), $item['data']->get_name() ) ), 'error' );
		}
	}
}

/**
 * Price of a cart line's dish before choices, remembered per product object so that
 * repeated total calculations never add the extras twice.
 *
 * @param WC_Product $product Product.
 * @return float
 */
function kalapu_base_price( $product ) {
	static $prices               = null;
	$prices                    ??= new WeakMap();
	return $prices[ $product ] ??= (float) $product->get_price();
}

add_action( 'woocommerce_cart_loaded_from_session', 'kalapu_price_options' );
add_action( 'woocommerce_before_calculate_totals', 'kalapu_price_options' );
/**
 * Add extra prices. A per-line extra is charged once whatever the quantity.
 *
 * @param WC_Cart $cart Cart.
 */
function kalapu_price_options( $cart ) {
	foreach ( $cart->get_cart() as $item ) {
		if ( empty( $item['kalapu_options'] ) || $item['quantity'] <= 0 ) {
			continue;
		}
		$extra = kalapu_selection_details( kalapu_options( $item['product_id'] ), $item['kalapu_options'] );
		$base  = kalapu_base_price( $item['data'] );
		$item['data']->set_price( $base + $extra['item'] + $extra['line'] / $item['quantity'] );
	}
}

add_filter( 'woocommerce_cart_item_price', 'kalapu_cart_unit_price', 10, 2 );
/**
 * Show the unit price without per-line extras, which are listed with the choice.
 *
 * @param string $html Price.
 * @param array  $item Cart item.
 * @return string
 */
function kalapu_cart_unit_price( $html, $item ) {
	if ( empty( $item['kalapu_options'] ) ) {
		return $html;
	}
	$extra   = kalapu_selection_details( kalapu_options( $item['product_id'] ), $item['kalapu_options'] );
	$price   = array( 'price' => kalapu_base_price( $item['data'] ) + $extra['item'] );
	$display = WC()->cart->display_prices_including_tax() ? wc_get_price_including_tax( $item['data'], $price ) : wc_get_price_excluding_tax( $item['data'], $price );
	return wc_price( $display );
}

add_filter( 'woocommerce_get_item_data', 'kalapu_show_selection', 10, 2 );
/**
 * List the choices in the cart and at checkout.
 *
 * @param array $data Rows.
 * @param array $item Cart item.
 * @return array
 */
function kalapu_show_selection( $data, $item ) {
	if ( ! empty( $item['kalapu_options'] ) ) {
		foreach ( kalapu_selection_details( kalapu_options( $item['product_id'] ), $item['kalapu_options'] )['rows'] as $name => $choices ) {
			$data[] = array(
				'key'   => $name,
				'value' => implode( ', ', array_map( fn( $c ) => kalapu_choice_label( $c, $item['data'] ), $choices ) ),
			);
		}
	}
	return $data;
}

/* ---------- Orders ---------- */

add_action( 'woocommerce_checkout_create_order_line_item', 'kalapu_save_selection', 10, 3 );
/**
 * Save the choices with the order.
 *
 * @param WC_Order_Item_Product $item   Line.
 * @param string                $key    Cart key.
 * @param array                 $values Cart item.
 */
function kalapu_save_selection( $item, $key, $values ) {
	if ( empty( $values['kalapu_options'] ) ) {
		return;
	}
	foreach ( kalapu_selection_details( kalapu_options( $values['product_id'] ), $values['kalapu_options'] )['rows'] as $name => $choices ) {
		$item->add_meta_data( $name, implode( ', ', array_map( fn( $c ) => kalapu_choice_label( $c, $values['data'] ), $choices ) ) );
	}
	$item->add_meta_data( '_kalapu_options', $values['kalapu_options'], true );
}

add_filter( 'woocommerce_hidden_order_itemmeta', fn( $keys ) => array_merge( $keys, array( '_kalapu_options' ) ) );

add_filter( 'woocommerce_order_again_cart_item_data', 'kalapu_order_again', 10, 2 );
/**
 * Bring the choices back when a customer orders again.
 *
 * @param array                 $data Cart item data.
 * @param WC_Order_Item_Product $item Order line.
 * @return array
 */
function kalapu_order_again( $data, $item ) {
	$saved = $item->get_meta( '_kalapu_options' );
	if ( is_array( $saved ) ) {
		$data['kalapu_options'] = $saved;
	}
	return $data;
}

/* ---------- Product editor ---------- */

add_filter( 'woocommerce_product_data_tabs', 'kalapu_options_tab' );
/**
 * Add the tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function kalapu_options_tab( $tabs ) {
	$tabs['kalapu_options'] = array(
		'label'    => __( 'Dish options', 'kalapu' ),
		'target'   => 'kalapu_options_panel',
		'class'    => array( 'show_if_simple', 'show_if_variable' ),
		'priority' => 25,
	);
	return $tabs;
}

add_action( 'woocommerce_product_data_panels', 'kalapu_options_panel' );
/**
 * Print the panel. The script turns the JSON field into a form.
 */
function kalapu_options_panel() {
	global $product_object;
	?>
	<div id="kalapu_options_panel" class="panel woocommerce_options_panel hidden">
		<?php
		woocommerce_wp_text_input(
			array(
				'id'                => '_kalapu_notice',
				'label'             => __( 'Notice needed (minutes)', 'kalapu' ),
				'description'       => __( 'For dishes that take longer to prepare. Times that start sooner are not offered when this dish is in the cart. Empty uses the normal notice.', 'kalapu' ),
				'desc_tip'          => true,
				'type'              => 'number',
				'custom_attributes' => array(
					'min'  => 0,
					'step' => 5,
				),
			)
		);
		?>
		<div class="kalapu-options" style="padding:12px">
			<p style="margin:0 0 12px;padding:0"><?php esc_html_e( 'Let customers choose sides, sauces or extras. An extra price can be charged once for the line or for every item ordered.', 'kalapu' ); ?></p>
			<div class="kalapu-options__groups"></div>
			<button type="button" class="button" data-add-group><?php esc_html_e( 'Add a choice group', 'kalapu' ); ?></button>
			<textarea name="kalapu_options_json" hidden><?php echo esc_textarea( wp_json_encode( $product_object ? kalapu_options( $product_object ) : array() ) ); ?></textarea>
		</div>
	</div>
	<?php
}

add_action( 'admin_enqueue_scripts', 'kalapu_options_admin_script' );
/**
 * Load the editor script on product screens.
 */
function kalapu_options_admin_script() {
	$screen = get_current_screen();
	if ( ! $screen || 'product' !== $screen->id ) {
		return;
	}
	wp_enqueue_script( 'kalapu-admin-options', get_theme_file_uri( 'assets/js/admin-options.js' ), array(), kalapu_ver( 'assets/js/admin-options.js' ), true );
	wp_localize_script(
		'kalapu-admin-options',
		'kalapuOptions',
		array(
			'name'      => __( 'Group name, e.g. Choose your side', 'kalapu' ),
			'radio'     => __( 'One choice (buttons)', 'kalapu' ),
			'select'    => __( 'One choice (dropdown)', 'kalapu' ),
			'checkbox'  => __( 'Several choices', 'kalapu' ),
			'required'  => __( 'Required', 'kalapu' ),
			'choice'    => __( 'Choice', 'kalapu' ),
			'price'     => __( 'Extra price', 'kalapu' ),
			'line'      => __( 'once per line', 'kalapu' ),
			'item'      => __( 'for each item', 'kalapu' ),
			'addChoice' => __( 'Add choice', 'kalapu' ),
			'remove'    => __( 'Remove', 'kalapu' ),
			'group'     => __( 'Remove group', 'kalapu' ),
			'up'        => __( 'Move up', 'kalapu' ),
		)
	);
}

add_action( 'woocommerce_admin_process_product_object', 'kalapu_save_options' );
/**
 * Save the panel. WooCommerce has already checked the nonce and permissions.
 *
 * @param WC_Product $product Product.
 */
function kalapu_save_options( $product ) {
	if ( ! isset( $_POST['kalapu_options_json'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return;
	}
	$notice = isset( $_POST['_kalapu_notice'] ) ? absint( $_POST['_kalapu_notice'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( $notice ) {
		$product->update_meta_data( '_kalapu_notice', $notice );
	} else {
		$product->delete_meta_data( '_kalapu_notice' );
	}
	$raw = json_decode( wp_unslash( $_POST['kalapu_options_json'] ), true ); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned below.
	if ( ! is_array( $raw ) ) {
		return;
	}
	$groups = kalapu_clean_options( $raw );
	if ( $groups ) {
		$product->update_meta_data( '_kalapu_options', wp_json_encode( $groups, JSON_UNESCAPED_UNICODE ) );
	} else {
		$product->delete_meta_data( '_kalapu_options' );
	}
}
