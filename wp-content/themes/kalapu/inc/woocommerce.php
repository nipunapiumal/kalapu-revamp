<?php
/**
 * How WooCommerce pages look and behave. Uses hooks only: no WooCommerce template is
 * overridden, so its updates never leave an outdated copy behind.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Wrappers ---------- */

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
add_action( 'woocommerce_before_main_content', fn() => print '<main id="main" class="site-main shop wrap" tabindex="-1">', 10 );
add_action( 'woocommerce_after_main_content', fn() => print '</main>', 10 );

add_filter(
	'woocommerce_breadcrumb_defaults',
	fn( $args ) => array(
		'delimiter'   => ' <span aria-hidden="true">/</span> ',
		'wrap_before' => '<nav class="woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'kalapu' ) . '">',
		'wrap_after'  => '</nav>',
	) + $args
);

/* ---------- Prices and placeholder ---------- */

add_filter( 'woocommerce_currency_symbol', fn( $symbol, $currency ) => 'LKR' === $currency && kalapu_opt( 'currency_rs' ) ? 'Rs.' : $symbol, 10, 2 );

add_filter(
	'woocommerce_get_price_html',
	function ( $html, $product ) {
		// "From" reads better than a range on small cards.
		if ( $product->is_type( 'variable' ) && $product->get_variation_price( 'min', true ) !== $product->get_variation_price( 'max', true ) && ! $product->is_on_sale() ) {
			/* translators: %s: price. */
			return sprintf( __( 'From %s', 'kalapu' ), wc_price( $product->get_variation_price( 'min', true ) ) );
		}
		return $html;
	},
	10,
	2
);

add_filter( 'woocommerce_placeholder_img_src', 'kalapu_placeholder' );
/**
 * Designed tile for dishes without a photo, unless a placeholder was chosen in WooCommerce.
 *
 * @param string $src Address.
 * @return string
 */
function kalapu_placeholder( $src ) {
	return kalapu_has_own_placeholder() ? $src : get_theme_file_uri( 'assets/images/placeholder.webp' );
}

/**
 * Whether the shop owner set another placeholder. WooCommerce's own file is ignored.
 *
 * @return bool
 */
function kalapu_has_own_placeholder() {
	$id = (int) get_option( 'woocommerce_placeholder_image', 0 );
	return $id && ! str_contains( (string) get_post_meta( $id, '_wp_attached_file', true ), 'woocommerce-placeholder' );
}

add_filter( 'woocommerce_placeholder_img', 'kalapu_placeholder_img', 10, 2 );
/**
 * Same, for the image tag.
 *
 * @param string $html Tag.
 * @return string
 */
function kalapu_placeholder_img( $html ) {
	return kalapu_has_own_placeholder() ? $html : '<img src="' . esc_url( get_theme_file_uri( 'assets/images/placeholder.webp' ) ) . '" class="woocommerce-placeholder" width="1000" height="1000" alt="" loading="lazy">';
}

/* ---------- Shop list ---------- */

add_filter( 'loop_shop_per_page', fn() => 18, 20 );
add_filter( 'woocommerce_redirect_single_search_result', '__return_false' );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
add_action( 'woocommerce_before_shop_loop_item_title', 'kalapu_card_flags', 9 );
/**
 * Sale and sold-out labels on cards.
 */
function kalapu_card_flags() {
	global $product;
	if ( ! $product->is_in_stock() ) {
		echo '<span class="flag flag--out">' . esc_html__( 'Sold out', 'kalapu' ) . '</span>';
	} elseif ( $product->is_on_sale() ) {
		woocommerce_show_product_loop_sale_flash();
	}
}

/**
 * Filters in the address.
 *
 * @return array
 */
function kalapu_filters() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$price = fn( $key ) => isset( $_GET[ $key ] ) && is_numeric( $_GET[ $key ] ) ? max( 0, (float) $_GET[ $key ] ) : '';
	return array(
		's'         => get_search_query( false ),
		'min_price' => $price( 'min_price' ),
		'max_price' => $price( 'max_price' ),
		'in_stock'  => ! empty( $_GET['in_stock'] ),
	);
	// phpcs:enable
}

add_action( 'woocommerce_shop_loop_header', 'kalapu_shop_filters', 20 );
/**
 * Category links and filter form. Plain links and a GET form, so both work without scripts.
 */
