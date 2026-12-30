<?php
/**
 * Header.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

$kalapu_shop = class_exists( 'WooCommerce' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#0C0B0B">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'kalapu' ); ?></a>
<?php if ( kalapu_opt( 'notice' ) ) : ?>
	<p class="site-notice"><?php echo esc_html( kalapu_opt( 'notice' ) ); ?></p>
<?php endif; ?>
<header class="site-header" id="site-header">
	<div class="site-header__in">
		<button class="icon-link nav-open" type="button" data-open="site-menu" aria-haspopup="dialog" aria-label="<?php esc_attr_e( 'Open menu', 'kalapu' ); ?>"><?php kalapu_icon( 'menu' ); ?></button>
		<?php kalapu_logo(); ?>
		<nav class="site-nav" aria-label="<?php esc_attr_e( 'Main', 'kalapu' ); ?>"><?php kalapu_nav( 'main', 2 ); ?></nav>
		<div class="site-tools">
			<?php if ( $kalapu_shop ) : ?>
				<a class="icon-link" href="<?php echo esc_url( kalapu_menu_url() ); ?>" data-open="site-search" aria-label="<?php esc_attr_e( 'Search the menu', 'kalapu' ); ?>"><?php kalapu_icon( 'search' ); ?></a>
				<a class="icon-link tool-account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php esc_attr_e( 'My account', 'kalapu' ); ?>"><?php kalapu_icon( 'user' ); ?></a>
				<a class="icon-link tool-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>"<?php echo is_cart() || is_checkout() ? '' : ' data-open="site-cart"'; ?>>
					<?php
					kalapu_icon( 'bag' );
					kalapu_cart_count();
					?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>
