<?php
/**
 * Pieces of markup shared by templates.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Logo with a link home.
 */
function kalapu_logo() {
	$id   = (int) get_theme_mod( 'custom_logo' );
	$name = get_bloginfo( 'name' );
	echo '<a class="logo" href="' . esc_url( home_url( '/' ) ) . '" rel="home">';
	if ( $id && wp_attachment_is_image( $id ) ) {
		echo wp_get_attachment_image(
			$id,
			'medium_large',
			false,
			array(
				'alt'     => $name,
				'loading' => false,
			)
		);
	} else {
		printf( '<img src="%s" width="823" height="220" alt="%s" decoding="async">', esc_url( get_theme_file_uri( 'assets/images/logo.png' ) ), esc_attr( $name ) );
	}
	echo '</a>';
}

/**
 * Menu for a location, or nothing.
 *
 * @param string $location Location.
 * @param int    $depth    Levels.
 */
function kalapu_nav( $location, $depth = 1 ) {
	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => "menu menu--$location",
			'menu_id'        => '',
			'depth'          => $depth,
			'fallback_cb'    => false,
		)
	);
}

/**
 * Page heading.
 *
 * @param string $title Title, may hold inline markup from WordPress.
 * @param string $text  Intro.
 */
function kalapu_page_head( $title, $text = '' ) {
	echo '<header class="page-head wrap"><h1>' . wp_kses_post( $title ) . '</h1>';
	if ( $text ) {
		echo '<div class="page-head__text">' . wp_kses_post( wpautop( $text ) ) . '</div>';
	}
	echo '</header>';
	kalapu_wave();
}

/**
 * Text setting with line breaks kept.
 *
 * @param string $key Setting.
 */
function kalapu_text( $key ) {
	echo nl2br( esc_html( (string) kalapu_opt( $key ) ) );
}

/**
 * Contact details as a list.
 */
function kalapu_contact_list() {
	$phone = (string) kalapu_opt( 'phone' );
	$email = (string) kalapu_opt( 'email' );
	$rows  = array();
	if ( $phone ) {
		$rows[ __( 'Phone', 'kalapu' ) ] = '<a href="tel:' . esc_attr( kalapu_phone( $phone ) ? kalapu_phone( $phone ) : preg_replace( '/[^\d+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a>';
	}
	if ( kalapu_whatsapp_url() ) {
		$rows[ __( 'WhatsApp', 'kalapu' ) ] = '<a href="' . esc_url( kalapu_whatsapp_url() ) . '" target="_blank" rel="noopener">' . esc_html__( 'Send us a message', 'kalapu' ) . '</a>';
	}
	if ( $email ) {
		$rows[ __( 'Email', 'kalapu' ) ] = '<a href="mailto:' . esc_attr( antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a>';
	}
	if ( kalapu_opt( 'address' ) ) {
		$rows[ __( 'Address', 'kalapu' ) ] = nl2br( esc_html( kalapu_opt( 'address' ) ) );
	}
	if ( kalapu_opt( 'hours' ) ) {
		$rows[ __( 'Open', 'kalapu' ) ] = nl2br( esc_html( kalapu_opt( 'hours' ) ) );
	}
	if ( ! $rows ) {
		return;
	}
	echo '<dl class="contact-list">';
	foreach ( $rows as $label => $value ) {
		echo '<div><dt>' . esc_html( $label ) . '</dt><dd>' . $value . '</dd></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
	echo '</dl>';
}

/**
 * Social links.
 */
function kalapu_social() {
	foreach ( array(
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
	) as $key => $name ) {
		$url = kalapu_opt( $key );
		if ( $url ) {
			echo '<a class="icon-link" href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $name ) . '">';
			kalapu_icon( $key );
			echo '</a>';
		}
	}
}

/**
 * Menu categories that have dishes, in the order set in WooCommerce.
 *
 * @return WP_Term[]
 */
function kalapu_categories() {
	static $terms = null;
	if ( null === $terms ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'parent'     => 0,
				'menu_order' => 'ASC',
				'exclude'    => array( (int) get_option( 'default_product_cat', 0 ) ),
			)
		);
		$terms = is_wp_error( $terms ) ? array() : $terms;
	}
	return $terms;
}

/**
 * Photo of a category, or the placeholder.
 *
 * @param WP_Term $term Category.
 * @param array   $attr Attributes.
 */
function kalapu_category_image( $term, $attr = array() ) {
	$id   = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	$attr = $attr + array(
		'alt'     => '',
		'loading' => 'lazy',
	);
	if ( $id && wp_attachment_is_image( $id ) ) {
		echo wp_get_attachment_image( $id, 'woocommerce_thumbnail', false, $attr );
	} else {
		echo '<img src="' . esc_url( get_theme_file_uri( 'assets/images/placeholder.webp' ) ) . '" width="1000" height="1000" alt="" loading="lazy">';
	}
}

/**
 * A row of product cards.
 *
 * @param WC_Product[] $products Products.
 */
function kalapu_product_row( $products ) {
	wc_setup_loop(
		array(
			'name'    => 'kalapu',
			'columns' => 3,
		)
	);
	woocommerce_product_loop_start();
	foreach ( $products as $product ) {
		$GLOBALS['post'] = get_post( $product->get_id() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $GLOBALS['post'] );
		wc_get_template_part( 'content', 'product' );
	}
	woocommerce_product_loop_end();
	wp_reset_postdata();
	wc_reset_loop();
}
