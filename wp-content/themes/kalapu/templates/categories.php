<?php
/**
 * Template Name: Seafood categories
 *
 * Shows every product category that has dishes. Photos and names are edited under
 * Products > Categories.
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
		kalapu_page_head( get_the_title(), get_the_content() );
	endwhile;
	?>
	<ul class="cat-grid wrap">
		<?php foreach ( kalapu_categories() as $kalapu_term ) : ?>
			<li>
				<a href="<?php echo esc_url( get_term_link( $kalapu_term ) ); ?>">
					<?php kalapu_category_image( $kalapu_term, array( 'sizes' => '(min-width: 1000px) 33vw, 50vw' ) ); ?>
					<span class="cat-grid__name"><?php echo esc_html( $kalapu_term->name ); ?></span>
					<?php /* translators: %d: number of dishes. */ ?>
					<span class="cat-grid__count"><?php echo esc_html( sprintf( _n( '%d dish', '%d dishes', $kalapu_term->count, 'kalapu' ), $kalapu_term->count ) ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</main>
<?php
get_footer();
