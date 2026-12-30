<?php
/**
 * Single post.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main" tabindex="-1">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class(); ?>>
			<?php kalapu_page_head( get_the_title(), get_the_date() ); ?>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="wrap page-photo"><?php the_post_thumbnail( 'full', array( 'loading' => false ) ); ?></div>
			<?php endif; ?>
			<div class="entry wrap">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
		<div class="wrap"><?php the_post_navigation(); ?></div>
		<?php
		if ( comments_open() || get_comments_number() ) {
			echo '<div class="entry wrap">';
			comments_template();
			echo '</div>';
		}
	endwhile;
	?>
</main>
<?php
get_footer();
