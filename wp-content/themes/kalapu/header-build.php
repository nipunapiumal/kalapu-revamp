<?php
/**
 * Header of the three-dish home page: fixed bar and dish tabs.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

$kalapu_shop  = class_exists( 'WooCommerce' );
$kalapu_links = array(
	kalapu_menu_url()                              => __( 'Menu', 'kalapu' ),
	kalapu_template_url( 'templates/about.php' )   => __( 'Our kitchen', 'kalapu' ),
	kalapu_template_url( 'templates/contact.php' ) => __( 'Visit', 'kalapu' ),
);
unset( $kalapu_links[''] );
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
<header class="bd-nav">
	<?php if ( kalapu_opt( 'notice' ) ) : ?>
		<p class="bd-notice"><?php echo esc_html( kalapu_opt( 'notice' ) ); ?></p>
	<?php endif; ?>
	<div class="bd-bar">
		<?php kalapu_logo(); ?>
		<nav class="bd-links" aria-label="<?php esc_attr_e( 'Main', 'kalapu' ); ?>">
			<?php foreach ( $kalapu_links as $kalapu_url => $kalapu_label ) : ?>
				<a href="<?php echo esc_url( $kalapu_url ); ?>"><?php echo esc_html( $kalapu_label ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="bd-tools">
			<button class="bd-tool" type="button" data-open="site-menu" aria-haspopup="dialog" aria-label="<?php esc_attr_e( 'Open menu', 'kalapu' ); ?>"><?php kalapu_build_icon( 'menu' ); ?></button>
			<?php if ( $kalapu_shop ) : ?>
				<a class="bd-tool bd-bag" href="<?php echo esc_url( wc_get_cart_url() ); ?>" data-open="site-cart">
					<?php
					kalapu_build_icon( 'bag' );
					kalapu_cart_count();
					?>
				</a>
			<?php endif; ?>
		</div>
	</div>
	<nav class="bd-tabs" aria-label="<?php esc_attr_e( 'Dishes', 'kalapu' ); ?>">
		<?php for ( $kalapu_i = 1; $kalapu_i <= 3; $kalapu_i++ ) : ?>
			<?php echo $kalapu_i > 1 ? '<i></i>' : ''; ?>
			<a href="#dish-<?php echo (int) $kalapu_i; ?>" data-go="<?php echo (int) $kalapu_i - 1; ?>"<?php echo 1 === $kalapu_i ? ' class="is-on" aria-current="true"' : ''; ?>><?php echo esc_html( kalapu_opt( "build{$kalapu_i}_tab" ) ); ?></a>
		<?php endfor; ?>
		<span class="bd-line" aria-hidden="true"></span>
	</nav>
</header>
