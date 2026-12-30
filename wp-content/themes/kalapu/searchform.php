<?php
/**
 * Search form. Searches the menu when WooCommerce is active.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

$kalapu_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="sr-only" for="<?php echo esc_attr( $kalapu_id ); ?>"><?php esc_html_e( 'Search the menu', 'kalapu' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $kalapu_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'What would you like to eat?', 'kalapu' ); ?>" required>
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="button"><?php esc_html_e( 'Search', 'kalapu' ); ?></button>
</form>
