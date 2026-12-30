<?php
/**
 * Lists of posts: blog, archives and site search.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_search() ) {
	/* translators: %s: search words. */
	$kalapu_title = sprintf( __( 'Results for "%s"', 'kalapu' ), get_search_query() );
} elseif ( is_archive() ) {
	$kalapu_title = get_the_archive_title();
} else {
	$kalapu_title = is_home() && get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'News', 'kalapu' );
}
?>
<main id="main" class="site-main" tabindex="-1">
	<?php kalapu_page_head( $kalapu_title, is_archive() ? get_the_archive_description() : '' ); ?>
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<div class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing was found here.', 'kalapu' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
