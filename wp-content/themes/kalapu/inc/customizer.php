<?php
/**
 * Appearance > Customize > KALAPU.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Keep a comma-separated list of IDs.
 *
 * @param string $value Input.
 * @return string
 */
function kalapu_sanitize_ids( $value ) {
	return implode( ',', array_filter( array_map( 'absint', explode( ',', (string) $value ) ) ) );
}

add_action( 'customize_register', 'kalapu_customize' );
/**
 * Build controls from kalapu_settings().
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function kalapu_customize( $wp_customize ) {
	require_once get_template_directory() . '/inc/class-kalapu-gallery-control.php';

	$clean = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'url'      => 'esc_url_raw',
		'email'    => 'sanitize_email',
		'number'   => 'absint',
		'image'    => 'absint',
		'video'    => 'absint',
		'product'  => 'absint',
		'gallery'  => 'kalapu_sanitize_ids',
		'checkbox' => 'rest_sanitize_boolean',
		'select'   => 'sanitize_key',
	);
	$wp_customize->add_panel(
		'kalapu',
		array(
			'title'    => 'KALAPU',
			'priority' => 20,
		)
	);
	foreach ( kalapu_settings() as $id => list( $title, $fields ) ) {
		$wp_customize->add_section(
			"kalapu_$id",
			array(
				'title' => $title,
				'panel' => 'kalapu',
			)
		);
		foreach ( $fields as $key => $field ) {
			list( $type, $label, $default ) = $field;
			$name                           = "kalapu_$key";
			$args                           = array(
				'label'   => $label,
				'section' => "kalapu_$id",
			);
			$wp_customize->add_setting(
				$name,
				array(
					'default'           => $default,
					'sanitize_callback' => $clean[ $type ],
				)
			);
			if ( 'image' === $type || 'video' === $type ) {
				$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $name, $args + array( 'mime_type' => $type ) ) );
			} elseif ( 'gallery' === $type ) {
				$wp_customize->add_control( new Kalapu_Gallery_Control( $wp_customize, $name, $args ) );
			} elseif ( 'product' === $type ) {
				$wp_customize->add_control(
					$name,
					$args + array(
						'type'    => 'select',
						'choices' => kalapu_product_choices(),
					)
				);
			} elseif ( 'select' === $type ) {
				$wp_customize->add_control(
					$name,
					$args + array(
						'type'    => 'select',
						'choices' => $field[3],
					)
				);
			} else {
				$wp_customize->add_control( $name, $args + array( 'type' => $type ) );
			}
		}
	}
}

/**
 * Published dishes for the pickers.
 *
 * @return array
 */
function kalapu_product_choices() {
	static $list = null;
	if ( null === $list ) {
		$list  = array( 0 => __( 'No dish linked (button opens the menu)', 'kalapu' ) );
		$posts = get_posts(
			array(
				'post_type'   => 'product',
				'numberposts' => 500,
				'orderby'     => 'title',
				'order'       => 'ASC',
			)
		);
		foreach ( $posts as $post ) {
			$list[ $post->ID ] = wp_strip_all_tags( $post->post_title );
		}
	}
	return $list;
}
