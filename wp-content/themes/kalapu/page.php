<?php
/**
 * Page. Cart, checkout and account use it too.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

get_header();
$kalapu_store = class_exists( 'WooCommerce' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<main id="main" class="site-main" tabindex="-1">
	<?php
	while ( have_posts() ) :
		the_post();
		kalapu_page_head( get_the_title() );
		?>
		<div class="<?php echo $kalapu_store ? 'store wrap' : 'entry wrap'; ?>">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
		<?php
		if ( ! $kalapu_store && ( comments_open() || get_comments_number() ) ) {
			echo '<div class="entry wrap">';
			comments_template();
			echo '</div>';
		}
	endwhile;
	?>
</main>
<?php
get_footer();
