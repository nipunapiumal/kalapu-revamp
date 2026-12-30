<?php
/**
 * Home: signature dishes and best sellers.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

$kalapu_base     = array(
	'status'     => 'publish',
	'visibility' => 'catalog',
);
$kalapu_count    = (int) kalapu_opt( 'signature_count' );
$kalapu_featured = $kalapu_count ? wc_get_products(
	$kalapu_base + array(
		'featured' => true,
		'limit'    => $kalapu_count,
		'orderby'  => 'menu_order',
		'order'    => 'ASC',
	)
) : array();
$kalapu_count    = (int) kalapu_opt( 'best_count' );
$kalapu_best     = $kalapu_count ? wc_get_products(
	$kalapu_base + array(
		'limit'    => $kalapu_count,
		'orderby'  => 'meta_value_num',
		'meta_key' => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery
		'order'    => 'DESC',
	)
) : array();
$kalapu_best     = array_filter( $kalapu_best, fn( $p ) => $p->get_total_sales() > 0 );
?>
<?php if ( $kalapu_featured ) : ?>
	<section class="dishes wrap" aria-labelledby="signature-title">
		<header class="section-head reveal">
			<h2 id="signature-title"><?php kalapu_text( 'signature_title' ); ?></h2>
			<p><?php kalapu_text( 'signature_text' ); ?></p>
		</header>
		<?php kalapu_product_row( $kalapu_featured ); ?>
		<p><a class="text-link" href="<?php echo esc_url( kalapu_menu_url() ); ?>"><?php esc_html_e( 'See the whole menu', 'kalapu' ); ?><?php kalapu_icon( 'arrow' ); ?></a></p>
	</section>
<?php endif; ?>
<?php if ( $kalapu_best ) : ?>
	<section class="best wrap" aria-labelledby="best-title">
		<h2 id="best-title" class="reveal"><?php kalapu_text( 'best_title' ); ?></h2>
		<ol class="best__list">
			<?php foreach ( $kalapu_best as $kalapu_dish ) : ?>
				<li><a href="<?php echo esc_url( $kalapu_dish->get_permalink() ); ?>">
					<?php echo $kalapu_dish->get_image( 'woocommerce_gallery_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="best__name"><?php echo wp_kses_post( $kalapu_dish->get_name() ); ?></span>
					<span class="best__price"><?php echo wp_kses_post( $kalapu_dish->get_price_html() ); ?></span>
				</a></li>
			<?php endforeach; ?>
		</ol>
	</section>
<?php endif; ?>
