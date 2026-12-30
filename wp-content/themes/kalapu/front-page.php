<?php
/**
 * Home. Every text and photo is edited under Appearance > Customize > KALAPU.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

if ( kalapu_is_build() ) {
	get_header( 'build' );
	echo '<main id="main" class="bd-track" tabindex="-1">';
	get_template_part( 'template-parts/home/build' );
	echo '</main>';
	get_footer( 'build' );
	return;
}

get_header();
echo '<main id="main" class="site-main home-page" tabindex="-1">';
get_template_part( 'template-parts/home/hero' );
if ( class_exists( 'WooCommerce' ) ) {
	get_template_part( 'template-parts/home/showcase' );
	get_template_part( 'template-parts/home/categories' );
	get_template_part( 'template-parts/home/dishes' );
}
get_template_part( 'template-parts/home/story' );
get_template_part( 'template-parts/home/promo' );
get_template_part( 'template-parts/home/steps' );
get_template_part( 'template-parts/home/gallery' );

// Anything added to the home page in the editor.
if ( is_page() ) {
	while ( have_posts() ) {
		the_post();
		if ( '' !== trim( get_the_content() ) ) {
			echo '<div class="entry wrap">';
			the_content();
			echo '</div>';
		}
	}
}
echo '</main>';
get_footer();
