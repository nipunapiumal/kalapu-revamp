<?php
/**
 * Footer and drawers.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="site-footer">
	<?php kalapu_wave(); ?>
	<div class="wrap site-footer__in">
		<div class="site-footer__brand">
			<?php kalapu_logo(); ?>
			<p><?php kalapu_text( 'footer_text' ); ?></p>
			<div class="social"><?php kalapu_social(); ?></div>
		</div>
		<?php
		foreach ( array(
			'footer' => __( 'Explore', 'kalapu' ),
			'legal'  => __( 'Information', 'kalapu' ),
		) as $kalapu_location => $kalapu_title ) :
			if ( has_nav_menu( $kalapu_location ) ) :
				?>
				<nav aria-label="<?php echo esc_attr( $kalapu_title ); ?>">
					<h2><?php echo esc_html( $kalapu_title ); ?></h2>
					<?php kalapu_nav( $kalapu_location ); ?>
				</nav>
				<?php
			endif;
		endforeach;
		?>
		<div class="site-footer__contact">
			<h2><?php esc_html_e( 'Get in touch', 'kalapu' ); ?></h2>
			<?php kalapu_contact_list(); ?>
		</div>
	</div>
	<p class="site-footer__legal wrap">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . kalapu_opt( 'footer_copyright' ) ); ?></p>
</footer>

<?php if ( kalapu_opt( 'wa_float' ) && kalapu_whatsapp_url() ) : ?>
	<a class="wa-float" href="<?php echo esc_url( kalapu_whatsapp_url() ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Message us on WhatsApp', 'kalapu' ); ?>"><?php kalapu_icon( 'whatsapp' ); ?></a>
<?php endif; ?>

<dialog class="drawer drawer--left" id="site-menu" aria-label="<?php esc_attr_e( 'Menu', 'kalapu' ); ?>">
	<div class="drawer__head">
		<?php kalapu_logo(); ?>
		<button class="icon-link" type="button" data-close aria-label="<?php esc_attr_e( 'Close menu', 'kalapu' ); ?>"><?php kalapu_icon( 'close' ); ?></button>
	</div>
	<nav aria-label="<?php esc_attr_e( 'Main', 'kalapu' ); ?>"><?php kalapu_nav( 'main', 2 ); ?></nav>
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<p><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My account', 'kalapu' ); ?></a></p>
	<?php endif; ?>
	<?php kalapu_contact_list(); ?>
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
<?php wp_footer(); ?>
</body>
</html>
