<?php
/**
 * Cart drawer. All cart work is done by WooCommerce's own cart.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_add_to_cart_fragments', 'kalapu_fragments' );
/**
 * Keep the header count and drawer current.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function kalapu_fragments( $fragments ) {
	ob_start();
	kalapu_cart_count();
	$fragments['span.cart-count'] = ob_get_clean();
	return $fragments;
}

/**
 * Number of dishes in the cart.
 */
function kalapu_cart_count() {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	printf(
		'<span class="cart-count"%s><span aria-hidden="true">%d</span><span class="sr-only">%s</span></span>',
		$count ? '' : ' data-empty',
		(int) $count,
		/* translators: %d: number of items. */
		esc_html( sprintf( _n( '%d item in cart', '%d items in cart', $count, 'kalapu' ), $count ) )
	);
}

/**
 * Send the drawer, with messages.
 *
 * @param bool $ok Result.
 */
function kalapu_send_cart( $ok ) {
	$messages = array();
	foreach ( $ok ? array() : wc_get_notices( 'error' ) as $notice ) {
		$messages[] = html_entity_decode( wp_strip_all_tags( $notice['notice'] ), ENT_QUOTES, 'UTF-8' );
	}
	wc_clear_notices();
	ob_start();
	woocommerce_mini_cart();
	$mini = ob_get_clean();
	wp_send_json(
		array(
			'ok'        => $ok,
			'message'   => implode( ' ', array_unique( $messages ) ),
			'fragments' => apply_filters( 'woocommerce_add_to_cart_fragments', array( 'div.widget_shopping_cart_content' => '<div class="widget_shopping_cart_content">' . $mini . '</div>' ) ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- WooCommerce hook.
			'cart_hash' => WC()->cart->get_cart_hash(),
		)
	);
}

add_action( 'wc_ajax_kalapu_add', 'kalapu_ajax_add' );
/**
 * Report on a dish form sent from the page.
 *
 * The request carries WooCommerce's normal add-to-cart fields, so WC_Form_Handler has already
 * validated and added the dish. This only returns the result.
 */
function kalapu_ajax_add() {
	kalapu_send_cart( isset( $_REQUEST['add-to-cart'] ) && 0 === wc_notice_count( 'error' ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}

// With "go to cart after adding" switched on, forms submit normally and never reach the endpoint.
add_filter( 'woocommerce_add_to_cart_redirect', fn( $url ) => doing_action( 'wp_loaded' ) && isset( $_GET['wc-ajax'] ) && 'kalapu_add' === $_GET['wc-ajax'] ? '' : $url ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

add_action( 'wc_ajax_kalapu_update', 'kalapu_ajax_update' );
/**
 * Change a quantity in the drawer.
 */
function kalapu_ajax_update() {
	if ( ! check_ajax_referer( 'woocommerce-kalapu-update', 'nonce', false ) ) {
		wc_add_notice( __( 'This page was open for a long time. Please reload it and try again.', 'kalapu' ), 'error' );
		kalapu_send_cart( false );
	}
	$key  = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
	$qty  = isset( $_POST['qty'] ) ? wc_stock_amount( sanitize_text_field( wp_unslash( $_POST['qty'] ) ) ) : -1;
	$item = WC()->cart->get_cart_item( $key );
	if ( ! $item || $qty < 0 ) {
		wc_add_notice( __( 'That dish is no longer in your cart.', 'kalapu' ), 'error' );
		kalapu_send_cart( false );
	}
	$product = $item['data'];
	$ok      = apply_filters( 'woocommerce_update_cart_validation', true, $key, $item, $qty ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- WooCommerce hook.
	if ( $ok && $qty > 1 && $product->is_sold_individually() ) {
		/* translators: %s: dish. */
		wc_add_notice( esc_html( sprintf( __( 'You can only have one %s in your cart.', 'kalapu' ), $product->get_name() ) ), 'error' );
		$ok = false;
	}
	if ( $ok && $qty > $item['quantity'] ) {
		// Other lines can hold the same dish with different choices.
		$others = 0;
		foreach ( WC()->cart->get_cart() as $other_key => $other ) {
			if ( $other_key !== $key && $other['data']->get_stock_managed_by_id() === $product->get_stock_managed_by_id() ) {
				$others += $other['quantity'];
			}
		}
		if ( ! $product->has_enough_stock( $qty + $others ) ) {
			/* translators: %s: dish. */
			wc_add_notice( esc_html( sprintf( __( 'There are no more portions of %s left.', 'kalapu' ), $product->get_name() ) ), 'error' );
			$ok = false;
		}
	}
	if ( $ok ) {
		WC()->cart->set_quantity( $key, $qty );
	}
	kalapu_send_cart( (bool) $ok );
}

add_filter( 'woocommerce_widget_cart_item_quantity', 'kalapu_drawer_quantity', 10, 3 );
/**
 * Quantity buttons and line total in the drawer.
 *
 * @param string $html Markup.
 * @param array  $item Cart item.
 * @param string $key  Cart key.
 * @return string
 */
function kalapu_drawer_quantity( $html, $item, $key ) {
	$name  = $item['data']->get_name();
	$steps = '';
	if ( ! $item['data']->is_sold_individually() ) {
		$steps = sprintf(
			'<span class="stepper" data-key="%1$s"><button type="button" data-step="-1" aria-label="%2$s">&minus;</button><span data-qty>%3$s</span><button type="button" data-step="1" aria-label="%4$s">+</button></span>',
			esc_attr( $key ),
			/* translators: %s: dish. */
			esc_attr( sprintf( __( 'One less %s', 'kalapu' ), $name ) ),
			esc_html( $item['quantity'] ),
			/* translators: %s: dish. */
			esc_attr( sprintf( __( 'One more %s', 'kalapu' ), $name ) )
		);
	}
	return '<span class="drawer-line">' . $steps . '<span class="amount-line">' . WC()->cart->get_product_subtotal( $item['data'], $item['quantity'] ) . '</span></span>';
}

add_action( 'woocommerce_before_mini_cart_contents', 'kalapu_drawer_nonce' );
/**
 * The nonce travels with the drawer, which is never cached with the page.
 */
function kalapu_drawer_nonce() {
	echo '<li hidden data-nonce="' . esc_attr( wp_create_nonce( 'woocommerce-kalapu-update' ) ) . '"></li>';
}