function kalapu_shop_filters() {
	$filters = kalapu_filters();
	$object  = get_queried_object();
	$current = $object instanceof WP_Term && 'product_cat' === $object->taxonomy ? $object->term_id : 0;
	$action  = $object instanceof WP_Term ? get_term_link( $object ) : kalapu_menu_url();
	$active  = count( array_filter( $filters, fn( $v ) => '' !== $v && false !== $v ) );
	?>
	<nav class="chips" aria-label="<?php esc_attr_e( 'Menu categories', 'kalapu' ); ?>">
		<a href="<?php echo esc_url( kalapu_menu_url() ); ?>"<?php echo is_shop() && ! is_search() ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Everything', 'kalapu' ); ?></a>
		<?php foreach ( kalapu_categories() as $term ) : ?>
			<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"<?php echo $current === $term->term_id ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $term->name ); ?></a>
		<?php endforeach; ?>
	</nav>
	<details class="filters"<?php echo $active ? ' open' : ''; ?>>
		<summary><?php esc_html_e( 'Search and filter', 'kalapu' ); ?></summary>
		<form method="get" action="<?php echo esc_url( is_wp_error( $action ) ? kalapu_menu_url() : $action ); ?>">
			<?php if ( ! get_option( 'permalink_structure' ) ) : ?>
				<?php if ( $object instanceof WP_Term ) : ?>
					<input type="hidden" name="<?php echo esc_attr( $object->taxonomy ); ?>" value="<?php echo esc_attr( $object->slug ); ?>">
				<?php else : ?>
					<input type="hidden" name="post_type" value="product">
				<?php endif; ?>
			<?php endif; ?>
			<p><label for="f-s"><?php esc_html_e( 'Dish', 'kalapu' ); ?></label><input type="search" id="f-s" name="s" value="<?php echo esc_attr( $filters['s'] ); ?>" placeholder="<?php esc_attr_e( 'Crab, biriyani, salad', 'kalapu' ); ?>"></p>
			<p><label for="f-min"><?php esc_html_e( 'Price from', 'kalapu' ); ?></label><input type="number" id="f-min" name="min_price" min="0" step="1" inputmode="numeric" value="<?php echo esc_attr( $filters['min_price'] ); ?>"></p>
			<p><label for="f-max"><?php esc_html_e( 'Price to', 'kalapu' ); ?></label><input type="number" id="f-max" name="max_price" min="0" step="1" inputmode="numeric" value="<?php echo esc_attr( $filters['max_price'] ); ?>"></p>
			<p class="filters__check"><label class="choice"><input type="checkbox" name="in_stock" value="1" <?php checked( $filters['in_stock'] ); ?>><span><?php esc_html_e( 'Available now', 'kalapu' ); ?></span></label></p>
			<?php if ( isset( $_GET['orderby'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<input type="hidden" name="orderby" value="<?php echo esc_attr( wc_clean( wp_unslash( $_GET['orderby'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>">
			<?php endif; ?>
			<p class="filters__go"><button type="submit" class="button"><?php esc_html_e( 'Show dishes', 'kalapu' ); ?></button>
			<?php if ( $active ) : ?>
				<a href="<?php echo esc_url( is_wp_error( $action ) ? kalapu_menu_url() : $action ); ?>"><?php esc_html_e( 'Clear', 'kalapu' ); ?></a>
			<?php endif; ?></p>
		</form>
	</details>
	<?php
}

add_action( 'parse_request', 'kalapu_drop_empty_filters' );
/**
 * An empty search box must not turn the menu into a search page.
 *
 * @param WP $wp Request.
 */
function kalapu_drop_empty_filters( $wp ) {
	if ( isset( $wp->query_vars['s'] ) && '' === trim( (string) $wp->query_vars['s'] ) && ! is_admin() ) {
		unset( $wp->query_vars['s'] );
	}
}

add_action( 'woocommerce_product_query', 'kalapu_stock_filter' );
/**
 * "Available now" filter.
 *
 * @param WP_Query $query Query.
 */
function kalapu_stock_filter( $query ) {
	if ( kalapu_filters()['in_stock'] ) {
		$tax   = (array) $query->get( 'tax_query' );
		$tax[] = array(
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => 'outofstock',
			'operator' => 'NOT IN',
		);
		$query->set( 'tax_query', $tax );
	}
}

/* ---------- Dish page ---------- */

remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
add_action( 'woocommerce_after_single_product_summary', fn() => woocommerce_upsell_display( 3, 3 ), 15 );
add_filter(
	'woocommerce_output_related_products_args',
	fn( $args ) => array(
		'posts_per_page' => 3,
		'columns'        => 3,
	) + $args
);
add_filter( 'woocommerce_product_related_products_heading', fn() => __( 'You may also like', 'kalapu' ) );
add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );
add_filter( 'woocommerce_product_tabs', fn( $tabs ) => array_diff_key( $tabs, array( 'additional_information' => 1 ) ), 98 ); // Sizes are already in the form.
add_filter( 'wc_product_sku_enabled', fn( $on ) => $on && ! ( did_action( 'wp' ) && is_product() ) ); // Only staff need the code.

/* ---------- Cart, checkout, account wording ---------- */

add_filter( 'woocommerce_cross_sells_total', fn() => 3 );
add_filter( 'woocommerce_cross_sells_columns', fn() => 3 );
add_filter( 'woocommerce_order_button_text', fn() => __( 'Place order', 'kalapu' ) );

add_filter( 'body_class', 'kalapu_body_class' );
/**
 * Mark pages whose content is a WooCommerce screen.
 *
 * @param array $classes Classes.
 * @return array
 */
function kalapu_body_class( $classes ) {
	if ( is_cart() || is_checkout() || is_account_page() ) {
		$classes[] = 'is-store-page';
	}
	return $classes;
}

add_filter( 'woocommerce_account_menu_items', fn( $items ) => array_diff_key( $items, array( 'downloads' => 1 ) ) ); // There is nothing to download.
