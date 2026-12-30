<?php
/**
 * Home: three full-screen dishes that build themselves.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

// When the words fade in, in seconds of the supplied films.
$kalapu_reveal = array(
	1 => '2.0',
	2 => '2.2',
	3 => '1.9',
);

for ( $kalapu_i = 1; $kalapu_i <= 3; $kalapu_i++ ) :
	$kalapu_tag  = 1 === $kalapu_i ? 'h1' : 'h2';
	$kalapu_film = kalapu_build_film( $kalapu_i );
	$kalapu_dish = class_exists( 'WooCommerce' ) ? wc_get_product( (int) kalapu_opt( "show{$kalapu_i}_product" ) ) : null;
	$kalapu_dish = $kalapu_dish && 'publish' === $kalapu_dish->get_status() ? $kalapu_dish : null;
	$kalapu_name = $kalapu_dish ? html_entity_decode( $kalapu_dish->get_name(), ENT_QUOTES, 'UTF-8' ) : '';
	$kalapu_sold = $kalapu_dish && ( ! $kalapu_dish->is_in_stock() || ! $kalapu_dish->is_purchasable() );
	$kalapu_form = $kalapu_dish && ! $kalapu_sold ? kalapu_build_form( $kalapu_dish ) : null;
	$kalapu_note = $kalapu_dish ? kalapu_build_notice( $kalapu_dish ) : '';
	$kalapu_size = '(max-width: 820px) 110vh, (max-aspect-ratio: 16/9) 178vh, 100vw';
	?>
	<section class="bd-sec bd-sec--<?php echo (int) $kalapu_i; ?>" id="dish-<?php echo (int) $kalapu_i; ?>" tabindex="-1" aria-labelledby="dish-title-<?php echo (int) $kalapu_i; ?>" data-reveal="<?php echo esc_attr( $kalapu_reveal[ $kalapu_i ] ); ?>">
		<div class="bd-media">
			<?php
			if ( $kalapu_film ) {
				kalapu_photo(
					"build{$kalapu_i}_start",
					"build-$kalapu_i-start",
					array(
						'class'         => 'bd-start',
						'sizes'         => $kalapu_size,
						'loading'       => 1 === $kalapu_i ? 'eager' : 'lazy',
						'fetchpriority' => 1 === $kalapu_i ? 'high' : 'low',
						'aria-hidden'   => 'true',
					)
				);
				printf( '<video muted playsinline disablepictureinpicture preload="none" aria-hidden="true" tabindex="-1" data-wide="%s" data-phone="%s"></video>', esc_url( $kalapu_film['wide'] ), esc_url( $kalapu_film['phone'] ) );
			}
			kalapu_photo(
				"build{$kalapu_i}_end",
				"build-$kalapu_i",
				array(
					'class'         => 'bd-end',
					'sizes'         => $kalapu_size,
					'loading'       => 1 === $kalapu_i ? 'eager' : 'lazy',
					'fetchpriority' => 1 === $kalapu_i && ! $kalapu_film ? 'high' : 'low',
					'alt'           => $kalapu_name,
				)
			);
			?>
		</div>
		<div class="bd-copy">
			<?php printf( '<%1$s class="bd-title" id="dish-title-%2$d">%3$s</%1$s>', $kalapu_tag, (int) $kalapu_i, nl2br( esc_html( kalapu_opt( "build{$kalapu_i}_title" ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed tag. ?>
			<p class="bd-desc"><?php kalapu_text( "build{$kalapu_i}_text" ); ?></p>
			<?php if ( $kalapu_note ) : ?>
				<p class="bd-size"><?php echo esc_html( $kalapu_note ); ?></p>
			<?php endif; ?>
			<?php if ( $kalapu_dish && $kalapu_dish->get_price_html() ) : ?>
				<p class="bd-price"<?php echo $kalapu_form && $kalapu_form['sizes'] ? ' aria-live="polite"' : ''; ?>><?php echo wp_kses_post( $kalapu_form && $kalapu_form['sizes'] ? $kalapu_form['sizes'][0]['price'] : $kalapu_dish->get_price_html() ); ?></p>
			<?php endif; ?>
			<?php if ( $kalapu_form ) : ?>
				<form class="bd-form" method="post" action="<?php echo esc_url( $kalapu_dish->get_permalink() ); ?>">
					<?php if ( $kalapu_form['sizes'] ) : ?>
						<fieldset class="bd-opts">
							<legend class="sr-only"><?php echo esc_html( wc_attribute_label( $kalapu_form['attribute'], $kalapu_dish ) ); ?></legend>
							<?php foreach ( $kalapu_form['sizes'] as $kalapu_n => $kalapu_choice ) : ?>
								<label><input type="radio" name="attribute_<?php echo esc_attr( sanitize_title( $kalapu_form['attribute'] ) ); ?>" value="<?php echo esc_attr( $kalapu_choice['value'] ); ?>" data-price="<?php echo esc_attr( $kalapu_choice['price'] ); ?>"<?php checked( 0, $kalapu_n ); ?>><span><?php echo esc_html( $kalapu_choice['label'] ); ?></span></label>
							<?php endforeach; ?>
						</fieldset>
					<?php endif; ?>
					<div class="bd-row">
						<?php if ( $kalapu_form['group'] ) : ?>
							<select class="bd-select" name="kalapu_opt[<?php echo esc_attr( $kalapu_form['group']['id'] ); ?>]" aria-label="<?php echo esc_attr( $kalapu_form['group']['name'] ); ?>" required>
								<option value=""><?php echo esc_html( $kalapu_form['group']['name'] ); ?></option>
								<?php foreach ( $kalapu_form['group']['choices'] as $kalapu_choice ) : ?>
									<option value="<?php echo esc_attr( $kalapu_choice['id'] ); ?>"><?php echo esc_html( kalapu_choice_label( $kalapu_choice, $kalapu_dish ) ); ?></option>
								<?php endforeach; ?>
							</select>
						<?php elseif ( ! $kalapu_form['sizes'] && ! $kalapu_dish->is_sold_individually() ) : ?>
							<?php $kalapu_max = $kalapu_dish->get_max_purchase_quantity(); ?>
							<div class="bd-step">
								<button type="button" data-q="-1" aria-label="<?php esc_attr_e( 'Less', 'kalapu' ); ?>"><?php kalapu_build_icon( 'less' ); ?></button>
								<input type="number" name="quantity" value="1" min="1" max="<?php echo (int) ( $kalapu_max > 0 ? min( 9, $kalapu_max ) : 9 ); ?>" step="1" inputmode="numeric" autocomplete="off" aria-label="<?php esc_attr_e( 'Quantity', 'kalapu' ); ?>">
								<button type="button" data-q="1" aria-label="<?php esc_attr_e( 'More', 'kalapu' ); ?>"><?php kalapu_build_icon( 'more' ); ?></button>
							</div>
						<?php endif; ?>
						<button class="bd-add" type="submit" name="add-to-cart" value="<?php echo (int) $kalapu_dish->get_id(); ?>"><?php esc_html_e( 'Add to order', 'kalapu' ); ?></button>
					</div>
				</form>
			<?php elseif ( $kalapu_sold ) : ?>
				<div class="bd-row bd-form"><button class="bd-add" type="button" disabled><?php esc_html_e( 'Sold out', 'kalapu' ); ?></button></div>
			<?php else : ?>
				<div class="bd-row bd-form"><a class="bd-add" href="<?php echo esc_url( $kalapu_dish ? $kalapu_dish->get_permalink() : kalapu_menu_url() ); ?>"><?php $kalapu_dish ? esc_html_e( 'Choose options', 'kalapu' ) : esc_html_e( 'See the menu', 'kalapu' ); ?></a></div>
			<?php endif; ?>
		</div>
		<?php if ( $kalapu_i < 3 ) : ?>
			<button class="bd-chev" type="button" data-next aria-label="<?php esc_attr_e( 'Next dish', 'kalapu' ); ?>"><?php kalapu_build_icon( 'arrow' ); ?></button>
		<?php else : ?>
			<button class="bd-chev" type="button" data-go="0" aria-label="<?php esc_attr_e( 'Back to top', 'kalapu' ); ?>"><?php kalapu_build_icon( 'arrow' ); ?></button>
		<?php endif; ?>
	</section>
	<?php
endfor;
