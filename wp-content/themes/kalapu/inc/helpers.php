<?php
/**
 * Helpers without output, plus the icon set.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Normalise a phone number. Sri Lankan numbers become +94XXXXXXXXX.
 *
 * @param string $input Raw number.
 * @return string Empty when it is not a usable number.
 */
function kalapu_phone( $input ) {
	$input  = trim( (string) $input );
	$plus   = str_starts_with( $input, '+' );
	$digits = preg_replace( '/\D+/', '', $input );
	if ( ! $plus && str_starts_with( $digits, '00' ) ) {
		$plus   = true;
		$digits = substr( $digits, 2 );
	}
	// Also accepts "+94 (0)77 123 4567", a common way to write a local number.
	if ( preg_match( '/^(94)?0?([1-9]\d{8})$/', $digits, $m ) && ( ! $plus || '94' === $m[1] ) ) {
		return '+94' . $m[2];
	}
	if ( $plus && ! str_starts_with( $digits, '94' ) && preg_match( '/^[1-9]\d{7,14}$/', $digits ) ) {
		return '+' . $digits;
	}
	return '';
}

/**
 * WhatsApp link, or an empty string.
 *
 * @return string
 */
function kalapu_whatsapp_url() {
	$number = ltrim( kalapu_phone( kalapu_opt( 'whatsapp' ) ), '+' );
	$text   = trim( (string) kalapu_opt( 'wa_text' ) );
	return $number ? 'https://wa.me/' . $number . ( $text ? '?text=' . rawurlencode( $text ) : '' ) : '';
}

/**
 * Menu (shop) address.
 *
 * @return string
 */
function kalapu_menu_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/**
 * Address of the first published page using a template.
 *
 * @param string $template Template file.
 * @return string
 */
function kalapu_template_url( $template ) {
	static $urls = array();
	if ( ! isset( $urls[ $template ] ) ) {
		$pages             = get_pages(
			array(
				'meta_key'   => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value' => $template, // phpcs:ignore WordPress.DB.SlowDBQuery
				'number'     => 1,
			)
		);
		$urls[ $template ] = $pages ? get_permalink( $pages[0] ) : '';
	}
	return $urls[ $template ];
}

/**
 * Print a photo chosen in the Customizer, or the bundled one.
 *
 * @param string $option Setting key.
 * @param string $file   Bundled image name.
 * @param array  $attr   Image attributes.
 */
function kalapu_photo( $option, $file, $attr = array() ) {
	$attr += array(
		'alt'      => '',
		'loading'  => 'lazy',
		'decoding' => 'async',
		'sizes'    => '100vw',
	);
	$id    = (int) kalapu_opt( $option );
	if ( $id && wp_attachment_is_image( $id ) ) {
		if ( '' === $attr['alt'] ) {
			unset( $attr['alt'] ); // Use the text saved with the image.
		}
		if ( 'eager' === $attr['loading'] ) {
			$attr['loading'] = false;
		}
		echo wp_get_attachment_image( $id, 'full', false, $attr );
		return;
	}
	$path = get_theme_file_path( "assets/images/$file.webp" );
	$size = file_exists( $path ) ? wp_getimagesize( $path ) : false;
	if ( ! $size ) {
		return;
	}
	$base = get_theme_file_uri( "assets/images/$file" );
	$html = sprintf( '<img src="%s" srcset="%s 828w, %s %dw" width="%d" height="%d"', esc_url( "$base.webp" ), esc_url( "$base-828.webp" ), esc_url( "$base.webp" ), $size[0], $size[0], $size[1] );
	foreach ( $attr as $name => $value ) {
		$html .= sprintf( ' %s="%s"', esc_attr( $name ), esc_attr( $value ) );
	}
	echo $html . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
}

/**
 * Film for the three-dish section, or an empty array when the photos should be used.
 *
 * @return array Addresses with the keys wide and phone.
 */
function kalapu_showcase_film() {
	if ( ! kalapu_opt( 'film_on' ) ) {
		return array();
	}
	$wide = wp_get_attachment_url( (int) kalapu_opt( 'film_wide' ) );
	if ( $wide ) {
		$phone = wp_get_attachment_url( (int) kalapu_opt( 'film_phone' ) );
		return array(
			'wide'  => $wide,
			'phone' => $phone ? $phone : $wide,
		);
	}
	// The supplied film ends on the three supplied photos, so it only fits those.
	for ( $i = 1; $i <= 3; $i++ ) {
		if ( (int) kalapu_opt( "show{$i}_image" ) || ! kalapu_opt( "show{$i}_title" ) ) {
			return array();
		}
	}
	if ( ! file_exists( get_theme_file_path( 'assets/video/showcase.mp4' ) ) ) {
		return array();
	}
	return array(
		'wide'  => add_query_arg( 'ver', KALAPU_VERSION, get_theme_file_uri( 'assets/video/showcase.mp4' ) ),
		'phone' => add_query_arg( 'ver', KALAPU_VERSION, get_theme_file_uri( 'assets/video/showcase-phone.mp4' ) ),
	);
}

/**
 * Print a decorative icon. The control around it carries the label.
 *
 * @param string $name Icon.
 */
function kalapu_icon( $name ) {
	$icons = array(
		'bag'       => '<path d="M5.500 8h13l1 12h-15l1-12Z"/><path d="M9 10V6.500a3 3 0 0 1 6 0V10"/>',
		'search'    => '<circle cx="10.500" cy="10.500" r="6"/><path d="m15 15 5 5"/>',
		'user'      => '<circle cx="12" cy="8" r="3.500"/><path d="M5 20c.5-4 3-6 7-6s6.500 2 7 6"/>',
		'menu'      => '<path d="M3 8.500h18M3 15.500h18"/>',
		'close'     => '<path d="m5.500 5.500 13 13M18.500 5.500l-13 13"/>',
		'arrow'     => '<path d="M4 12h16m-6-6 6 6-6 6"/>',
		'whatsapp'  => '<path d="m4 20 1.200-4.200A8 8 0 1 1 8.300 19L4 20Z"/><path d="M9 8.300c-.4 3.500 3.200 7 6.700 6.700l.6-1.700-2.100-1.100-.9.900c-1.200-.5-1.900-1.200-2.400-2.400l.9-.9L10.700 7.700 9 8.300Z"/>',
		'instagram' => '<rect x="4" y="4" width="16" height="16" rx="4.500"/><circle cx="12" cy="12" r="3.700"/><path d="M16.700 7.300h.01"/>',
		'facebook'  => '<path d="M13.500 21v-7.500h3l.5-3.500h-3.500V8c0-1.200.6-1.800 1.800-1.800H17V3.200C16.400 3.100 15.600 3 14.800 3c-2.700 0-4.300 1.600-4.300 4.400V10h-3v3.500h3V21"/>',
	);
	if ( isset( $icons[ $name ] ) ) {
		echo '<svg class="icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.500" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup.
	}
}

/**
 * The wave line from the KALAPU logo.
 */
function kalapu_wave() {
	echo '<svg class="wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path pathLength="1" vector-effect="non-scaling-stroke" d="M0 62C190 14 372 6 566 30c226 28 402 58 584 50 118-5 208-22 290-52"/></svg>';
}
