<?php
/**
 * Home: three dishes, one at a time while scrolling, with a film that follows the scroll position.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;
$kalapu_film = kalapu_showcase_film();
?>
<section class="showcase" aria-label="<?php esc_attr_e( 'Three dishes to know us by', 'kalapu' ); ?>"<?php echo $kalapu_film ? ' data-film="' . esc_url( $kalapu_film['wide'] ) . '" data-film-phone="' . esc_url( $kalapu_film['phone'] ) . '"' : ''; ?>>
	<div class="showcase__stage">
		<?php if ( $kalapu_film ) : ?>
			<video class="showcase__film" muted playsinline disablepictureinpicture preload="none" aria-hidden="true" tabindex="-1"></video>
		<?php endif; ?>
		<?php
		for ( $kalapu_i = 1; $kalapu_i <= 3; $kalapu_i++ ) :
			if ( ! kalapu_opt( "show{$kalapu_i}_title" ) ) {
				continue;
			}
			$kalapu_dish = wc_get_product( (int) kalapu_opt( "show{$kalapu_i}_product" ) );
			$kalapu_dish = $kalapu_dish && 'publish' === $kalapu_dish->get_status() ? $kalapu_dish : null;
			?>
			<article class="showcase__dish">
				<div class="showcase__photo"><?php kalapu_photo( "show{$kalapu_i}_image", "feature-$kalapu_i", array( 'sizes' => '(min-width: 900px) 60vw, 100vw' ) ); ?></div>
				<div class="showcase__text">
					<h2><?php kalapu_text( "show{$kalapu_i}_title" ); ?></h2>
					<p><?php kalapu_text( "show{$kalapu_i}_text" ); ?></p>
					<?php if ( $kalapu_dish ) : ?>
						<p class="showcase__price"><?php echo wp_kses_post( $kalapu_dish->get_price_html() ); ?></p>
					<?php endif; ?>
					<p><a class="text-link" href="<?php echo esc_url( $kalapu_dish ? $kalapu_dish->get_permalink() : kalapu_menu_url() ); ?>">
						<?php
						if ( $kalapu_dish ) {
							/* translators: %s: dish name. */
							echo esc_html( sprintf( __( 'Order %s', 'kalapu' ), html_entity_decode( $kalapu_dish->get_name(), ENT_QUOTES, 'UTF-8' ) ) );
						} else {
							esc_html_e( 'See the menu', 'kalapu' );
						}
						kalapu_icon( 'arrow' );
						?>
					</a></p>
				</div>
			</article>
		<?php endfor; ?>
	</div>
</section>
