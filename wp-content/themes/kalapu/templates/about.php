<?php
/**
 * Template Name: About KALAPU
 *
 * Text comes from the page editor, the photo from the featured image.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main about" tabindex="-1">
	<?php
	while ( have_posts() ) :
		the_post();
		kalapu_page_head( get_the_title(), has_excerpt() ? get_the_excerpt() : '' );
		?>
		<div class="about__in wrap">
			<div class="about__photo">
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'full', array( 'loading' => false ) );
				} else {
					kalapu_photo(
						'story_image',
						'story',
						array(
							'loading' => 'eager',
							'sizes'   => '(min-width: 900px) 50vw, 100vw',
						)
					);
				}
				?>
			</div>
			<div class="entry"><?php the_content(); ?></div>
		</div>
	<?php endwhile; ?>
	<p class="wrap about__go"><a class="button" href="<?php echo esc_url( kalapu_menu_url() ); ?>"><?php esc_html_e( 'See the menu', 'kalapu' ); ?></a></p>
</main>
<?php
get_footer();
