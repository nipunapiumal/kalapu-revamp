<?php
/**
 * KALAPU theme.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

define( 'KALAPU_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

$kalapu_files = array( 'options', 'helpers', 'setup', 'assets', 'template-tags', 'customizer', 'seo', 'contact-form', 'setup-page', 'home-build' );
if ( class_exists( 'WooCommerce' ) ) {
	array_push( $kalapu_files, 'woocommerce', 'cart-ajax', 'dish-options', 'delivery-cities', 'delivery-slots', 'checkout' );
}
foreach ( $kalapu_files as $kalapu_file ) {
	require_once get_template_directory() . "/inc/$kalapu_file.php";
}
