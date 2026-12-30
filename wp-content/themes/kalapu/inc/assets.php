<?php
/**
 * Styles and scripts.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Asset version. Uses the file time while debugging so edits show at once.
 *
 * @param string $path Path in the theme.
 * @return string
 */
function kalapu_ver( $path ) {
	return defined( 'WP_DEBUG' ) && WP_DEBUG ? (string) filemtime( get_theme_file_path( $path ) ) : KALAPU_VERSION;
}

add_action( 'wp_enqueue_scripts', 'kalapu_assets', 20 );
/**
 * Front-end assets.
 */
function kalapu_assets() {
	$defer = array(
		'strategy'  => 'defer',
		'in_footer' => true,
	);
	wp_enqueue_style( 'kalapu', get_theme_file_uri( 'assets/css/main.css' ), array(), kalapu_ver( 'assets/css/main.css' ) );
	wp_enqueue_script( 'kalapu', get_theme_file_uri( 'assets/js/main.js' ), array(), kalapu_ver( 'assets/js/main.js' ), $defer );

	if ( kalapu_is_build() ) {
		wp_enqueue_style( 'kalapu-build', get_theme_file_uri( 'assets/css/build.css' ), array( 'kalapu' ), kalapu_ver( 'assets/css/build.css' ) );
		wp_enqueue_script( 'kalapu-build', get_theme_file_uri( 'assets/js/build.js' ), array( 'kalapu' ), kalapu_ver( 'assets/js/build.js' ), $defer );
	} elseif ( is_front_page() ) {
		wp_enqueue_style( 'kalapu-home', get_theme_file_uri( 'assets/css/home.css' ), array( 'kalapu' ), kalapu_ver( 'assets/css/home.css' ) );
		wp_enqueue_script( 'kalapu-home', get_theme_file_uri( 'assets/js/home.js' ), array( 'kalapu' ), kalapu_ver( 'assets/js/home.js' ), $defer );
	}

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'kalapu-shop', get_theme_file_uri( 'assets/css/shop.css' ), array( 'kalapu' ), kalapu_ver( 'assets/css/shop.css' ) );
		wp_enqueue_script( 'kalapu-shop', get_theme_file_uri( 'assets/js/shop.js' ), array( 'kalapu', 'jquery', 'wc-add-to-cart', 'wc-cart-fragments' ), kalapu_ver( 'assets/js/shop.js' ), $defer );
		wp_localize_script(
			'kalapu-shop',
			'kalapuShop',
			array(
				// Forms submit normally when the shop is set to open the cart after adding.
				'add'    => 'yes' === get_option( 'woocommerce_cart_redirect_after_add' ) ? '' : WC_AJAX::get_endpoint( 'kalapu_add' ),
				'update' => WC_AJAX::get_endpoint( 'kalapu_update' ),
				'slots'  => WC_AJAX::get_endpoint( 'kalapu_slots' ),
				'text'   => array(
					'error'  => __( 'Something went wrong. Please try again.', 'kalapu' ),
					'choose' => __( 'Please choose at least one.', 'kalapu' ),
					'time'   => __( 'Choose a time', 'kalapu' ),
				),
				'price'  => array(
					'format'   => html_entity_decode( sprintf( get_woocommerce_price_format(), get_woocommerce_currency_symbol(), '%v' ), ENT_QUOTES, 'UTF-8' ),
					'decimals' => wc_get_price_decimals(),
					'decimal'  => wc_get_price_decimal_separator(),
					'thousand' => wc_get_price_thousand_separator(),
				),
			)
		);
		wp_dequeue_style( 'wc-blocks-style' );
	}
}

add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

add_filter( 'wp_preload_resources', 'kalapu_preload' );
/**
 * Preload the fonts used first.
 *
 * @param array $list Preloads.
 * @return array
 */
function kalapu_preload( $list ) {
	foreach ( kalapu_is_build() ? array( 'gelasio', 'montserrat', 'inter' ) : array( 'cormorant', 'dmsans' ) as $font ) {
		$list[] = array(
			'href'        => get_theme_file_uri( "assets/fonts/$font.woff2" ),
			'as'          => 'font',
			'type'        => 'font/woff2',
			'crossorigin' => 'anonymous',
		);
	}
	return $list;
}

add_action( 'wp_head', 'kalapu_js_class', 0 );
/**
 * Lets the CSS hide elements for reveal effects only when scripts run.
 */
function kalapu_js_class() {
	wp_print_inline_script_tag( "document.documentElement.className+=' js';" );
}
