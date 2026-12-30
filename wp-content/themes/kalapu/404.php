<?php
/**
 * Page not found.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main" tabindex="-1">
	<?php kalapu_page_head( __( 'This page has swum away', 'kalapu' ), __( 'The address may have changed. The menu is a good place to start again.', 'kalapu' ) ); ?>
	<div class="wrap not-found">
		<p><a class="button" href="<?php echo esc_url( kalapu_menu_url() ); ?>"><?php esc_html_e( 'See the menu', 'kalapu' ); ?></a></p>
		<?php get_search_form(); ?>
	</div>
</main>
<?php
get_footer();
