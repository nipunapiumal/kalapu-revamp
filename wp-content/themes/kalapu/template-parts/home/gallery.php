<?php
/**
 * Home: Instagram gallery. Photos are chosen by hand, so no outside service is contacted.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

$kalapu_ids = array_filter( array_map( 'absint', explode( ',', (string) kalapu_opt( 'insta_images' ) ) ), 'wp_attachment_is_image' );
if ( ! $kalapu_ids ) {
	return;
}
?>
<section class="insta" aria-labelledby="insta-title">
	<header class="section-head wrap">
		<h2 id="insta-title"><?php kalapu_text( 'insta_title' ); ?></h2>
		<?php if ( kalapu_opt( 'instagram' ) && kalapu_opt( 'insta_handle' ) ) : ?>
			<p><a class="text-link" href="<?php echo esc_url( kalapu_opt( 'instagram' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( kalapu_opt( 'insta_handle' ) ); ?></a></p>
		<?php endif; ?>
	</header>
	<ul class="insta__row" tabindex="0" aria-labelledby="insta-title">
		<?php foreach ( $kalapu_ids as $kalapu_id ) : ?>
			<li><?php echo wp_get_attachment_image( $kalapu_id, 'woocommerce_thumbnail', false, array( 'sizes' => '(min-width: 900px) 22vw, 60vw' ) ); ?></li>
		<?php endforeach; ?>
	</ul>
</section>
