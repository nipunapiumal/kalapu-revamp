<?php
/**
 * Home: promotion banner.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

if ( ! kalapu_opt( 'promo_show' ) || ! kalapu_opt( 'promo_title' ) ) {
	return;
}
$kalapu_url = kalapu_opt( 'promo_url' );
if ( ! $kalapu_url ) {
	$kalapu_term = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', 'sawan', 'product_cat' ) : false;
	$kalapu_url  = $kalapu_term ? get_term_link( $kalapu_term ) : kalapu_menu_url();
}
?>
<section class="promo" aria-labelledby="promo-title">
	<div class="promo__photo"><?php kalapu_photo( 'promo_image', 'promo' ); ?></div>
	<div class="promo__text wrap">
		<h2 id="promo-title" class="reveal"><?php kalapu_text( 'promo_title' ); ?></h2>
		<p class="reveal"><?php kalapu_text( 'promo_text' ); ?></p>
		<?php if ( kalapu_opt( 'promo_button' ) ) : ?>
			<p class="reveal"><a class="button" href="<?php echo esc_url( $kalapu_url ); ?>"><?php echo esc_html( kalapu_opt( 'promo_button' ) ); ?></a></p>
		<?php endif; ?>
	</div>
</section>
