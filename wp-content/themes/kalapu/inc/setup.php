<?php
/**
 * Theme features.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'kalapu_setup' );
/**
 * Register features, menus and image sizes.
 */
function kalapu_setup() {
	$GLOBALS['content_width'] = 1100;

	load_theme_textdomain( 'kalapu', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'width'       => 400,
			'height'      => 120,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 700,
			'single_image_width'    => 1200,
			'product_grid'          => array(
				'default_columns' => 3,
				'default_rows'    => 5,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'main'   => __( 'Header', 'kalapu' ),
			'footer' => __( 'Footer: explore', 'kalapu' ),
			'legal'  => __( 'Footer: information', 'kalapu' ),
		)
	);
}

add_filter( 'excerpt_length', fn() => 28 );
add_filter( 'excerpt_more', fn() => '…' );
