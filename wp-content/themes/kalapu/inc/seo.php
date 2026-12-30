<?php
/**
 * Basic search and sharing tags. Steps aside when an SEO plugin is active.
 * WooCommerce adds product data itself.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', 'kalapu_seo', 5 );
/**
 * Description, sharing tags and restaurant data.
 */
function kalapu_seo() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
		return;
	}
	$text  = '';
	$image = get_theme_file_uri( 'assets/images/hero.webp' );
	$id    = 0;
	$url   = '';
	if ( is_front_page() ) {
		$text = kalapu_opt( 'hero_text' );
		$id   = (int) kalapu_opt( 'hero_image' );
		$url  = home_url( '/' );
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		// Built from the saved text, so shortcodes and blocks do not run here.
		$text = $post->post_excerpt ? $post->post_excerpt : strip_shortcodes( excerpt_remove_blocks( $post->post_content ) );
		$id   = (int) get_post_thumbnail_id( $post );
		$url  = get_permalink( $post );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$term = get_queried_object();
		$text = $term->description;
		$id   = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
		$url  = get_term_link( $term );
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$url = kalapu_menu_url();
	}
	$text  = wp_html_excerpt( trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $text ) ) ), 160, '…' );
	$text  = $text ? $text : get_bloginfo( 'description' );
	$image = $id && wp_get_attachment_image_url( $id, 'large' ) ? wp_get_attachment_image_url( $id, 'large' ) : $image;
	$tags  = array(
		'og:site_name'   => get_bloginfo( 'name' ),
		'og:type'        => is_singular( 'product' ) ? 'product' : 'website',
		'og:title'       => wp_get_document_title(),
		'og:description' => $text,
		'og:image'       => $image,
		'og:url'         => is_string( $url ) ? $url : '',
	);
	echo '<meta name="description" content="' . esc_attr( $text ) . '">' . "\n";
	foreach ( array_filter( $tags ) as $name => $value ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $name ), esc_attr( $value ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

	if ( ! is_front_page() ) {
		return;
	}
	$data = array_filter(
		array(
			'@context'      => 'https://schema.org',
			'@type'         => 'Restaurant',
			'name'          => get_bloginfo( 'name' ),
			'url'           => home_url( '/' ),
			'image'         => $image,
			'telephone'     => kalapu_phone( kalapu_opt( 'phone' ) ),
			'servesCuisine' => array( 'Seafood', 'Sri Lankan' ),
			'hasMenu'       => kalapu_menu_url(),
			'sameAs'        => array_values( array_filter( array( kalapu_opt( 'instagram' ), kalapu_opt( 'facebook' ) ) ) ),
			'address'       => kalapu_opt( 'address' ) ? array(
				'@type'          => 'PostalAddress',
				'streetAddress'  => preg_replace( '/\s*\R\s*/', ' ', kalapu_opt( 'address' ) ),
				'addressCountry' => 'LK',
			) : '',
		)
	);
	wp_print_inline_script_tag( wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ), array( 'type' => 'application/ld+json' ) );
}
