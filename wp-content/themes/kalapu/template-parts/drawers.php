<?php
/**
 * Menu, search and cart panels, shared by both footers.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;
?>
<dialog class="drawer drawer--left" id="site-menu" aria-label="<?php esc_attr_e( 'Menu', 'kalapu' ); ?>">
	<div class="drawer__head">
		<?php kalapu_logo(); ?>
		<button class="icon-link" type="button" data-close aria-label="<?php esc_attr_e( 'Close menu', 'kalapu' ); ?>"><?php kalapu_icon( 'close' ); ?></button>
	</div>
	<nav aria-label="<?php esc_attr_e( 'Main', 'kalapu' ); ?>"><?php kalapu_nav( 'main', 2 ); ?></nav>
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<p><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My account', 'kalapu' ); ?></a></p>
	<?php endif; ?>
	<?php
	// The three-dish home page has no footer, so its links are here.
	foreach ( empty( $args['footer'] ) ? array() : array(
		'footer' => __( 'Explore', 'kalapu' ),
		'legal'  => __( 'Information', 'kalapu' ),
	) as $kalapu_location => $kalapu_title ) :
		ob_start();
		add_filter( 'wp_nav_menu_objects', 'kalapu_build_new_links' );
		kalapu_nav( $kalapu_location );
		remove_filter( 'wp_nav_menu_objects', 'kalapu_build_new_links' );
		$kalapu_links = ob_get_clean();
		if ( str_contains( $kalapu_links, '<a' ) ) :
			?>
			<nav class="drawer__more" aria-label="<?php echo esc_attr( $kalapu_title ); ?>">
				<h2><?php echo esc_html( $kalapu_title ); ?></h2>
				<?php echo $kalapu_links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- printed by wp_nav_menu(). ?>
			</nav>
			<?php
		endif;
	endforeach;
	kalapu_contact_list();
	?>
	<div class="social"><?php kalapu_social(); ?></div>
</dialog>

<?php if ( class_exists( 'WooCommerce' ) ) : ?>
	<dialog class="search-panel" id="site-search" aria-label="<?php esc_attr_e( 'Search the menu', 'kalapu' ); ?>">
		<?php get_search_form(); ?>
		<button class="icon-link" type="button" data-close aria-label="<?php esc_attr_e( 'Close search', 'kalapu' ); ?>"><?php kalapu_icon( 'close' ); ?></button>
		<p class="search-panel__cats">
			<?php foreach ( array_slice( kalapu_categories(), 0, 8 ) as $kalapu_term ) : ?>
				<a href="<?php echo esc_url( get_term_link( $kalapu_term ) ); ?>"><?php echo esc_html( $kalapu_term->name ); ?></a>
			<?php endforeach; ?>
		</p>
	</dialog>
	<?php if ( ! is_cart() && ! is_checkout() ) : ?>
		<dialog class="drawer drawer--right" id="site-cart" aria-labelledby="cart-title">
			<div class="drawer__head">
				<h2 id="cart-title"><?php esc_html_e( 'Your order', 'kalapu' ); ?></h2>
				<button class="icon-link" type="button" data-close aria-label="<?php esc_attr_e( 'Close cart', 'kalapu' ); ?>"><?php kalapu_icon( 'close' ); ?></button>
			</div>
			<p class="drawer__message" role="status" hidden></p>
			<div class="widget_shopping_cart_content"><?php woocommerce_mini_cart(); ?></div>
		</dialog>
	<?php endif; ?>
<?php endif; ?>
